<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TerminosController extends Controller
{
    public function index()
    {
        return view('terminos');
    }

    public function aceptar(Request $request)
    {
        $request->validate([
            'acepta' => 'required'
        ]);

        return redirect('/home')
            ->with('success', 'Términos aceptados correctamente.');
    }
}