<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Empresa;
use App\Models\Oferta;
use App\Models\Materiales;
use App\Models\RecursosProducto;
use App\Models\RecursosServicio;

class MaterialesController extends Controller
{
    /**
     * Muestra la vista de captura de materiales e insumos para la jornada activa.
     * Separa el inventario heredado a costo $0 de las nuevas compras.
     */
    public function index()
    {
        $idEmpresa = session('id_empresa');
        $empresa = Empresa::where('id_user', Auth::id())
            ->when($idEmpresa, fn($q) => $q->where('id_empresa', $idEmpresa))
            ->latest('id_empresa')
            ->first();

        if (!$empresa) {
            return redirect()->route('empresa.index')
                ->with('error', 'Por favor, selecciona o crea una empresa primero.');
        }

        $diaActual = (int) session('dia_simulacion', 1);

        // Identificar oferta y capital disponible
        $idOferta = session('id_oferta');
        $oferta = Oferta::where('id_empresa', $empresa->id_empresa)
            ->when($idOferta, fn($q) => $q->where('id_oferta', $idOferta))
            ->latest('id_oferta')
            ->first();

        $tipoOferta = $oferta ? $oferta->tipo_oferta : session('tipo_oferta', 'Producto');
        $recurso = ($tipoOferta === 'Producto')
            ? RecursosProducto::where('id_empresa', $empresa->id_empresa)->first()
            : RecursosServicio::where('id_empresa', $empresa->id_empresa)->first();

        $capitalDisponible = $recurso ? (float) $recurso->monto_inicial : 0.0;

        // Inventario heredado (costo $0 de recompra para el día de hoy)
        $materialesHeredados = Materiales::where('id_empresa', $empresa->id_empresa)
            ->where('numero_dia', $diaActual)
            ->where('es_heredado', true)
            ->get();

        // Nuevas compras ya capturadas en este día (si el usuario regresa a editar)
        $nuevasComprasExistentes = Materiales::where('id_empresa', $empresa->id_empresa)
            ->where(function ($q) use ($diaActual) {
                $q->where('numero_dia', $diaActual)->orWhereNull('numero_dia');
            })
            ->where('es_heredado', false)
            ->get();

        $capitalSobranteAnterior = session('capital_sobrante_anterior');
        $gananciaAnterior        = session('ganancia_anterior');

        return view('materiales', compact(
            'empresa',
            'oferta',
            'diaActual',
            'capitalDisponible',
            'materialesHeredados',
            'nuevasComprasExistentes',
            'capitalSobranteAnterior',
            'gananciaAnterior'
        ));
    }

    /**
     * Valida y guarda las nuevas compras del día, respetando el capital disponible
     * y preservando los activos e inventarios heredados.
     */
    public function guardar(Request $request)
    {
        $idEmpresa = session('id_empresa');
        $idOferta  = session('id_oferta');

        $empresa = Empresa::where('id_user', Auth::id())
            ->when($idEmpresa, fn($q) => $q->where('id_empresa', $idEmpresa))
            ->latest('id_empresa')
            ->first();

        if (!$empresa) {
            return redirect()->route('empresa.index')
                ->with('error', 'Sesión expirada o empresa no válida.');
        }

        $diaActual = (int) session('dia_simulacion', 1);

        $oferta = Oferta::where('id_empresa', $empresa->id_empresa)
            ->when($idOferta, fn($q) => $q->where('id_oferta', $idOferta))
            ->latest('id_oferta')
            ->first();

        $tipoOferta = $oferta ? $oferta->tipo_oferta : session('tipo_oferta', 'Producto');

        // Recursos y capital disponible para nuevas compras hoy
        $recurso = ($tipoOferta === 'Producto')
            ? RecursosProducto::where('id_empresa', $empresa->id_empresa)->first()
            : RecursosServicio::where('id_empresa', $empresa->id_empresa)->first();

        $capitalDisponible = $recurso ? (float) $recurso->monto_inicial : 0.0;

        $tieneNuevasCompras = $request->has('materiales') && is_array($request->materiales) && count($request->materiales) > 0;
        
        // Si no envía nuevas compras pero ya cuenta con materiales heredados, se permite avanzar
        $cuentaConHeredados = Materiales::where('id_empresa', $empresa->id_empresa)
            ->where('numero_dia', $diaActual)
            ->where('es_heredado', true)
            ->exists();

        if (!$tieneNuevasCompras && !$cuentaConHeredados) {
            return redirect()->back()->withInput()->with('error', 'Debes agregar al menos un material o insumo para operar.');
        }

        $costoTotalNuevasCompras = 0.0;

        if ($tieneNuevasCompras) {
            $request->validate([
                'materiales.*.nombre'         => 'required|string|max:200',
                'materiales.*.tipo'           => 'required|in:Directo,Indirectos,Utensilio',
                'materiales.*.cantidad'       => 'required|numeric|min:0.01',
                'materiales.*.unidad_medida'  => 'required|string|max:50',
                'materiales.*.precio'         => 'required|numeric|min:0',
            ]);

            foreach ($request->materiales as $mat) {
                $costoTotalNuevasCompras += ((float)$mat['cantidad'] * (float)$mat['precio']);
            }
            $costoTotalNuevasCompras = round($costoTotalNuevasCompras, 2);

            // Validar presupuesto disponible
            if ($capitalDisponible > 0 && $costoTotalNuevasCompras > $capitalDisponible) {
                return redirect()->back()->withInput()->with(
                    'error',
                    "Presupuesto insuficiente. La nueva compra de materiales (\$" . number_format($costoTotalNuevasCompras, 2) .
                    " MXN) supera tu presupuesto disponible para hoy (\$" . number_format($capitalDisponible, 2) . " MXN)."
                );
            }
        }

        DB::beginTransaction();
        try {
            // Eliminar solo las compras NO heredadas de este día para evitar duplicados en re-envío
            Materiales::where('id_empresa', $empresa->id_empresa)
                ->where(function ($q) use ($diaActual) {
                    $q->where('numero_dia', $diaActual)->orWhereNull('numero_dia');
                })
                ->where('es_heredado', false)
                ->delete();

            if ($tieneNuevasCompras) {
                foreach ($request->materiales as $mat) {
                    Materiales::create([
                        'id_empresa'          => $empresa->id_empresa,
                        'nombre'              => trim($mat['nombre']),
                        'tipo'                => $mat['tipo'],
                        'cantidad'            => (float) $mat['cantidad'],
                        'cantidad_disponible' => (float) $mat['cantidad'],
                        'vida_util_restante'  => $mat['tipo'] === 'Utensilio' ? 100.0 : null,
                        'es_heredado'         => false,
                        'unidad_medida'       => trim($mat['unidad_medida']),
                        'precio'              => (float) $mat['precio'],
                        'costo_total'         => round((float)$mat['cantidad'] * (float)$mat['precio'], 2),
                        'numero_dia'          => $diaActual,
                    ]);
                }
            }

            DB::commit();

            if ($tipoOferta === 'Producto') {
                return redirect()->route('calculos.producto')
                    ->with('success', "Materiales del Día {$diaActual} guardados correctamente. Procede con los cálculos de producción.");
            } else {
                return redirect()->route('calculos.servicio')
                    ->with('success', "Materiales del Día {$diaActual} guardados correctamente. Procede con las tarifas del servicio.");
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()
                ->with('error', 'Error al procesar materiales: ' . $e->getMessage());
        }
    }
}
