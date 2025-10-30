<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $fillable = [//atributos que se necesitan para crear un dato
        
        'dia',
        'hora_inicio',
        'hora_fin'
    ];
}
