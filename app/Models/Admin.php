<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = [//atributos que se necesitan para crear un dato
        
        'nombre',
        'telefono',
        'id_user'
    ];
}
