<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\GestionCliente;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GestionCliente>
 */
class GestionClienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = GestionCliente::class;
    public function definition(): array
    {
        // Generamos los datos falsos para cada campo
        return [
            'nombres' => $this->faker->firstName(),
            'apellidos' => $this->faker->lastName(),
            'tipo_identificacion' => $this->faker->randomElement(['Cedula', 'Pasaporte', 'Tarjeta de identidad']),
            'numero_identificacion' => $this->faker->unique()->randomNumber(8),
            'telefono' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'fecha_nacimiento' => $this->faker->date('Y-m-d'),
            'genero' => $this->faker->randomElement(['Masculino', 'Femenino', 'Otro']), 
            'plan_id' => \App\Models\Plan::inRandomOrder()->first()->id,// Asociamos un plan aleatorio
        ];
    }
}
