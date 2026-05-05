<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Oferta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Muestra la Vista 4: Dashboard con las tarjetas de empresas.
     */
    public function index()
    {
        // Obtenemos las empresas vinculadas al usuario autenticado
        $empresas = Empresa::where('id_usuario', Auth::id())->get();

        return view('dashboard', compact('empresas'));
    }

    /**
     * Almacena una nueva empresa (Botón "Crear empresa").
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'giro' => 'required|string|max:255',
        ]);

        Empresa::create([
            'nombre' => $request->nombre,
            'giro' => $request->giro,
            'id_usuario' => Auth::id(),
        ]);

        return redirect()->route('dashboard.index')->with('success', 'Empresa creada con éxito.');
    }

    /**
     * Muestra el detalle de una empresa (Acceso directo desde la tarjeta).
     */
    public function show($id)
    {
        // Buscamos por la llave primaria personalizada de tu modelo
        $empresa = Empresa::with('usuario')->where('id_empresa', $id)->firstOrFail();

        // Verificación de seguridad
        if ($empresa->id_usuario !== Auth::id()) {
            abort(403, 'No tienes permiso para ver esta simulación.');
        }

        return view('empresas.show', compact('empresa'));
    }

    /**
     * Ejemplo de método para eliminar (Parte de la administración).
     */
    public function destroy($id)
    {
        $empresa = Empresa::where('id_empresa', $id)->where('id_usuario', Auth::id())->firstOrFail();
        $empresa->delete();

        return redirect()->route('dashboard.index')->with('success', 'Simulación eliminada.');
    }
}