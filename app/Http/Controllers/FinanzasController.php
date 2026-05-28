<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Oferta;
use App\Models\RecursosProducto;
use App\Models\RecursosServicio;

class FinanzasController extends Controller
{
    /**
     * Mostrar las vistas segun correponda si en oferta fue producto o servicio
     */
    public function index()
    {
        // Obtiene el tipo de oferta (producto o servicio) y redirige a la vista correspondiente
        $id_oferta = session('id_oferta');
        $oferta = Oferta::find($id_oferta);

        if ($oferta->tipo_oferta === 'Producto') {
            return view('recursosproducto');
        } elseif ($oferta->tipo_oferta === 'Servicio') {
            return view('recursoServicio');
        } else {
            return redirect()->route('oferta.index')->with(
                'error',
                'Por favor, selecciona una oferta primero'
            );
        }
    }

    /**
     * Las siguientes son dos funciones, una para los recursos financieros del producto y otro por si es servicio, 
     * cada una con su respectiva validación y guardado en la base de datos
     */
    
    // Función de guardado de producto
    public function guardarProducto(Request $request)
    {
        $request->validate([
            'monto_inicial' => 'required|numeric',
            'costos_fijos' => 'required|numeric',
        ]);

        RecursosProducto::create([
            'monto_inicial' => $request->monto_inicial,
            'costos_fijos' => $request->costos_fijos,
            'id_empresa' => session('id_empresa'),
            'created_at' => now(),
            'updated_at' => now()
        ]);

    // Redirige a la vista de materiales después de guardar los recursos del producto
        return redirect()->route('materiales')->with('success','Producto guardado correctamente');
    }

    // Función de guardado de servicio
    public function guardarServicio(Request $request)
    {
    // Validamos los campos de entrada para el servicio
    $request->validate([
        'monto_inicial' => 'required|numeric',
        'flujo_mensual' => 'required|numeric',
        'costos_fijos' => 'required|numeric',
        'requiere_materiales' => 'required|in:0,1' 
    ]);

    // Guardamos los datos del servicio en la base de datos
    RecursosServicio::create([
        'monto_inicial' => $request->monto_inicial,
        'flujo_mensual' => $request->flujo_mensual,
        'costos_fijos' => $request->costos_fijos,
        'id_empresa' => session('id_empresa'),
        'created_at' => now(),
        'updated_at' => now()
    ]);

    // Redirige según si el servicio requiere materiales o no
    if ($request->requiere_materiales == '1') {
        // Si Sí requiere materiales, lo mandamos a la vista de materiales
        return redirect()->route('materiales')->with('success', 'Servicio guardado. Configura tus materiales.');
    } else {
        // Si No requiere materiales, lo mandamos directo a la vista de cálculos
        return redirect()->route('calculos')->with('success', 'Servicio guardado correctamente.');
    }
}
}