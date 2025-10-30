<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    protected $fillable = [//atributos que se necesitan para crear un dato
        
        'estado',
        'id_piso'
    ];
}
