<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    protected $fillable = [//atributos que se necesitan para crear un dato
        
        'nombre'
    ];

    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'rol_permisos', 'id_permiso', 'id_rol');
    }
}
