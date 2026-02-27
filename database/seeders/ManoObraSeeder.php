<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ManoObra;

class ManoObraSeeder extends Seeder
{
    public function run(): void
    {
        ManoObra::create([
            'horas_trabajo' => null,
            'costo_hora' => null,
            'subtotal' => null,
            'oferta_id' => null,
        ]);

        ManoObra::create([
            'horas_trabajo' => null,
            'costo_hora' => null,
            'subtotal' => null,
            'oferta_id' => null,
        ]);
    }
}
