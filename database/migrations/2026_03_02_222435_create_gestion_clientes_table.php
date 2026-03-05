<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gestion_clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombres'); 
            $table->string('apellidos'); 
            $table->string('tipo_identificacion'); 
            $table->string('numero_identificacion')->unique(); 
            $table->string('telefono'); 
            $table->string('email')->unique(); 
            $table->date('fecha_nacimiento'); 
            $table->enum('genero',['Masculino','Femenino','otro']); 
            $table->foreignId('plan_id')->constrained('planes')->onDelete('cascade'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gestion_clientes');
    }
};
