<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Plan;
use App\Models\GestionCliente;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    // Ejecutamos el seeder a la base de datos
    public function run(): void
    {
        
        // Crear tres planes
        $planes = Plan::factory()->count(3)->create();

        // Crear 10 clientes asignándoles un plan aleatorio
        GestionCliente::factory()->count(10)->create([
            'plan_id' => function() use ($planes) {
                return $planes->random()->id;
            }
        ]);
    }
}
