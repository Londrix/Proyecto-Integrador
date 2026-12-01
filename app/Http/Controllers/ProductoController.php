<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Empresa;
use App\Models\Oferta;
use App\Models\Materiales;
use App\Models\RecursosProducto;
use App\Services\FinancialSimulatorService;

class ProductoController extends Controller
{
    protected FinancialSimulatorService $simulator;

    public function __construct(FinancialSimulatorService $simulator)
    {
        $this->simulator = $simulator;
    }

    /**
     * Muestra la vista interactiva de cálculos de producto para el día actual.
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

        // Materiales correspondientes a la jornada actual
        $materialesDia = Materiales::where('id_empresa', $empresa->id_empresa)
            ->where(function ($q) use ($diaActual) {
                $q->where('numero_dia', $diaActual)->orWhereNull('numero_dia');
            })
            ->get();

        // Inversión en insumos del día (nuevos e inventario activo)
        $totalMateriales = (float) $materialesDia->where('es_heredado', false)->sum('costo_total');
        if ($totalMateriales <= 0) {
            // Si todo es heredado, el costo base de materiales para la producción
            $totalMateriales = (float) $materialesDia->sum('costo_total');
        }

        $recurso = RecursosProducto::where('id_empresa', $empresa->id_empresa)->first();
        $costosFijos = $recurso ? (float)$recurso->costos_fijos : 0.0;

        return view('calculos', compact('totalMateriales', 'costosFijos', 'diaActual'));
    }

    /**
     * Procesa, valida y persiste las métricas financieras del producto para la jornada activa.
     */
    public function calcular(Request $request)
    {
        $request->validate([
            'cantidad'        => 'required|numeric|min:0.01',
            'margen_ganancia' => 'required|numeric|min:0|max:99.99',
        ]);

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

        $oferta = Oferta::where('id_empresa', $empresa->id_empresa)
            ->when($idOferta, fn($q) => $q->where('id_oferta', $idOferta))
            ->latest('id_oferta')
            ->first();

        if (!$oferta) {
            return redirect()->route('oferta.index')
                ->with('error', 'No se encontró la oferta activa.');
        }

        $diaActual = (int) session('dia_simulacion', 1);

        // Materiales del día actual
        $materialesDia = Materiales::where('id_empresa', $empresa->id_empresa)
            ->where(function ($q) use ($diaActual) {
                $q->where('numero_dia', $diaActual)->orWhereNull('numero_dia');
            })
            ->get();

        $totalMateriales = (float) $materialesDia->where('es_heredado', false)->sum('costo_total');
        if ($totalMateriales <= 0) {
            $totalMateriales = (float) $materialesDia->sum('costo_total');
        }

        $recurso = RecursosProducto::where('id_empresa', $empresa->id_empresa)->first();
        $costosFijos = $recurso ? (float)$recurso->costos_fijos : 0.0;

        $cantidad = (float) $request->cantidad;
        $margen   = (float) $request->margen_ganancia;

        // Ejecutar motor de cálculo financiero centralizado
        $calculos = $this->simulator->calcularProducto($totalMateriales, $costosFijos, $cantidad, $margen);

        // Actualizar la oferta con los valores de la jornada actual
        $oferta->update([
            'costo_total'     => $calculos['costo_unitario'],
            'margen_ganancia' => $calculos['margen_ganancia'],
            'precio_venta'    => $calculos['precio_venta_unitario'],
        ]);

        // Guardar detalles del lote en sesión
        session([
            'cantidad_lote'             => $cantidad,
            'costo_lote_total'          => $calculos['costo_total_materiales'],
            'costo_unitario'            => $calculos['costo_unitario'],
            'precio_venta_unitario'     => $calculos['precio_venta_unitario'],
            'ingreso_total_estimado'    => $calculos['ingreso_total'],
            'punto_equilibrio_unidades' => $calculos['punto_equilibrio_unidades'],
        ]);

        return redirect()->route('resumen')
            ->with('success', "¡Cálculos del Día {$diaActual} completados exitosamente!");
    }
}
