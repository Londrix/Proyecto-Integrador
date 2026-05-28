<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;

class EmpresaController extends Controller
{
    //funcion index para mostrar la vista de crear empresa
    public function index()
    {
        return view('nombre');
    }

    //funcion guardar para validar y guardar la empresa en la base de datos
    public function guardar(Request $request)
{
    // Validamos los datos de entrada
    $request->validate([
        'empresa' => 'required|string|max:100',
        'giro' => 'required|string|max:100',
    ]);

    // Guardamos la empresa en la base de datos, asociándola al usuario autenticado
    Empresa::create([
        'nombre'     => $request->empresa,
        'giro'       => $request->giro,
        'id_user' => auth()->id(), // <--- Esto recupera el ID del usuario logueado
    ]);


    // Guardamos el nombre de la empresa y el giro en la sesión para usarlos en los siguientes pasos
    session([
        'empresa' => $request->empresa,
        'giro' => $request->giro,
    ]);

    // Redirigimos al usuario a la siguiente vista (oferta) después de guardar la empresa
    return redirect()->route('oferta.index');
}
}