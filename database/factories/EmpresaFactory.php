<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Empresa;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Empresa>
 */
class EmpresaFactory extends Factory
{
    protected $model = Empresa::class;
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->company(),
            'giro' => $this->faker->randomElement(['Comercial', 'Industrial', 'Servicios']),
            'id_usuario' => $this->faker->numberBetween(1, 20),
        ];
    }
}
