<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Oferta;

class OfertaController extends Controller
{
    public function create()
    {
        return view('/create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required',
            'nombre' => 'required'
        ]);

        Oferta::create($request->all());

        return back()->with('success', 'Guardado correctamente');
    }
}


