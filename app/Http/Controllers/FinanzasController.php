<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanzasController extends Controller
{
    /**
     * Mostrar vista
     */
    public function index()
    {
        $recursos = DB::table('recursos_financieros')->get();

        return view('recursosproducto', compact('recursos'));
    }

    /**
     Las siguientes son dos funciones, una para los recursos financieros del producto y otro por si es servicio, 
     cada una con su respectiva validación y guardado en la base de datos
     */
    
     //funcion de guardado de producto
    public function guardarProducto(Request $request)
    {
        $request->validate([
            'nombre_producto' => 'required',
            'costo_produccion' => 'required|numeric',
            'precio_venta' => 'required|numeric',
            'cantidad' => 'required|numeric'
        ]);

        $ganancia = (
            $request->precio_venta - $request->costo_produccion
        ) * $request->cantidad;

        DB::table('recursos_financieros')->insert([
            'nombre_producto' => $request->nombre_producto,
            'costo_produccion' => $request->costo_produccion,
            'precio_venta' => $request->precio_venta,
            'cantidad' => $request->cantidad,
            'ganancia' => $ganancia,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back()->with(
            'success',
            'Producto guardado correctamente'
        );
    }

    //funcion de guardado de servicio
    public function guardarServicio(Request $request)
    {
        $request->validate([
            'monto_inicial' => 'required|numeric',
            'flujo_mensual' => 'required|numeric',
            'costos_fijos' => 'required|numeric'
        ]);

        $ganancia = (
            $request->flujo_mensual - $request->costos_fijos
        ) * $request->cantidad_servicio;

        DB::table('recursos_financieros')->insert([
            'nombre_servicio' => $request->nombre_servicio,
            'costo_servicio' => $request->costo_servicio,
            'precio_servicio' => $request->precio_servicio,
            'cantidad_servicio' => $request->cantidad_servicio,
            'ganancia' => $ganancia,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back()->with(
            'success',
            'Servicio guardado correctamente'
        );
    }
}