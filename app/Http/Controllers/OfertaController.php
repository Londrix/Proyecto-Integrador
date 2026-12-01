<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Oferta;
use Illuminate\Support\Facades\Auth;

class OfertaController extends Controller
{
    /**
     * Muestra el formulario para definir la oferta comercial.
     */
    public function index()
    {
        $idEmpresa = session('id_empresa');
        
        // Buscar la empresa activa o la más reciente perteneciente al usuario autenticado
        $empresa = Empresa::where('id_user', Auth::id())
            ->when($idEmpresa, fn($q) => $q->where('id_empresa', $idEmpresa))
            ->latest('id_empresa')
            ->first();

        if (!$empresa) {
            return redirect()->route('empresa.index')
                ->with('error', 'Primero debes registrar tu empresa.');
        }

        session(['id_empresa' => $empresa->id_empresa]);

        return view('oferta');
    }

    /**
     * Valida y crea la oferta comercial para la empresa activa.
     */
    public function guardar(Request $request)
    {
        $request->validate([
            'tipo_oferta' => 'required|in:Producto,Servicio',
            'nombre'      => 'required|string|max:200',
            'descripcion' => 'nullable|string',
        ]);

        $idEmpresa = session('id_empresa');
        $empresa = Empresa::where('id_user', Auth::id())
            ->when($idEmpresa, fn($q) => $q->where('id_empresa', $idEmpresa))
            ->latest('id_empresa')
            ->first();

        if (!$empresa) {
            return redirect()->route('empresa.index')
                ->with('error', 'Primero debes crear una empresa.');
        }

        // Crear la oferta asociada estrictamente a la empresa activa
        $oferta = Oferta::create([
            'tipo_oferta'     => $request->tipo_oferta,
            'nombre'          => $request->nombre,
            'descripcion'     => $request->descripcion ?? '',
            'margen_ganancia' => 0,
            'costo_total'     => 0,
            'precio_venta'    => 0,
            'id_empresa'      => $empresa->id_empresa,
        ]);

        // Registrar IDs y tipo de oferta en sesión
        session([
            'id_empresa'  => $empresa->id_empresa,
            'id_oferta'   => $oferta->id_oferta,
            'tipo_oferta' => $oferta->tipo_oferta,
        ]);

        return redirect()->route('recursos.index')
            ->with('success', 'Oferta creada correctamente. Configura los recursos financieros.');
    }

    public function show($id)
    {
        $oferta = Oferta::whereHas('empresa', fn($q) => $q->where('id_user', Auth::id()))
            ->findOrFail($id);

        return response()->json($oferta);
    }

    public function update(Request $request, $id)
    {
        $oferta = Oferta::whereHas('empresa', fn($q) => $q->where('id_user', Auth::id()))
            ->findOrFail($id);

        $oferta->update($request->only(['nombre', 'descripcion', 'margen_ganancia', 'costo_total', 'precio_venta']));

        return response()->json([
            'message' => 'Oferta actualizada correctamente',
            'data'    => $oferta,
        ]);
    }

    public function destroy($id)
    {
        $oferta = Oferta::whereHas('empresa', fn($q) => $q->where('id_user', Auth::id()))
            ->findOrFail($id);

        $oferta->delete();

        return response()->json([
            'message' => 'Oferta eliminada correctamente',
        ]);
    }
}
