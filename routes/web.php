<?php

use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\AuthWebController;
use App\Http\Controllers\DashboardIndividualController;
use App\Http\Controllers\DashboardTesisController;
use App\Http\Controllers\DirectorJustificacionController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JustificacionController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS (Sin registro público habilitado)
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthWebController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthWebController::class, 'login'])
    ->name('login.post');

Route::post('/demo-login/{role}', [AuthWebController::class, 'demoLogin'])
    ->whereIn('role', ['director', 'auxiliar'])
    ->middleware('throttle:20,1')
    ->name('demo.login');

Route::post('/logout', [AuthWebController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| GESTIÓN DE PERSONAL Y ASISTENCIAS (DIRECTOR / ADMINISTRADOR)
|--------------------------------------------------------------------------
*/

Route::middleware(['session.auth', 'role:director,administrador'])->group(function () {
    Route::get('/asistencias', [AsistenciaController::class, 'index'])
        ->name('asistencias.index');

    Route::get('/docentes', [DocenteController::class, 'index'])
        ->name('docentes.index');
    Route::get('/docentes/create', [DocenteController::class, 'create'])
        ->name('docentes.create');
    Route::post('/docentes', [DocenteController::class, 'store'])
        ->name('docentes.store');
    Route::get('/docentes/exito/{id}', [DocenteController::class, 'exito'])
        ->name('docentes.exito');
    Route::get('/docentes-exportar-pdf', [DocenteController::class, 'exportarPDF'])
        ->middleware('throttle:20,1')
        ->name('docentes.exportar-pdf');
    Route::get('/docentes/pdf/{id}', [DocenteController::class, 'generarPDF'])
        ->middleware('throttle:20,1')
        ->name('docentes.pdf');
    Route::get('/docentes/{id}', [DocenteController::class, 'show'])
        ->name('docentes.show');
    Route::get('/docentes/{id}/edit', [DocenteController::class, 'edit'])
        ->name('docentes.edit');
    Route::put('/docentes/{id}', [DocenteController::class, 'update'])
        ->name('docentes.update');
    Route::delete('/docentes/{id}', [DocenteController::class, 'destroy'])
        ->name('docentes.destroy');

    Route::get('/auditorias', [AuditoriaController::class, 'index'])
        ->name('auditorias.index');
    Route::get('/auditorias/exportar-pdf', [AuditoriaController::class, 'exportarPDF'])
        ->middleware('throttle:20,1')
        ->name('auditorias.exportar-pdf');
    Route::get('/auditorias/{id}', [AuditoriaController::class, 'show'])
        ->name('auditorias.show');

    Route::get('/asistencias/resumen-docente/{id}', [AsistenciaController::class, 'resumenPorDocente'])
        ->name('asistencias.resumen');

    Route::get('/director/justificaciones', [DirectorJustificacionController::class, 'index'])
        ->name('director.justificaciones');
    Route::get('/director/justificaciones/exportar-pdf', [DirectorJustificacionController::class, 'exportarPDF'])
        ->middleware('throttle:20,1')
        ->name('director.justificaciones.exportar-pdf');
    Route::post('/director/justificaciones/{id}/resolver', [DirectorJustificacionController::class, 'resolver'])
        ->name('director.justificaciones.resolver');

    Route::get('/usuarios/crear', [UsuarioController::class, 'create'])
        ->name('usuarios.create');
    Route::post('/usuarios', [UsuarioController::class, 'store'])
        ->name('usuarios.store');
    Route::get('/usuarios', [UsuarioController::class, 'index'])
        ->name('usuarios.index');
    Route::get('/usuarios/{id}', [UsuarioController::class, 'show'])
        ->name('usuarios.show');
    Route::get('/usuarios/{id}/edit', [UsuarioController::class, 'edit'])
        ->name('usuarios.edit');
    Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])
        ->name('usuarios.update');
    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])
        ->name('usuarios.destroy');

    Route::get('/dashboard-tesis', [DashboardTesisController::class, 'index'])
        ->name('dashboard.tesis');
    Route::get('/metricas-personal', [DashboardTesisController::class, 'metricas'])
        ->name('dashboard.metricas');
    Route::get('/metricas-personal/exportar-pdf', [DashboardTesisController::class, 'exportarPDF'])
        ->middleware('throttle:20,1')
        ->name('dashboard.metricas.export-pdf');
    Route::get('/metricas-personal/exportar-excel', [DashboardTesisController::class, 'exportarExcel'])
        ->name('dashboard.metricas.export-excel');
    Route::get('/metricas-personal/ficha-tecnica', [DashboardTesisController::class, 'fichaTecnica'])
        ->name('dashboard.metricas.ficha-tecnica');

    Route::get('/dashboard-individual/{id_docente}', [DashboardIndividualController::class, 'show'])
        ->name('dashboard.individual');
    Route::get('/dashboard-individual/{id_docente}/pdf', [DashboardIndividualController::class, 'generarPDF'])
        ->middleware('throttle:20,1')
        ->name('dashboard.individual.pdf');
});

// Ver justificación (solo lectura) - usuarios autenticados
Route::middleware(['session.auth'])
    ->get('justificaciones/{id}/show', [JustificacionController::class, 'show'])
    ->name('justificaciones.show');

/*
|--------------------------------------------------------------------------
| ASISTENCIA / ESCÁNER QR (AUXILIAR + ESTACIÓN DE ESCANEO)
|--------------------------------------------------------------------------
*/

Route::middleware(['session.auth', 'role:auxiliar,estacion_escaneo'])->group(function () {
    Route::get('/asistencia/escanear', [AsistenciaController::class, 'escanear'])
        ->name('asistencia.escanear');
    Route::post('/asistencia/registrar', [AsistenciaController::class, 'registrar'])
        ->middleware('throttle:20,1')
        ->name('asistencia.registrar');
    Route::get('/asistencia/exitosa/{id}', [AsistenciaController::class, 'exitosa'])
        ->name('asistencia.exitosa');
});

/*
|--------------------------------------------------------------------------
| VISTA PERSONAL Y JUSTIFICACIONES (AUXILIAR + DOCENTE)
|--------------------------------------------------------------------------
*/

Route::middleware(['session.auth', 'role:auxiliar,docente'])->group(function () {
    Route::get('/asistencias/personal', [AsistenciaController::class, 'personalIndex'])
        ->name('asistencias.personal');

    Route::get('/justificaciones/create/{id_asistencia}', [JustificacionController::class, 'create'])
        ->name('justificaciones.create');
    Route::post('/justificaciones', [JustificacionController::class, 'store'])
        ->name('justificaciones.store');
    Route::get('/justificaciones/{id}/edit', [JustificacionController::class, 'edit'])
        ->name('justificaciones.edit');
    Route::put('/justificaciones/{id}', [JustificacionController::class, 'update'])
        ->name('justificaciones.update');
    Route::delete('/justificaciones/{id}', [JustificacionController::class, 'destroy'])
        ->name('justificaciones.destroy');
});

// Exportar PDF de asistencias (auxiliar + director + administrador)
Route::middleware(['session.auth', 'role:auxiliar,director,administrador'])->group(function () {
    Route::get('/asistencias/exportar-pdf', [AsistenciaController::class, 'exportarPDF'])
        ->middleware('throttle:20,1')
        ->name('asistencias.exportar-pdf');
});
