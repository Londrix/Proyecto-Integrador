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
        // 1. Validamos los datos que vienen del formulario
        $request->validate([
            'tipo_oferta' => 'required|in:producto,servicio',
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        // 2. Recuperamos el ID de la empresa (se asume que se guardó en sesión previamente)
        // Si usas autenticación directa también podría ser: auth()->user()->empresa->id_empresa
        $idEmpresa = session('id_empresa'); 

        if (!$idEmpresa) {
            return redirect()->back()->withErrors(['error' => 'No se encontró una empresa activa en la simulación.']);
        }

        // 3. Creamos el registro en la base de datos
        // Nota: Los campos 'costo_total', 'precio_venta' y 'margen_ganancia' se quedan vacíos o en 0
        // ya que los calcularás en las siguientes vistas del simulador.
        $oferta = Oferta::create([
            'tipo_oferta' => $request->tipo_oferta,
            'nombre'      => $request->nombre,
            'descripcion' => $request->descripcion,
            'id_empresa'  => $idEmpresa,
            'margen_ganancia' => 0,
            'costo_total'     => 0,
            'precio_venta'    => 0,
        ]);

        // 4. Guardamos el ID de la oferta en la sesión para usarlo en los siguientes pasos (materiales/costos)
        session(['id_oferta' => $oferta->id_oferta]);

        // 5. Redirigimos a la siguiente fase del simulador
        // Puedes cambiar 'oferta.index' por la ruta de tu siguiente vista
        return redirect()->route('recursos')->with('success', '¡Idea de negocio registrada con éxito!');
    }
}