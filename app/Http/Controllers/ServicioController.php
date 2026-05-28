<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Oferta;

class ServicioController extends Controller
{
    // Función para mostrar la vista de cálculos y pasar el total de materiales
    public function index()
    {
        $id_empresa = session('id_empresa');
        $id_oferta = session('id_oferta');

        if (!$id_empresa) {
            return redirect()->route('empresa.index')->with('error', 'Por favor, selecciona una empresa primero.');
        }

        // Jalamos los datos fijos del backend para mostrar en la vista de cálculos
        $recursoServicio = DB::table('recursos_servicio')->where('id_empresa', $id_empresa)->first();

        if (!$recursoServicio) {
            return redirect()->route('recursos.index')->with('error', 'Faltan los datos financieros base.');
        }

        // Sumamos el valor total real de los materiales de la empresa (cantidad * precio)
        $totalMateriales = DB::table('materiales')->where('id_empresa', $id_empresa)->sum('costo_total');

        // Pasamos estos datos iniciales a la vista para que el usuario ingrese los campos restantes
        return view('calculoServicio', compact('recursoServicio', 'totalMateriales'));
    }

    // Función para procesar el formulario de cálculos, validar y guardar el precio final
    public function calcularServicio(Request $request)
{
    // Validamos las entradas numéricas
    $request->validate([
        'ingreso_deseado' => 'required|numeric|min:0',
        'horas_productivas_mes' => 'required|numeric|min:1',
        'horas_duracion_servicio' => 'required|numeric|min:0.1',
        'margen_ganancia' => 'required|numeric|min:0|max:99.99',
    ]);

    $id_empresa = session('id_empresa');
    $id_oferta = session('id_oferta');

    // Volvemos a calcular el costo base de materiales de respaldo en el backend
    $recursoServicio = DB::table('recursos_servicio')->where('id_empresa', $id_empresa)->first();
    $costoFijoMensual = $recursoServicio ? $recursoServicio->costos_fijos : 0;

    $totalMateriales = DB::table('materiales')
        ->where('id_empresa', $id_empresa)
        ->selectRaw('SUM(cantidad * precio) as total')
        ->value('total') ?? 0;

    // Calculamos el costo total del servicio sumando materiales y mano de obra
    $costoPorHora = ($request->ingreso_deseado + $costoFijoMensual) / $request->horas_productivas_mes;
    $costoManoObra = $costoPorHora * $request->horas_duracion_servicio;
    $costoTotalServicio = $totalMateriales + $costoManoObra;
    
    $factorMargen = 100 - $request->margen_ganancia;
    $precioVentaFinal = ($costoTotalServicio / $factorMargen) * 100;

    // Actualizamos la oferta con el costo total, margen y precio de venta calculados
    DB::table('oferta')->where('id_oferta', $id_oferta)->update([
        'costo_total' => $costoTotalServicio,
        'margen_ganancia' => $request->margen_ganancia,
        'precio_venta' => $precioVentaFinal,
        'updated_at' => now()
    ]);

    // Redirigimos a la vista de resumen con un mensaje de éxito
    return redirect()->route('resumen')->with('success', '¡Simulación guardada y completada con éxito!');
}
}