<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Oferta;

class OfertaSeeder extends Seeder
{
    public function run(): void
    {
        $costo = 200000;
        $margen = 25;

        Oferta::create([
            'tipo_oferta' => 'Servicio',
            'nombre' => 'Construcción Residencial',
            'descripcion' => 'Proyecto completo de construcción de vivienda',
            'margen_ganancia' => $margen,
            'costo_total' => $costo,
            'precio_venta' => $costo + ($costo * $margen / 100),
            'empresa_id' => 1,
        ]);

        Oferta::create([
            'tipo_oferta' => 'Servicio',
            'nombre' => 'Mantenimiento Industrial',
            'descripcion' => 'Servicio mensual de mantenimiento preventivo',
            'margen_ganancia' => 20,
            'costo_total' => 80000,
            'precio_venta' => 96000,
            'empresa_id' => 2,
        ]);
    }
}