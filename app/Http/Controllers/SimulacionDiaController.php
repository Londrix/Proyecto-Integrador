<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Empresa;
use App\Models\Oferta;
use App\Models\Materiales;
use App\Models\RecursosProducto;
use App\Models\RecursosServicio;
use App\Models\SimulacionDia;

class SimulacionDiaController extends Controller
{
    /**
     * Resuelve y valida el contexto de empresa y oferta activa del usuario.
     */
    private function resolverContexto()
    {
        $idEmpresa = session('id_empresa');
        $idOferta  = session('id_oferta');

        $empresa = Empresa::where('id_user', Auth::id())
            ->when($idEmpresa, fn($q) => $q->where('id_empresa', $idEmpresa))
            ->latest('id_empresa')
            ->first();

        if (!$empresa) {
            return null;
        }

        $oferta = Oferta::where('id_empresa', $empresa->id_empresa)
            ->when($idOferta, fn($q) => $q->where('id_oferta', $idOferta))
            ->latest('id_oferta')
            ->first();

        return ['empresa' => $empresa, 'oferta' => $oferta];
    }

    /**
     * Procesa el cierre de la jornada actual (Día N) y abre la siguiente (Día N+1).
     * Arrastra capital sobrante + utilidades netas e inventario remanente.
     */
    public function siguienteDia(Request $request)
    {
        $contexto = $this->resolverContexto();
        if (!$contexto || !$contexto['oferta']) {
            return redirect()->route('dashboard')
                ->with('error', 'No se encontró una simulación activa para avanzar.');
        }

        $empresa = $contexto['empresa'];
        $oferta  = $contexto['oferta'];
        $diaActual = (int) session('dia_simulacion', 1);

        // Identificar los recursos según tipo de oferta
        $esServicio = $oferta->tipo_oferta === 'Servicio';
        $recurso = $esServicio 
            ? RecursosServicio::where('id_empresa', $empresa->id_empresa)->first()
            : RecursosProducto::where('id_empresa', $empresa->id_empresa)->first();

        $capitalInicial = $recurso ? (float) $recurso->monto_inicial : 0.0;
        $costosFijosMensuales = $recurso ? (float) $recurso->costos_fijos : 0.0;
        $costosFijosDia = round($costosFijosMensuales / 30, 2);

        // Inversión en compras realizadas en el día actual
        $materialesDia = Materiales::where('id_empresa', $empresa->id_empresa)
            ->where(function ($q) use ($diaActual) {
                $q->where('numero_dia', $diaActual)->orWhereNull('numero_dia');
            })
            ->get();

        $inversionCompras = (float) $materialesDia->where('es_heredado', false)->sum('costo_total');
        $capitalSobrante = max(0.0, round($capitalInicial - $inversionCompras, 2));

        // Parámetros de ventas y producción del día actual
        $unidadesProducidas = (float) session('cantidad_lote', 1);
        $unidadesVendidas   = $unidadesProducidas; // En la simulación se asume venta del lote comercializado
        $costoUnitario      = (float) $oferta->costo_total;
        $precioVenta        = (float) $oferta->precio_venta;

        $ingresosVentas = round($unidadesVendidas * $precioVenta, 2);
        $costoTotalOperativo = round(($unidadesVendidas * $costoUnitario) + $costosFijosDia, 2);
        $utilidadNeta = round($ingresosVentas - $costoTotalOperativo, 2);

        // Nuevo Capital Disponible para el Día Siguiente (Reinversión: Caja Sobrante + Ganancias)
        $nuevoCapitalDisponible = max(0.0, round($capitalSobrante + $utilidadNeta, 2));

        DB::beginTransaction();
        try {
            // 1. Guardar o actualizar el cierre financiero del Día N
            SimulacionDia::updateOrCreate(
                [
                    'id_empresa' => $empresa->id_empresa,
                    'id_oferta'  => $oferta->id_oferta,
                    'numero_dia' => $diaActual,
                ],
                [
                    'capital_inicial'       => $capitalInicial,
                    'inversion_materiales'  => $inversionCompras,
                    'capital_sobrante'      => $capitalSobrante,
                    'costos_fijos_dia'      => $costosFijosDia,
                    'unidades_producidas'   => $unidadesProducidas,
                    'unidades_vendidas'     => $unidadesVendidas,
                    'costo_unitario'        => $costoUnitario,
                    'precio_venta'          => $precioVenta,
                    'ingresos_ventas'       => $ingresosVentas,
                    'costo_total_operativo' => $costoTotalOperativo,
                    'utilidad_neta'         => $utilidadNeta,
                    'capital_acumulado'     => $nuevoCapitalDisponible,
                    'estado'                => 'cerrado',
                ]
            );

            // 2. Gestión de inventario y utensilios para el Día N+1
            $diaSiguiente = $diaActual + 1;

            // Utensilios / Herramientas: persisten sin costo de recompra, actualizando vida útil
            $utensilios = Materiales::where('id_empresa', $empresa->id_empresa)
                ->where('tipo', 'Utensilio')
                ->get();

            foreach ($utensilios as $ut) {
                $vidaActual = $ut->vida_util_restante !== null ? (float)$ut->vida_util_restante : 100.0;
                $vidaRestante = max(0.0, $vidaActual - $unidadesProducidas);

                // Clonar o promover al día siguiente como activo heredado
                Materiales::create([
                    'id_empresa'          => $empresa->id_empresa,
                    'nombre'              => $ut->nombre,
                    'tipo'                => 'Utensilio',
                    'cantidad'            => $ut->cantidad,
                    'cantidad_disponible' => $ut->cantidad,
                    'vida_util_restante'  => $vidaRestante,
                    'es_heredado'         => true,
                    'unidad_medida'       => $ut->unidad_medida,
                    'precio'              => 0.0, // Costo de recompra $0 en el nuevo día
                    'costo_total'         => 0.0,
                    'numero_dia'          => $diaSiguiente,
                ]);
            }

            // Insumos directos e indirectos con remanente (si aplica merma/stock no consumido)
            $insumosConsumibles = Materiales::where('id_empresa', $empresa->id_empresa)
                ->whereIn('tipo', ['Directo', 'Indirectos'])
                ->where('cantidad_disponible', '>', 0)
                ->get();

            foreach ($insumosConsumibles as $ins) {
                Materiales::create([
                    'id_empresa'          => $empresa->id_empresa,
                    'nombre'              => $ins->nombre,
                    'tipo'                => $ins->tipo,
                    'cantidad'            => $ins->cantidad_disponible,
                    'cantidad_disponible' => $ins->cantidad_disponible,
                    'vida_util_restante'  => null,
                    'es_heredado'         => true,
                    'unidad_medida'       => $ins->unidad_medida,
                    'precio'              => 0.0,
                    'costo_total'         => 0.0,
                    'numero_dia'          => $diaSiguiente,
                ]);
            }

            // 3. Actualizar el capital inicial en la tabla de recursos para la nueva jornada
            if ($recurso) {
                $recurso->update(['monto_inicial' => $nuevoCapitalDisponible]);
            }

            // 4. Actualizar estado de sesión
            session([
                'dia_simulacion'     => $diaSiguiente,
                'capital_disponible' => $nuevoCapitalDisponible,
                'capital_sobrante_anterior' => $capitalSobrante,
                'ganancia_anterior'  => $utilidadNeta,
            ]);

            DB::commit();

            return redirect()->route('materiales')->with(
                'success',
                "¡Día {$diaActual} cerrado con éxito! Has avanzado al Día {$diaSiguiente}. Tu nuevo capital disponible es de \$" .
                number_format($nuevoCapitalDisponible, 2) . " MXN (Sobrante: \$" . number_format($capitalSobrante, 2) .
                " + Utilidad: \$" . number_format($utilidadNeta, 2) . "). Tus herramientas e inventario remanente se han transferido a costo $0."
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('resumen')->with('error', 'Error al cerrar el día: ' . $e->getMessage());
        }
    }

    /**
     * Permite consultar el historial consolidado de todos los días de la simulación.
     */
    public function historial()
    {
        $contexto = $this->resolverContexto();
        if (!$contexto || !$contexto['empresa']) {
            return redirect()->route('dashboard');
        }

        $empresa = $contexto['empresa'];
        $oferta  = $contexto['oferta'];

        $historial = SimulacionDia::where('id_empresa', $empresa->id_empresa)
            ->orderBy('numero_dia', 'asc')
            ->get();

        return response()->json([
            'empresa'   => $empresa->nombre,
            'oferta'    => $oferta ? $oferta->nombre : null,
            'historial' => $historial,
        ]);
    }
}
