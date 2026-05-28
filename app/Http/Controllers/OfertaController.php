<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Oferta;
use Illuminate\Support\Facades\Auth;

class OfertaController extends Controller
{
    public function index()
    {
        // Verificar que el usuario tenga empresa antes de mostrar el formulario
        $usuario = Auth::user();
        $empresa = Empresa::where('id_user', $usuario->id)->first();
        
        if (!$empresa) {
            return redirect()->route('empresa.index')
                ->with('error', 'Primero debes registrar tu empresa.');
        }
        
        return view('oferta');
    }

    //funcion de guardado de oferta, con validación de campos y redirección a la siguiente vista
    public function guardar(Request $request)
    {
        // Validar datos del formulario
        $request->validate([
            'tipo_oferta' => 'required|in:Producto,Servicio',
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        // Obtener la empresa del usuario autenticado
        $usuario = Auth::user();
        $empresa = Empresa::where('id_user', $usuario->id)->first();
        
        if (!$empresa) {
            return redirect()->route('empresa.index')
                ->with('error', 'Primero debes crear una empresa.');
        }

        // Guardar en la base de datos
        $oferta = Oferta::create([
            'tipo_oferta'     => $request->tipo_oferta,
            'nombre'          => $request->nombre,
            'descripcion'     => $request->descripcion,
            'margen_ganancia' => 0,
            'costo_total'     => 0,
            'precio_venta'    => 0,
            'id_empresa'      => $empresa->id_empresa
        ]);

        // Guardar ID en sesión
        session(['id_oferta' => $oferta->id_oferta]);
        session(['id_empresa' => $empresa->id_empresa]);

        // Redirigir a la siguiente vista
        return redirect()->route('recursos.index')
            ->with('success', 'Oferta creada correctamente. Ahora puedes agregar detalles.');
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