<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Oferta;

class ProductoController extends Controller
{
    // Función para mostrar la vista de cálculos y pasar el total de materiales
    public function index()
    {
        // Recuperamos el ID de la empresa desde la sesión
        $id_empresa = session('id_empresa');

        if (!$id_empresa) {
            return redirect()->route('empresa.index')->with('error', 'Por favor, selecciona una empresa primero.');
        }

        // Sumamos el valor total real de los materiales de la empresa (cantidad * precio)
        $totalMateriales = DB::table('materiales')
            ->where('id_empresa', $id_empresa)
            ->selectRaw('SUM(cantidad * precio) as total')
            ->value('total') ?? 0;

        return view('calculos', compact('totalMateriales'));
    }

    // Función para procesar el formulario de cálculos, validar y guardar el precio final
    public function calcular(Request $request)
    {
        // Validamos las entradas numéricas
        $request->validate([
            'cantidad' => 'required|numeric|min:1',
            'margen_ganancia' => 'required|numeric|min:0|max:99.99',
        ]);

        $id_empresa = session('id_empresa');
        $id_oferta = session('id_oferta');

        // Volvemos a calcular el costo base de materiales de respaldo en el backend
        $totalMateriales = DB::table('materiales')
            ->where('id_empresa', $id_empresa)
            ->selectRaw('SUM(cantidad * precio) as total')
            ->value('total') ?? 0;

        // Calculamos el costo unitario y el precio de venta con margen
        $costoUnidad = $totalMateriales / $request->cantidad;
        
        $factorMargen = 100 - $request->margen_ganancia;
        $precioVentaUnitario = ($costoUnidad / $factorMargen) * 100;

        // Actualizamos la oferta con el costo total, margen y precio de venta calculados
        // Aquí también podríamos actualizar el costo total de la oferta si es necesario
        DB::table('oferta')->where('id_oferta', $id_oferta)->update([
            'costo_total' => $totalMateriales, // Costo total de fabricación
            'margen_ganancia' => $request->margen_ganancia,
            'precio_venta' => $precioVentaUnitario, // Precio unitario final
            'updated_at' => now()
        ]);

        // Redirigimos a la vista de resumen con un mensaje de éxito
        return redirect()->route('resumen')->with('success', '¡Simulación de producto completada con éxito!');
    }
}