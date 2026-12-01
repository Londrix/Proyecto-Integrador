<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use Illuminate\Support\Facades\Auth;

class EmpresaController extends Controller
{
    /**
     * Muestra la vista para crear una empresa.
     */
    public function index()
    {
        return view('nombre');
    }

    /**
     * Valida y almacena una nueva empresa para el usuario autenticado.
     * Limpia la sesión de simulaciones anteriores para evitar contaminación de datos.
     */
    public function guardar(Request $request)
    {
        $request->validate([
            'empresa' => 'required|string|max:100',
            'giro'    => 'required|in:Industrial,Comercial,Servicios',
        ]);

        $empresa = Empresa::create([
            'nombre'  => $request->empresa,
            'giro'    => $request->giro,
            'id_user' => Auth::id(),
        ]);

        // Evitar contaminación de datos entre simulaciones anteriores
        session()->forget(['id_oferta', 'tipo_oferta', 'cantidad_unidades', 'total_materiales']);

        // Establecer la empresa activa en la sesión del usuario
        session([
            'id_empresa' => $empresa->id_empresa,
            'empresa'    => $empresa->nombre,
            'giro'       => $empresa->giro,
        ]);

        return redirect()->route('oferta.index')
            ->with('success', 'Empresa creada exitosamente. Configura tu oferta comercial.');
    }
}
