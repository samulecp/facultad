<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PisoController;
use App\Http\Controllers\AulaController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\RolPermisoController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\GrupoMateriaController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\AsignacionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\CargaHorariaController;
use App\Http\Controllers\ConsultaPerfilController;





Route::get('/', [LoginController::class, 'showLoginForm'])->name('login.form');

// 👉 Ruta para procesar el formulario de login
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// 👉 Ruta para cerrar sesión
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// 👉 Ruta del panel de bienvenida

// Rutas protegidas
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/panel', function () {
    return view('panel.bienvenida');
})->name('panel.bienvenida');

    // CRUDs básicos
    Route::resource('usuarios', UserController::class);
    Route::resource('pisos', PisoController::class);
    Route::resource('aulas', AulaController::class);
    Route::resource('materias', MateriaController::class);
    Route::resource('grupos', GrupoController::class);
    Route::resource('horarios', HorarioController::class);

    // Asignaciones y relaciones
    Route::post('/asignar/rol', [RolPermisoController::class, 'asignarRol'])->name('rol.asignar');
    Route::post('/asignar/grupo-materia', [GrupoMateriaController::class, 'store'])->name('grupo.materia.store');
    Route::post('/asignar/docente', [AsignacionController::class, 'asignarDocente'])->name('asignar.docente');
    Route::post('/asignar/clase-aula', [AsignacionController::class, 'asignarClaseAula'])->name('asignar.clase.aula');
    Route::post('/asignar/horario-clase', [AsignacionController::class, 'asignarHorarioClase'])->name('asignar.horario.clase');

    // Asistencia
    Route::get('/asistencia', [AsistenciaController::class, 'index'])->name('asistencia.index');
    Route::post('/asistencia/marcar', [AsistenciaController::class, 'marcar'])->name('asistencia.marcar');

    // Reportes y consultas
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/generar', [ReporteController::class, 'generar'])->name('reportes.generar');
    Route::get('/carga-horaria', [CargaHorariaController::class, 'index'])->name('carga.index');
    Route::get('/perfil/consultar', [ConsultaPerfilController::class, 'index'])->name('perfil.consultar');
});


/*Route::get('/', function () {
    return view('welcome');
});*/
