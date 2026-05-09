<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index()
    {
        return view('calculoServicio');
    }

    public function calcular(Request $request)
    {
        $request->validate([
            'materiales' => 'required|numeric|min:0',
            'ingreso' => 'required|numeric|min:1',
            'horas_servicio' => 'required|numeric|min:1',
            'horas_mes' => 'required|numeric|min:1'
        ]);

        $materiales = $request->materiales;
        $ingresoDeseado = $request->ingreso;
        $horasServicio = $request->horas_servicio;
        $horasMes = $request->horas_mes;

        $costoHora = $ingresoDeseado / $horasMes;

        $manoObra = $costoHora * $horasServicio;

        $costoTotal = $materiales + $manoObra;

        $precioVenta = $costoTotal * 1.30;

        return view('calculoServicio', compact(
            'costoHora',
            'manoObra',
            'costoTotal',
            'precioVenta'
        ));
    }
}