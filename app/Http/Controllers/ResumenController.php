<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Empresa;
use App\Models\Oferta;
use App\Models\Materiales;
use App\Models\RecursosProducto;
use App\Models\RecursosServicio;
use App\Models\SimulacionDia;

class ResumenController extends Controller
{
    /**
     * Recupera y estructura todos los datos consolidados de la simulación activa y su histórico.
     */
    private function getDatos()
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

        $diaActual = (int) session('dia_simulacion', 1);

        // Cargar los recursos financieros según el tipo de oferta
        $esServicio = $oferta && $oferta->tipo_oferta === 'Servicio';
        $recurso = $esServicio
            ? RecursosServicio::where('id_empresa', $empresa->id_empresa)->first()
            : RecursosProducto::where('id_empresa', $empresa->id_empresa)->first();

        // Recuperar materiales de la jornada activa
        $materiales = Materiales::where('id_empresa', $empresa->id_empresa)
            ->where(function ($q) use ($diaActual) {
                $q->where('numero_dia', $diaActual)->orWhereNull('numero_dia');
            })
            ->get();

        $directos   = $materiales->where('tipo', 'Directo');
        $indirectos = $materiales->where('tipo', 'Indirectos');
        $utensilios = $materiales->where('tipo', 'Utensilio');

        $materialesHeredados = $materiales->where('es_heredado', true);
        $materialesNuevos    = $materiales->where('es_heredado', false);

        // Cálculo dinámico de costos variables y compras
        $costosVariables = (float) ($directos->sum('costo_total') + $indirectos->sum('costo_total'));
        $totalInversionMateriales = (float) $materialesNuevos->sum('costo_total');

        $capitalInicial = $recurso ? (float) $recurso->monto_inicial : 0.0;
        $capitalSobrante = max(0.0, round($capitalInicial - $totalInversionMateriales, 2));

        // Unidades y ventas del día
        $cantidadLote = (float) session('cantidad_lote', 1);
        $precioVenta = $oferta ? (float) $oferta->precio_venta : 0.0;
        $costoUnitario = $oferta ? (float) $oferta->costo_total : 0.0;

        $costosFijosMensuales = $recurso ? (float) $recurso->costos_fijos : 0.0;
        $costosFijosDia = round($costosFijosMensuales / 30, 2);

        $ingresosProyectados = round($precioVenta * $cantidadLote, 2);
        $costoOperativoTotal = round(($costoUnitario * $cantidadLote) + $costosFijosDia, 2);
        $utilidadNetaEstimada = round($ingresosProyectados - $costoOperativoTotal, 2);

        // Flujo mensual
        $flujoMensual = 0.0;
        if ($esServicio && $recurso) {
            $flujoMensual = (float) $recurso->flujo_mensual;
        } elseif ($oferta && $recurso) {
            $flujoMensual = round($ingresosProyectados - $costosVariables - $costosFijosMensuales, 2);
        }

        // Historial acumulado de días cerrados
        $historialDias = SimulacionDia::where('id_empresa', $empresa->id_empresa)
            ->orderBy('numero_dia', 'asc')
            ->get();

        $totalGananciaAcumulada = (float) $historialDias->sum('utilidad_neta');

        // Capital acumulado proyectado para el siguiente día
        $capitalProyectadoSiguienteDia = max(0.0, round($capitalSobrante + $utilidadNetaEstimada, 2));

        return [
            'empresa'                       => $empresa,
            'oferta'                        => $oferta,
            'recursos'                      => $recurso,
            'directos'                      => $directos,
            'indirectos'                    => $indirectos,
            'utensilios'                    => $utensilios,
            'materialesHeredados'           => $materialesHeredados,
            'materialesNuevos'              => $materialesNuevos,
            'costosVariables'               => $costosVariables,
            'totalInversionMateriales'      => $totalInversionMateriales,
            'capitalInicial'                => $capitalInicial,
            'capitalSobrante'               => $capitalSobrante,
            'flujoMensual'                  => $flujoMensual,
            'cantidadLote'                  => $cantidadLote,
            'costoLoteTotal'                => session('costo_lote_total', $totalInversionMateriales),
            'diaSimulacion'                 => $diaActual,
            'historialDias'                 => $historialDias,
            'utilidadNetaEstimada'          => $utilidadNetaEstimada,
            'totalGananciaAcumulada'        => $totalGananciaAcumulada,
            'capitalProyectadoSiguienteDia' => $capitalProyectadoSiguienteDia,
        ];
    }

    /**
     * Muestra la vista del Resumen Ejecutivo en pantalla.
     */
    public function index()
    {
        $datos = $this->getDatos();

        if (!$datos || !$datos['empresa']) {
            return redirect()->route('empresa.index')
                ->with('error', 'No hay una simulación activa para mostrar.');
        }

        return view('resumen', $datos);
    }

    /**
     * Genera y descarga el PDF formal del resumen ejecutivo.
     */
    public function generarPDF()
    {
        $datos = $this->getDatos();

        if (!$datos || !$datos['empresa']) {
            return redirect()->route('empresa.index')
                ->with('error', 'No hay una simulación activa para exportar.');
        }

        $pdf = PDF::loadView('resumen', $datos);
        return $pdf->download('resumen-' . \Illuminate\Support\Str::slug($datos['empresa']->nombre) . '-dia' . $datos['diaSimulacion'] . '.pdf');
    }
}
