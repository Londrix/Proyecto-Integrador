<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\RecursosClave;

class RecursosClaveFactory extends Factory
{
    protected $model = RecursosClave::class;
    public function definition(): array
    {
        return [
            'fisicos' => $this->faker->sentence(),
            'humanos' => $this->faker->numberBetween(1, 5),
            'financieros' => $this->faker->sentence(),
            'id_empresa' => $this->faker->numberBetween(1, 20),
        ];
    }
}
