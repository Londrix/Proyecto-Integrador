<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Muestra el Dashboard con las empresas registradas por el usuario autenticado.
     */
    public function index()
    {
        $empresas = Empresa::where('id_user', Auth::id())
            ->with(['ofertas'])
            ->latest('id_empresa')
            ->get();

        return view('dashboard', compact('empresas'));
    }

    /**
     * Permite seleccionar una empresa existente para continuar su simulación.
     */
    public function seleccionar($id)
    {
        $empresa = Empresa::where('id_user', Auth::id())
            ->where('id_empresa', $id)
            ->firstOrFail();

        $oferta = $empresa->ofertas()->latest('id_oferta')->first();

        session([
            'id_empresa'  => $empresa->id_empresa,
            'empresa'     => $empresa->nombre,
            'giro'        => $empresa->giro,
            'id_oferta'   => $oferta ? $oferta->id_oferta : null,
            'tipo_oferta' => $oferta ? $oferta->tipo_oferta : null,
        ]);

        return redirect()->route('resumen');
    }

    /**
     * Elimina una empresa y sus datos simulados asociados en cascada.
     */
    public function destroy($id)
    {
        $empresa = Empresa::where('id_empresa', $id)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        $empresa->delete();

        if (session('id_empresa') == $id) {
            session()->forget(['id_empresa', 'empresa', 'giro', 'id_oferta', 'tipo_oferta']);
        }

        return redirect()->route('dashboard')->with('success', 'Simulación eliminada correctamente.');
    }
}
