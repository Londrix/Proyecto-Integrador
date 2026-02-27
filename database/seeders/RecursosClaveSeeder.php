<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RecursoClave;

class RecursoClaveSeeder extends Seeder
{
    public function run(): void
    {
        RecursoClave::create([
            'fisicos' => 'Maquinaria pesada, grúas y herramientas industriales',
            'humanos' => 'Ingenieros civiles, arquitectos y obreros',
            'financieros' => 'Capital de inversión $5,000,000 MXN',
            'id_empresa' => 1,
        ]);

        RecursoClave::create([
            'fisicos' => 'Equipo de mantenimiento y herramientas especializadas',
            'humanos' => 'Técnicos certificados y supervisores industriales',
            'financieros' => 'Presupuesto operativo $2,000,000 MXN',
            'id_empresa' => 2,
        ]);
    }
}