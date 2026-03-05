<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Usuario;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Usuario>
 */
class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;
     
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->name(),
            'apellido_materno' => $this->faker->lastName(),
            'apellido_paterno' => $this->faker->lastName(),
            'edad' => $this->faker->numberBetween(17, 65),
            'correo' => $this->faker->unique()->safeEmail(),
            'telefono' => $this->faker->phoneNumber(),
            'password' => bcrypt('password'),
        ];
    }
}
