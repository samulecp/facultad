<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $fillable = [//atributos que se necesitan para crear un dato
        
        'fecha',
        'observacion',
        'id_docente'
    ];
}
