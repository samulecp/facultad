<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    protected $fillable = [//atributos que se necesitan para crear un dato
        
        'nombre',
        'sueldo',
        'telefono',
        'especialidad',
        'fecha_contrato',
        'id_user'
    ];
}
