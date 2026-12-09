<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\SalaController;
use App\Http\Controllers\ImagenController;
use App\Http\Mail\RecuperacionPasswordMail;
use App\Http\Controllers\RecursoDidacticoController;
use App\Models\Sala;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ReporteTriviaController;
use App\Http\Controllers\ReporteAudioguiaController;
use App\Http\Controllers\RespaldoController;
use App\Http\Controllers\TriviaAdminController;

Route::get('/', function () {
    $salas = Sala::all();
    return view('welcome', compact('salas'));
});

// --- RUTAS PÚBLICAS (Login y Recuperación) ---
Route::get('/acceso', [AuthController::class, 'showLogin'])->name('login');
Route::post('/acceso', [AuthController::class, 'login'])->name('login.store');
Route::post('/cerrar', [AuthController::class, 'logout'])->name('logout');

// Rutas públicas de recuperación de cuenta
Route::get('password/reset', [AuthController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [AuthController::class, 'reset'])->name('password.update');

// Rutas públicas interactivas del museo
Route::get('/sala/publica/{id}', [SalaController::class, 'publica'])->name('salas.publica');
Route::get('/sala/{id}/trivia', function ($id) {
    $sala = Sala::findOrFail($id);
    $preguntas = \App\Models\PreguntaTrivia::where('idSala', $id)->get();
    return view('trivias.juega', compact('sala', 'preguntas'));
})->name('trivias.juega');

Route::post('/trivia/guardar', [SalaController::class, 'guardarResultadoTrivia'])->name('trivia.guardar');

Route::post('/audioguia/registrar', [SalaController::class, 'registrarAudioguia'])->name('audioguia.registrar');

Route::middleware(['auth', 'check.inactivity'])->group(function () {

    // 🟢 1. ACCESIBLES SÓLO PARA EL ADMINISTRADOR (idRol = 1)
    Route::middleware(['role:Administrador'])->group(function () {
        Route::resource('usuarios', UsuarioController::class);

        // Respaldos
        Route::get('/admin/respaldos', [RespaldoController::class, 'index'])->name('admin.respaldos.index');
        Route::get('/admin/respaldos/generar', [RespaldoController::class, 'generar'])->name('admin.respaldos.generar');
        Route::post('/admin/respaldos/restaurar', [RespaldoController::class, 'restaurar'])->name('admin.respaldos.restaurar');
    });

    // 🔵 2. ACCESIBLES PARA ADMINISTRADOR (1) Y PERSONAL INTERNO (2)
    Route::middleware(['role:Administrador,Personal_Interno'])->group(function () {
        Route::resource('salas', SalaController::class);
        
        Route::resource('imagenes', ImagenController::class)->parameters([
            'imagenes' => 'imagen'
        ]);

        Route::resource('recursos', RecursoDidacticoController::class)->parameters([
            'recursos' => 'recurso'
        ]);

        Route::resource('admin/trivias', TriviaAdminController::class)->parameters([
            'trivias' => 'trivia'
        ]);
    });

    // 🟣 3. ACCESIBLES PARA ADMINISTRADOR (1) Y SUPERVISOR MUNICIPAL (3)
    Route::middleware(['role:Administrador,Supervisor_Municipal'])->group(function () {
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/pdf', [ReporteController::class, 'exportarPdf'])->name('reportes.pdf');
        Route::get('/reportes/excel', [ReporteController::class, 'exportarExcel'])->name('reportes.excel');

        Route::get('/reportes/trivias', [ReporteTriviaController::class, 'index'])->name('reportes.trivias.index');
        Route::get('/reportes/trivias/pdf', [ReporteTriviaController::class, 'exportarPdf'])->name('reportes.trivias.pdf');
        Route::get('/reportes/trivias/excel', [ReporteTriviaController::class, 'exportarExcel'])->name('reportes.trivias.excel');

        Route::get('/reportes/audioguias', [ReporteAudioguiaController::class, 'index'])->name('reportes.audioguias.index');
    Route::get('/reportes/audioguias/pdf', [ReporteAudioguiaController::class, 'exportarPdf'])->name('reportes.audioguias.pdf');
    Route::get('/reportes/audioguias/excel', [ReporteAudioguiaController::class, 'exportarExcel'])->name('reportes.audioguias.excel');
    });

});