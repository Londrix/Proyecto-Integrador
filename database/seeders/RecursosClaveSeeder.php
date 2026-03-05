<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RecursosClave;

class RecursosClaveSeeder extends Seeder
{
    public function run(): void
    {
        RecursosClave::factory()->count(20)->create();
    }
}