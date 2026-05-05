<?php

namespace App\Http\Controllers;

use App\Models\Oferta;
use App\Models\Empresa;
use Illuminate\Http\Request;

class OfertaController extends Controller
{
    /**
     * Muestra todas las ofertas de una empresa específica.
     */
    public function index($id_empresa)
    {
        $empresa = Empresa::findOrFail($id_empresa);
        $ofertas = Oferta::where('empresa_id', $id_empresa)->get();

        return view('ofertas.index', compact('empresa', 'ofertas'));
    }

    /**
     * Almacena una nueva oferta.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipo_oferta'     => 'required|string',
            'nombre'          => 'required|string|max:255',
            'descripcion'     => 'nullable|string',
            'margen_ganancia' => 'required|numeric',
            'costo_total'     => 'required|numeric',
            'precio_venta'    => 'required|numeric',
            'empresa_id'      => 'required|exists:empresa,id_empresa',
        ]);

        Oferta::create($request->all());

        return redirect()->back()->with('success', 'Oferta creada exitosamente.');
    }

    /**
     * Muestra una oferta específica.
     */
    public function show($id)
    {
        // Usamos la primaryKey id_oferta que definiste en tu modelo
        $oferta = Oferta::where('id_oferta', $id)->firstOrFail();
        return view('ofertas.show', compact('oferta'));
    }

    /**
     * Actualiza una oferta existente.
     */
    public function update(Request $request, $id)
    {
        $oferta = Oferta::where('id_oferta', $id)->firstOrFail();
        
        $request->validate([
            'nombre'       => 'required|string|max:255',
            'precio_venta' => 'required|numeric',
        ]);

        $oferta->update($request->all());

        return redirect()->back()->with('success', 'Oferta actualizada.');
    }

    /**
     * Elimina una oferta.
     */
    public function destroy($id)
    {
        $oferta = Oferta::where('id_oferta', $id)->firstOrFail();
        $oferta->delete();

        return redirect()->back()->with('success', 'Oferta eliminada.');
    }
}
