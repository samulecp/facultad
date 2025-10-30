<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrupoMateria extends Model
{
    protected $fillable = [//atributos que se necesitan para crear un dato
        
        'id_matera',
        'id_grupo',
        'id_docente'
    ];
}
