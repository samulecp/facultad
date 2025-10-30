<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClaseAula extends Model
{
    protected $fillable = [//atributos que se necesitan para crear un dato
        
        'id_aula',
        'id_grupoMateria'
    ];
}
