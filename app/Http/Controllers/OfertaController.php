<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Oferta;

class OfertaController extends Controller
{
    public function index()
    {
        return view('oferta');
    }

    public function guardar(Request $request)
    {
        // Validar datos del formulario
        $request->validate([
            'tipo_oferta' => 'required|in:Producto,Servicio',
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        // Empresa temporal para pruebas
        $idEmpresa = 1;

        // Guardar en la base de datos
        $oferta = Oferta::create([
            'tipo_oferta'     => $request->tipo_oferta,
            'nombre'          => $request->nombre,
            'descripcion'     => $request->descripcion,
            'id_empresa'      => $idEmpresa,
            'margen_ganancia' => 0,
            'costo_total'     => 0,
            'precio_venta'    => 0,
        ]);

        // Guardar ID en sesión
        session(['id_oferta' => $oferta->id_oferta]);

        // Redirigir a la misma página
        return redirect()->back()
            ->with('success', '¡Idea de negocio registrada con éxito!');
    }

    public function show($id)
    {
        $oferta = Oferta::findOrFail($id);

        return response()->json($oferta);
    }

    public function update(Request $request, $id)
    {
        $oferta = Oferta::findOrFail($id);

        $oferta->update($request->all());

        return response()->json([
            'message' => 'Oferta actualizada correctamente',
            'data' => $oferta
        ]);
    }

    public function destroy($id)
    {
        $oferta = Oferta::findOrFail($id);

        $oferta->delete();

        return response()->json([
            'message' => 'Oferta eliminada correctamente'
        ]);
    }
}