<?php

namespace App\Http\Controllers;

class ResumenController extends Controller
{
    public function index()
    {
        $datos = [
            'empresa' => session('empresa'),
            'giro' => session('giro'),
            'monto' => session('monto'),
            'flujo' => session('flujo'),
            'fijos' => session('fijos'),
            'variables' => session('variables'),
        ];

        return view('resumen', compact('datos'));
    }
}
