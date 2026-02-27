<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Empresa;

class EmpresaSeeder extends Seeder
{
    public function run(): void
    {
        Empresa::create([
            'nombre' => 'Constructora del Norte',
            'giro' => 'Construcción'
        ]);

        Empresa::create([
            'nombre' => 'Tecnologías Laguna',
            'giro' => 'Software'
        ]);
    }
}