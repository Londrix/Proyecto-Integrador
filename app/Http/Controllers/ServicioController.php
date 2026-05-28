<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Oferta;

class ServicioController extends Controller
{
    /**
     * Muestra la vista con los datos ya calculados y listos
     */
    public function index()
    {
        $id_empresa = session('id_empresa');
        $id_oferta = session('id_oferta');

        if (!$id_empresa) {
            return redirect()->route('empresa.index')->with('error', 'Por favor, selecciona una empresa primero.');
        }

        // 1. Obtener los datos financieros registrados previamente en la tabla del servicio
        $recursoServicio = DB::table('recursos_servicio')->where('id_empresa', $id_empresa)->first();

        if (!$recursoServicio) {
            return redirect()->route('recursos.index')->with('error', 'Faltan los datos financieros base.');
        }

        // 2. Calcular el total acumulado de materiales que se guardaron en el paso anterior
        $totalMateriales = DB::table('materiales')->where('id_empresa', $id_empresa)->sum('costo_total');

        // Pasamos estos datos iniciales a la vista para que el usuario ingrese los campos restantes
        return view('calculoServicio', compact('recursoServicio', 'totalMateriales'));
    }

    /**
     * Procesa las fórmulas matemáticas del PDF y guarda el precio final
     */
    public function calcularServicio(Request $request)
{
    // 1. Validamos los campos que envió el formulario definitivo
    $request->validate([
        'ingreso_deseado' => 'required|numeric|min:0',
        'horas_productivas_mes' => 'required|numeric|min:1',
        'horas_duracion_servicio' => 'required|numeric|min:0.1',
        'margen_ganancia' => 'required|numeric|min:0|max:99.99',
    ]);

    $id_empresa = session('id_empresa');
    $id_oferta = session('id_oferta');

    // 2. Jalamos los datos fijos del backend para hacer el cálculo oficial de respaldo
    $recursoServicio = DB::table('recursos_servicio')->where('id_empresa', $id_empresa)->first();
    $costoFijoMensual = $recursoServicio ? $recursoServicio->costos_fijos : 0;

    $totalMateriales = DB::table('materiales')
        ->where('id_empresa', $id_empresa)
        ->selectRaw('SUM(cantidad * precio) as total')
        ->value('total') ?? 0;

    // --- RECALCULO OFICIAL PARA BASE DE DATOS ---
    $costoPorHora = ($request->ingreso_deseado + $costoFijoMensual) / $request->horas_productivas_mes;
    $costoManoObra = $costoPorHora * $request->horas_duracion_servicio;
    $costoTotalServicio = $totalMateriales + $costoManoObra;
    
    $factorMargen = 100 - $request->margen_ganancia;
    $precioVentaFinal = ($costoTotalServicio / $factorMargen) * 100;

    // 3. ACTUALIZAR BASE DE DATOS: Guardamos todo en la tabla de oferta
    DB::table('oferta')->where('id_oferta', $id_oferta)->update([
        'costo_total' => $costoTotalServicio,
        'margen_ganancia' => $request->margen_ganancia,
        'precio_venta' => $precioVentaFinal,
        'updated_at' => now()
    ]);

    // 4. DIRECCIÓN DE ÉXITO: Lo mandamos directo a la ruta del resumen
    return redirect()->route('resumen')->with('success', '¡Simulación guardada y completada con éxito!');
}
}