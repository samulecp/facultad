<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrativo extends Model
{
    protected $fillable = [//atributos que se necesitan para crear un dato
        
        'nombre',
        'sueldo',
        'telefono',
        'id_user'
    ];
}
