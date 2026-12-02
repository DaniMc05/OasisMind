<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\PsicologoController;
use App\Http\Controllers\RegistroController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', function () {
    return auth()->check()
        ? redirect()->route('panel')
        : redirect(route('home') . '#login-form');
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/panel', [PanelController::class, 'index'])->name('panel');
    Route::delete('/cuenta', [CuentaController::class, 'destroy'])->name('cuenta.destroy');
    Route::get('/documentos/{documento}/descargar', [DocumentoController::class, 'descargar'])
        ->name('documentos.descargar');

    Route::middleware('rol:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('panel');
        Route::patch('/usuarios/{usuario}', [AdminController::class, 'actualizarUsuario'])->name('usuarios.update');
        Route::patch('/psicologos/{psicologo}', [AdminController::class, 'actualizarPsicologo'])->name('psicologos.update');
        Route::post('/especialidades', [AdminController::class, 'crearEspecialidad'])->name('especialidades.store');
        Route::delete('/especialidades/{especialidad}', [AdminController::class, 'eliminarEspecialidad'])->name('especialidades.destroy');
        Route::patch('/pagos/{pago}', [AdminController::class, 'actualizarPago'])->name('pagos.update');
        Route::post('/notificaciones', [AdminController::class, 'enviarNotificacion'])->name('notificaciones.store');
    });

    Route::middleware('rol:psicologo')->prefix('psicologo')->name('psicologo.')->group(function () {
        Route::get('/', [PsicologoController::class, 'index'])->name('panel');
        Route::patch('/perfil', [PsicologoController::class, 'actualizarPerfil'])->name('perfil.update');
        Route::patch('/citas/{cita}/estado', [PsicologoController::class, 'actualizarCitaEstado'])->name('citas.estado');
        Route::post('/disponibilidad', [PsicologoController::class, 'guardarDisponibilidad'])->name('disponibilidad.store');
        Route::delete('/disponibilidad/{disponibilidad}', [PsicologoController::class, 'eliminarDisponibilidad'])->name('disponibilidad.destroy');
        Route::post('/historial', [PsicologoController::class, 'guardarHistorial'])->name('historial.store');
        Route::post('/documentos', [PsicologoController::class, 'subirDocumento'])->name('documentos.store');
    });

    Route::middleware('rol:paciente')->prefix('paciente')->name('paciente.')->group(function () {
        Route::get('/', [PacienteController::class, 'index'])->name('panel');
        Route::post('/citas', [PacienteController::class, 'crearCita'])->name('citas.store');
        Route::patch('/citas/{cita}/cancelar', [PacienteController::class, 'cancelarCita'])->name('citas.cancelar');
        Route::post('/pagos', [PacienteController::class, 'registrarPago'])->name('pagos.store');
        Route::post('/chatbot', [PacienteController::class, 'chatbotMensaje'])->name('chatbot');
    });
});

Route::prefix('registro')->group(function () {
    Route::get('/', [RegistroController::class, 'index'])->name('registro');
    Route::get('/paciente', [RegistroController::class, 'createPaciente'])->name('registro.paciente');
    Route::post('/paciente', [RegistroController::class, 'storePaciente'])->name('registro.paciente.store');
    Route::get('/psicologo', [RegistroController::class, 'createPsicologo'])->name('registro.psicologo');
    Route::post('/psicologo', [RegistroController::class, 'storePsicologo'])->name('registro.psicologo.store');
});
