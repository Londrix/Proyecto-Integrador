<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index()
    {
        return view('empresa');
    }

    public function guardar(Request $request)
    {
        // (opcional) validación básica
        $request->validate([
            'empresa' => 'required|string|max:100',
            'giro' => 'required|string|max:100',
        ]);

        session([
            'empresa' => $request->empresa,
            'giro' => $request->giro,
        ]);

        return redirect()->route('recursos');
    }
}