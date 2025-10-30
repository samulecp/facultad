<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class PanelController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Obtenemos los permisos del rol del usuario
        $permisos = $user->rol->permisos()->get();

        $modulos = [];

        foreach ($permisos as $permiso) {
            $modulos[] = [
                'nombre' => ucwords(str_replace('_', ' ', $permiso->nombre)),
                'ruta' => $permiso->nombre, // debe existir como route name
                'icono' => $this->iconoPorPermiso($permiso->nombre),
                'color' => $this->colorPorPermiso($permiso->nombre),
            ];
        }

        return view('panel.bienvenida', compact('modulos', 'user'));
    }

    private function iconoPorPermiso($nombre_cu)
    {
        $map = [
            'gestionar_usuario' => 'bi-people-fill',
            'gestionar_aula' => 'bi-door-closed-fill',
            'marcar_asistencia' => 'bi-check2-square',
            'generar_reporte' => 'bi-bar-chart-fill',
            // agrega todos tus CU
        ];
        return $map[$nombre_cu] ?? 'bi-app';
    }

    private function colorPorPermiso($nombre_cu)
    {
        $map = [
            'gestionar_usuario' => 'primary',
            'gestionar_aula' => 'success',
            'marcar_asistencia' => 'warning',
            'generar_reporte' => 'info',
            // agrega todos tus CU
        ];
        return $map[$nombre_cu] ?? 'secondary';
    }
}
