<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Plan;

class GestionCliente extends Model
{

    use HasFactory;

    // Definimos los campos que se pueden asignar masivamente
    protected $fillable = [
        'nombres',
        'apellidos',
        'tipo_identificacion',
        'numero_identificacion',
        'telefono',
        'email',
        'fecha_nacimiento',
        'genero',
        'plan_id',
    ];

    // Relacion con el modelo plan
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    
}
