<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FinanzasController extends Controller
{
    public function index()
    {
        return view('recursos');
    }

    public function store(Request $request)
    {
        // validación básica
        $request->validate([
            'monto' => 'required|numeric|min:0',
            'flujo' => 'required|numeric|min:0',
            'fijos' => 'required|numeric|min:0',
            'variables' => 'required|numeric|min:0',
        ]);

        session([
            'monto' => $request->monto,
            'flujo' => $request->flujo,
            'fijos' => $request->fijos,
            'variables' => $request->variables,
        ]);

        return redirect()->route('resumen');
    }
}