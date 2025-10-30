<?php

namespace Database\Seeders;

use App\Models\RolPermiso;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolPermisoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rol_permisos =[
            ['id_rol' => 1, 'id_permiso' => 1],
            ['id_rol' => 1, 'id_permiso' => 2],
            ['id_rol' => 1, 'id_permiso' => 3],
            ['id_rol' => 1, 'id_permiso' => 4],
            ['id_rol' => 1, 'id_permiso' => 5],
            ['id_rol' => 1, 'id_permiso' => 6],
            ['id_rol' => 1, 'id_permiso' => 7],
            ['id_rol' => 1, 'id_permiso' => 8],
            ['id_rol' => 1, 'id_permiso' => 9],
            ['id_rol' => 1, 'id_permiso' => 10],
            ['id_rol' => 1, 'id_permiso' => 11],
            ['id_rol' => 1, 'id_permiso' => 12],
            ['id_rol' => 1, 'id_permiso' => 13],
            ['id_rol' => 1, 'id_permiso' => 14],
            ['id_rol' => 1, 'id_permiso' => 15],
            ['id_rol' => 1, 'id_permiso' => 16],
            ['id_rol' => 1, 'id_permiso' => 17],
            ['id_rol' => 1, 'id_permiso' => 18],
            ['id_rol' => 1, 'id_permiso' => 19],
            ['id_rol' => 1, 'id_permiso' => 20],

            ['id_rol' => 2, 'id_permiso' => 1],
            ['id_rol' => 2, 'id_permiso' => 2],
            ['id_rol' => 2, 'id_permiso' => 12],
            ['id_rol' => 2, 'id_permiso' => 20],

            ['id_rol' => 3, 'id_permiso' => 1],
            ['id_rol' => 3, 'id_permiso' => 2],
            ['id_rol' => 3, 'id_permiso' => 12],
            ['id_rol' => 3, 'id_permiso' => 16],
            ['id_rol' => 3, 'id_permiso' => 17],
            ['id_rol' => 3, 'id_permiso' => 20],

            ['id_rol' => 4, 'id_permiso' => 1],
            ['id_rol' => 4, 'id_permiso' => 2],
            ['id_rol' => 4, 'id_permiso' => 4],
            ['id_rol' => 4, 'id_permiso' => 5],
            ['id_rol' => 4, 'id_permiso' => 6],
            ['id_rol' => 4, 'id_permiso' => 7],
            ['id_rol' => 4, 'id_permiso' => 8],
            ['id_rol' => 4, 'id_permiso' => 10],
            ['id_rol' => 4, 'id_permiso' => 12],
            ['id_rol' => 4, 'id_permiso' => 16],
            ['id_rol' => 4, 'id_permiso' => 17],
            ['id_rol' => 4, 'id_permiso' => 18],
            ['id_rol' => 4, 'id_permiso' => 19],
            ['id_rol' => 4, 'id_permiso' => 20],

            ['id_rol' => 5, 'id_permiso' => 1],
            ['id_rol' => 5, 'id_permiso' => 2],
            ['id_rol' => 5, 'id_permiso' => 11],
            ['id_rol' => 5, 'id_permiso' => 12],
            ['id_rol' => 5, 'id_permiso' => 13],
            ['id_rol' => 5, 'id_permiso' => 14],
            ['id_rol' => 5, 'id_permiso' => 15],
            ['id_rol' => 5, 'id_permiso' => 19],
            ['id_rol' => 5, 'id_permiso' => 20]

        ];

        foreach($rol_permisos as $key => $rol_permiso){
            RolPermiso::create([
                'id_rol' => $rol_permiso['id_rol'],
                'id_permiso' => $rol_permiso['id_permiso'],
            
            ]);
        }
    }
}
