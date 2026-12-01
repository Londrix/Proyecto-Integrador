<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Empresa;
use App\Models\Oferta;
use App\Models\Materiales;
use App\Models\RecursosServicio;
use App\Services\FinancialSimulatorService;

class ServicioController extends Controller
{
    protected FinancialSimulatorService $simulator;

    public function __construct(FinancialSimulatorService $simulator)
    {
        $this->simulator = $simulator;
    }

    /**
     * Muestra la vista interactiva de cálculos y tarifas para un servicio.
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

        $recursoServicio = RecursosServicio::where('id_empresa', $empresa->id_empresa)->first();

        if (!$recursoServicio) {
            return redirect()->route('recursos.index')
                ->with('error', 'Faltan los datos financieros base del servicio.');
        }

        // Total de materiales asignados a esta empresa para el día actual
        $totalMateriales = (float) Materiales::where('id_empresa', $empresa->id_empresa)
            ->where(function ($q) use ($diaActual) {
                $q->where('numero_dia', $diaActual)->orWhereNull('numero_dia');
            })
            ->sum('costo_total');

        return view('calculoServicio', compact('recursoServicio', 'totalMateriales', 'diaActual'));
    }

    /**
     * Procesa, valida y persiste las tarifas y precios sugeridos del servicio.
     */
    public function calcularServicio(Request $request)
    {
        $request->validate([
            'ingreso_deseado'         => 'required|numeric|min:0',
            'horas_productivas_mes'   => 'required|numeric|min:1',
            'horas_duracion_servicio' => 'required|numeric|min:0.01',
            'margen_ganancia'         => 'required|numeric|min:0|max:99.99',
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

        $recursoServicio = RecursosServicio::where('id_empresa', $empresa->id_empresa)->first();
        $costoFijoMensual = $recursoServicio ? (float)$recursoServicio->costos_fijos : 0.0;

        // Materiales del día actual
        $materialesDia = Materiales::where('id_empresa', $empresa->id_empresa)
            ->where(function ($q) use ($diaActual) {
                $q->where('numero_dia', $diaActual)->orWhereNull('numero_dia');
            })
            ->get();

        $materialesDirectos = (float) $materialesDia
            ->whereIn('tipo', ['Directo', 'Indirectos'])
            ->sum('costo_total');

        $inversionUtensilios = (float) $materialesDia
            ->where('tipo', 'Utensilio')
            ->sum('costo_total');
        $utensiliosProrrateados = $inversionUtensilios > 0 ? round($inversionUtensilios / 12, 2) : 0.0;

        $ingresoDeseado   = (float) $request->ingreso_deseado;
        $horasMes         = (float) $request->horas_productivas_mes;
        $horasServicio    = (float) $request->horas_duracion_servicio;
        $margen           = (float) $request->margen_ganancia;

        // Cálculo financiero centralizado
        $calculos = $this->simulator->calcularServicio(
            $ingresoDeseado,
            $costoFijoMensual,
            $horasMes,
            $horasServicio,
            $materialesDirectos,
            $utensiliosProrrateados,
            $margen
        );

        // Actualizar la oferta con los valores calculados
        $oferta->update([
            'costo_total'     => $calculos['costo_total_operativo'],
            'margen_ganancia' => $calculos['margen_ganancia'],
            'precio_venta'    => $calculos['precio_venta_final'],
        ]);

        session([
            'costo_por_hora'        => $calculos['costo_por_hora'],
            'costo_mano_obra'       => $calculos['costo_mano_obra'],
            'costo_total_operativo' => $calculos['costo_total_operativo'],
            'precio_venta_final'    => $calculos['precio_venta_final'],
        ]);

        return redirect()->route('resumen')
            ->with('success', "¡Cálculos del servicio para el Día {$diaActual} completados exitosamente!");
    }
}
