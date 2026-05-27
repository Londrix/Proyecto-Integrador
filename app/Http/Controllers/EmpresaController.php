<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;

class EmpresaController extends Controller
{
    public function index()
    {
        return view('nombre');
    }

    public function guardar(Request $request)
{
    $request->validate([
        'empresa' => 'required|string|max:100',
        'giro' => 'required|string|max:100',
    ]);

    // Guardamos incluyendo el id_usuario que pide la BD
    Empresa::create([
        'nombre'     => $request->empresa,
        'giro'       => $request->giro,
        'id_user' => auth()->id(), // <--- Esto recupera el ID del usuario logueado
    ]);

    
    session([
        'empresa' => $request->empresa,
        'giro' => $request->giro,
        'id_empresa' => $empresa->id_empresa,
    ]);

    return redirect()->route('oferta.index');
}
}