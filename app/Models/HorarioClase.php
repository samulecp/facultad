<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HorarioClase extends Model
{
    protected $fillable = [//atributos que se necesitan para crear un dato
        
        'id_horario',
        'id_grupoMateria'
    ];
}
