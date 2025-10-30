<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $fillable = [//atributos que se necesitan para crear un dato
        
        'nombre',
        'carga_horaria'
    ];
}
