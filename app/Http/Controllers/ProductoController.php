<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        return view('calculos');
    }

    public function calcular(Request $request)
    {
        $costoTotal = $request->costo_total;

        $cantidad = $request->cantidad;

        $margenGanancia = $request->margen_ganancia;

        $costoUnidad = $costoTotal / $cantidad;

        $precioVenta = (
            $costoTotal / (100 - $margenGanancia)
        ) * 100;

        $ingresoTotal = $precioVenta * $cantidad;

        return back()->with([

            'costoUnidad' => number_format($costoUnidad, 2),

            'precioVenta' => number_format($precioVenta, 2),

            'ingresoTotal' => number_format($ingresoTotal, 2)

        ]);
    }
}