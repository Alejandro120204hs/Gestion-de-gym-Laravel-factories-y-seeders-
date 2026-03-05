<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plan extends Model
{
    use HasFactory; 

    // Especificamos el nombre de la tabla si no sigue la convención de Laravel
    protected $table = 'planes'; 

    protected $fillable = [
        'tipo_de_plan',
        'precio',
        'descripcion',
    ];
}
