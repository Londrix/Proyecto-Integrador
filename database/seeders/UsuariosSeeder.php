<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        Usuario::create([
            'nombre' => 'Juan',
            'apellido_paterno' => 'Pérez',
            'apellido_materno' => 'Gómez',
            'edad' => 30,
            'correo' => 'juan.perez@empresa.com',
            'telefono' => '8711234567',
            'password' => Hash::make('12345678'),
            'id_empresa' => 1,
        ]);

        Usuario::create([
            'nombre' => 'María',
            'apellido_paterno' => 'López',
            'apellido_materno' => 'Hernández',
            'edad' => 28,
            'correo' => 'maria.lopez@empresa.com',
            'telefono' => '8717654321',
            'password' => Hash::make('password123'),
            'id_empresa' => 2,
        ]);

        Usuario::create([
            'nombre' => 'Carlos',
            'apellido_paterno' => 'Ramírez',
            'apellido_materno' => 'Torres',
            'edad' => 35,
            'correo' => 'carlos.ramirez@empresa.com',
            'telefono' => '8719988776',
            'password' => Hash::make('admin2024'),
            'id_empresa' => 1,
        ]);
    }
}