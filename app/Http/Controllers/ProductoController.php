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
        $request->validate([
            'costo' => 'required|numeric|min:1',
            'cantidad' => 'required|numeric|min:1',
            'margen' => 'required|numeric|min:0'
        ]);

        $costo = $request->costo;
        $cantidad = $request->cantidad;
        $margen = $request->margen;

        $costoUnidad = $costo / $cantidad;

        $precioVenta = $costoUnidad + ($costoUnidad * ($margen / 100));

        $ingresoTotal = $precioVenta * $cantidad;

        return view('calculos', compact(
            'costoUnidad',
            'precioVenta',
            'ingresoTotal'
        ));
    }
}
