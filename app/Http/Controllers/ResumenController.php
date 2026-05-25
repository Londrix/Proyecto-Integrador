<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf as PDF;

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

    public function generarPDF()
    {
        $datos = [
            'empresa' => session('empresa'),
            'giro' => session('giro'),
            'monto' => session('monto'),
            'flujo' => session('flujo'),
            'fijos' => session('fijos'),
            'variables' => session('variables'),
        ];

        $pdf = PDF::loadView('resumen', compact('datos'));

        return $pdf->download('resumen-proyecto.pdf');
    }
}