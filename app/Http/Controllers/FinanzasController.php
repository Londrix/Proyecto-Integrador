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
     * Guardar producto
     */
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
}