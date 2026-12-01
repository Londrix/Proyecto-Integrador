<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Oferta;
use App\Models\RecursosProducto;
use App\Models\RecursosServicio;
use App\Models\Materiales;
use Illuminate\Support\Facades\Auth;

class FinanzasController extends Controller
{
    /**
     * Resuelve y valida la empresa y oferta activas del usuario actual.
     */
    private function resolverContexto()
    {
        $idEmpresa = session('id_empresa');
        $idOferta  = session('id_oferta');

        $empresa = Empresa::where('id_user', Auth::id())
            ->when($idEmpresa, fn($q) => $q->where('id_empresa', $idEmpresa))
            ->latest('id_empresa')
            ->first();

        if (!$empresa) {
            return null;
        }

        $oferta = Oferta::where('id_empresa', $empresa->id_empresa)
            ->when($idOferta, fn($q) => $q->where('id_oferta', $idOferta))
            ->latest('id_oferta')
            ->first();

        if (!$oferta) {
            return null;
        }

        // Refrescar sesión activa
        session([
            'id_empresa'  => $empresa->id_empresa,
            'id_oferta'   => $oferta->id_oferta,
            'tipo_oferta' => $oferta->tipo_oferta,
        ]);

        return ['empresa' => $empresa, 'oferta' => $oferta];
    }

    /**
     * Muestra la vista correspondiente según el tipo de oferta (Producto o Servicio).
     */
    public function index()
    {
        $contexto = $this->resolverContexto();

        if (!$contexto) {
            return redirect()->route('oferta.index')
                ->with('error', 'Por favor, configura una oferta válida para tu empresa.');
        }

        if ($contexto['oferta']->tipo_oferta === 'Producto') {
            return view('recursosproducto');
        } elseif ($contexto['oferta']->tipo_oferta === 'Servicio') {
            return view('recursoServicio');
        }

        return redirect()->route('oferta.index')->with('error', 'Tipo de oferta no reconocido.');
    }

    /**
     * Guarda o actualiza los recursos financieros para un Producto.
     */
    public function guardarProducto(Request $request)
    {
        $request->validate([
            'monto_inicial' => 'required|numeric|min:0',
            'costos_fijos'  => 'required|numeric|min:0',
        ]);

        $contexto = $this->resolverContexto();
        if (!$contexto) {
            return redirect()->route('empresa.index')
                ->with('error', 'Sesión expirada o empresa no encontrada.');
        }

        // Actualizar o crear evitando duplicidad de registros
        RecursosProducto::updateOrCreate(
            ['id_empresa' => $contexto['empresa']->id_empresa],
            [
                'monto_inicial' => $request->monto_inicial,
                'costos_fijos'  => $request->costos_fijos,
            ]
        );

        return redirect()->route('materiales')
            ->with('success', 'Recursos del producto registrados. Ahora define los materiales e insumos.');
    }

    /**
     * Guarda o actualiza los recursos financieros para un Servicio.
     */
    public function guardarServicio(Request $request)
    {
        $request->validate([
            'monto_inicial'       => 'required|numeric|min:0',
            'flujo_mensual'       => 'required|numeric|min:0',
            'costos_fijos'        => 'required|numeric|min:0',
            'requiere_materiales' => 'required|in:0,1',
        ]);

        $contexto = $this->resolverContexto();
        if (!$contexto) {
            return redirect()->route('empresa.index')
                ->with('error', 'Sesión expirada o empresa no encontrada.');
        }

        $idEmpresa = $contexto['empresa']->id_empresa;

        RecursosServicio::updateOrCreate(
            ['id_empresa' => $idEmpresa],
            [
                'monto_inicial' => $request->monto_inicial,
                'flujo_mensual' => $request->flujo_mensual,
                'costos_fijos'  => $request->costos_fijos,
            ]
        );

        if ($request->requiere_materiales == '1') {
            return redirect()->route('materiales')
                ->with('success', 'Recursos del servicio guardados. Configura tus materiales.');
        } else {
            // Si no requiere materiales, limpiamos registros residuales de materiales para evitar contaminación
            Materiales::where('id_empresa', $idEmpresa)->delete();

            return redirect()->route('calculos.servicio')
                ->with('success', 'Servicio configurado sin materiales. Procede con el cálculo de tarifas.');
        }
    }
}
