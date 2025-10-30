<?php

namespace Database\Seeders;

use App\Models\Permiso;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermisoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nombres=['iniciar_sesion','cerrar_sesion','usuario','piso','aula','materia','horario','grupo','asignar_rolPermiso','perfil','asignar_grupoMateria','marcar_asistencia','asignar_docente','asignar_claseAula','asignar_horarioClase','generar_reporte','gestionar_panel','generar_perfiles','consultar_cargaHoraria','consultar_perfil'];

        foreach($nombres as $key => $nombre){
            Permiso::create(['nombre' => $nombre]);
        }
    }
}
