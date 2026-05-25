<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PerfilController extends Controller
{
    /** Mostrar el perfil del usuario autenticado**/
    public function show()
    {
        $usuario = Auth::user();
        return view('perfil.show', compact('usuario'));
    }

    /** Mostrar formulario para editar perfil**/
    public function edit()
    {
        $usuario = Auth::user();
        return view('perfil.edit', compact('usuario'));
    }

    /** Actualizar los datos del perfil **/
    public function update(Request $request)
    {
        $usuario = Auth::user();

        // Validación de datos
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $usuario->id,
        ]);

        // Actualizar campos
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->save();

        // Redirigir con mensaje de éxito
        return redirect()
            ->route('perfil.show')
            ->with('success', 'Perfil actualizado correctamente.');
    }
}

