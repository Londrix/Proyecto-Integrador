<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Oferta;

class MaterialesController extends Controller
{
    public function index()
    {
        return view('materiales');
    }

    public function guardar(Request $request)
    {
        // Validación técnica de campos requeridos
        $request->validate([
            'materiales' => 'required|array|min:1',
            'materiales.*.nombre' => 'required|string|max:255',
            'materiales.*.tipo' => 'required|in:Directo,Indirectos,Utensilio',
            'materiales.*.cantidad' => 'required|numeric|min:0.01',
            'materiales.*.unidad_medida' => 'required|string|max:50',
            'materiales.*.precio' => 'required|numeric|min:0',
        ]);

        $id_empresa = session('id_empresa');
        $id_oferta = session('id_oferta');

        // Recuperamos el tipo de oferta (giro) para determinar el capital disponible
        $oferta = Oferta::find($id_oferta);
        $giro = $oferta ? strtolower($oferta->tipo_oferta) : 'producto';
        $capitalDisponible = 0;

        // Según el giro, recuperamos el monto inicial disponible para invertir en materiales
        if ($giro === 'producto') {
            $recurso = DB::table('recursos_producto')->where('id_empresa', $id_empresa)->first();
            $capitalDisponible = $recurso ? $recurso->monto_inicial : 0;
        } else {
            $recurso = DB::table('recursos_servicio')->where('id_empresa', $id_empresa)->first();
            $capitalDisponible = $recurso ? $recurso->monto_inicial : 0;
        }

        // Calculamos el costo total de inversión en materiales para validar contra el capital disponible
        $costoTotalInversion = 0;
        foreach ($request->materiales as $mat) {
            $costoTotalInversion += ($mat['cantidad'] * $mat['precio']);
        }

        // Validamos que el costo total de los materiales no exceda el capital disponible
        if ($costoTotalInversion > $capitalDisponible) {
            return redirect()->back()->withInput()->with(
                'error', 
                "Fondos insuficientes. El costo de los materiales (\$" . number_format($costoTotalInversion, 2) . 
                ") excede tu presupuesto / monto inicial disponible (\$" . number_format($capitalDisponible, 2) . ")."
            );
        }

        // Si la validación es exitosa, procedemos a guardar los materiales en la base de datos
        DB::beginTransaction();
        try {
            foreach ($request->materiales as $mat) {
                DB::table('materiales')->insert([
                    'id_empresa' => $id_empresa,
                    'nombre' => $mat['nombre'],
                    'tipo' => $mat['tipo'],
                    'cantidad' => $mat['cantidad'],
                    'unidad_medida' => $mat['unidad_medida'],
                    'precio' => $mat['precio'],
                    'costo_total' => $mat['cantidad'] * $mat['precio'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            DB::commit();

            // Redirige según el tipo de oferta (giro) para mostrar los cálculos correspondientes
            if ($giro === 'producto') {
                // Si es producto, lo enviamos a la ruta de los cálculos del producto
                return redirect()->route('calculos.producto')
                    ->with('success', 'Materiales del producto guardados de forma correcta.');
            } else {
                // Si es servicio, lo enviamos a la ruta de los cálculos del servicio
                return redirect()->route('calculos.servicio')
                    ->with('success', 'Materiales del servicio guardados de forma correcta.');
            }

            //este catch es para manejar cualquier error inesperado durante el proceso de guardado
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Error en el guardado: ' . $e->getMessage());
        }
    }
}