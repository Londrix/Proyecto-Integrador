<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Auth;
use App\Models\Empresa;
use App\Models\Oferta;
use App\Models\Materiales;
use Illuminate\Support\Facades\DB;

class ResumenController extends Controller
{
    private function getDatos()
    {
        $idEmpresa = session('id_empresa');
        $idOferta  = session('id_oferta');

        $empresa  = Empresa::find($idEmpresa);
        $oferta   = Oferta::find($idOferta);

        $recursos = DB::table('recursos_producto')
            ->where('id_empresa', $idEmpresa)
            ->first();

        $materiales = DB::table('materiales')
            ->where('id_empresa', $idEmpresa)
            ->get();

        return [
            'empresa'           => $empresa,
            'oferta'            => $oferta,
            'recursos'          => $recursos,
            'directos'          => $materiales->where('tipo', 'Directo'),
            'indirectos'        => $materiales->where('tipo', 'Indirectos'),
            'utensilios'        => $materiales->where('tipo', 'Utensilio'),
        ];
    }

    public function index()
    {
        $datos = $this->getDatos();
        return view('resumen', $datos);
    }

    public function generarPDF()
    {
        $datos = $this->getDatos();
        $pdf = PDF::loadView('resumen', $datos);
        return $pdf->download('resumen-proyecto.pdf');
    }
}