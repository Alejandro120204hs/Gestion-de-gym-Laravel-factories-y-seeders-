<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Plan;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Plan>
 */
class PlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    // Especificamos el modelo asociado a esta fábrica
    protected $model = Plan::class;

    public function definition(): array
    {
        // Generamos los datos falsos para cada campo
        return [
            
            'tipo_de_plan' => $this->faker->randomElement(['Basico', 'Premium', 'Plus']),
            'precio' => $this->faker->randomFloat(2, 10, 100),
            'descripcion' => $this->faker->sentence(),
        ];
    }
}
