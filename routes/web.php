<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProspectoController;
use App\Http\Controllers\SolicitudesController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CatalogoOpcionController;
use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\AsesorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\LogSistemaController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SettingsController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas y de Inicio
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
})->middleware('guest');

// Formulario externo para prospectos (Carga y Guardado)
Route::get('/form', [SolicitudesController::class, 'showForm'])->name('solicitudes.form');
Route::post('/form', [SolicitudesController::class, 'store'])->name('solicitudes.store');
Route::get('/form/modalidades-por-carrera', [SolicitudesController::class, 'modalidadesPorCarrera'])->name('modalidades.por-carrera');


/*
|--------------------------------------------------------------------------
| Rutas de Autenticación (Guest)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/forgotPassword', function () {
        return view('auth.forgotPassword');
    })->name('forgotPassword');

    Route::post('/forgotPassword', [AuthController::class, 'forgotPassword'])->middleware('throttle:3,10');
    Route::get('/resetPassword/{email}', [AuthController::class, 'showResetForm'])->name('password.reset.view')->middleware('signed');
    Route::post('/validateResetToken', [AuthController::class, 'validateToken'])->name('password.verify.token')->middleware('throttle:5,5');
    Route::post('/resetPassword/update', [AuthController::class, 'updatePassword'])->name('password.update')->middleware('throttle:5,5');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Rutas Protegidas (Middleware Auth)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Rutas solo para ADMINISTRADOR (protegidas a nivel servidor)
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->group(function () {

        // --- GESTIÓN DE SOLICITUDES ---
        Route::get('/applications/asesores-por-especialidad', [SolicitudesController::class, 'getAsesoresPorEspecialidad'])->name('asesores.especialidad');
        Route::get('/applications', [SolicitudesController::class, 'index'])->name('applications');
        Route::put('/applications/{id}', [SolicitudesController::class, 'update'])->name('applications.update');
        Route::delete('/applications/{id}', [SolicitudesController::class, 'destroy'])->name('applications.destroy');
        Route::post('/applications/{id}/asignar', [SolicitudesController::class, 'asignar'])->name('applications.asignar');
        Route::post('/applications/auto-asignar', [SolicitudesController::class, 'autoAsignar'])->name('applications.autoAsignar');
        Route::post('/applications/import', [SolicitudesController::class, 'import'])->name('applications.import');

        // --- ASESORES (CRUD) ---
        Route::get('/advisors', [AsesorController::class, 'index'])->name('advisors');
        Route::post('/advisors', [AsesorController::class, 'store'])->name('advisors.store');
        Route::put('/advisors/{id}', [AsesorController::class, 'update'])->name('advisors.update');
        Route::delete('/advisors/{id}', [AsesorController::class, 'destroy'])->name('advisors.destroy');
        Route::post('/advisors/{id}/toggle', [AsesorController::class, 'toggleStatus'])->name('advisors.toggle');

        // --- CATÁLOGOS ---
        Route::get('/catalogs', [CatalogoController::class, 'index'])->name('catalogs');
        Route::post('/catalogs', [CatalogoController::class, 'store'])->name('catalogs.store');
        Route::put('/catalogs/{catalogo}', [CatalogoController::class, 'update'])->name('catalogs.update');
        Route::delete('/catalogs/{catalogo}', [CatalogoController::class, 'destroy'])->name('catalogs.destroy');

        // --- OPCIONES DE CATÁLOGO (CRUD individual) ---
        // {catalogo} es el slug fijo: genero | carreras | preparatorias | modalidades.
        Route::post('/catalogs/{catalogo}/opciones', [CatalogoOpcionController::class, 'store'])->name('catalogo-opciones.store');
        Route::put('/catalogs/{catalogo}/opciones/{opcion}', [CatalogoOpcionController::class, 'update'])->name('catalogo-opciones.update');
        Route::delete('/catalogs/{catalogo}/opciones/{opcion}', [CatalogoOpcionController::class, 'destroy'])->name('catalogo-opciones.destroy');
        Route::put('/catalogs/{catalogo}/opciones/{opcion}/modalidades', [CatalogoOpcionController::class, 'sincronizarModalidades'])->name('catalogo-opciones.sincronizar-modalidades');

        // --- LOGS DEL SISTEMA ---
        Route::get('/logs', [LogSistemaController::class, 'index'])->name('logs');
        Route::put('/prospects/{id}/reasignar-asesor', [ProspectoController::class, 'reasignarAsesor'])
            ->name('prospectos.reasignar-asesor');
    });

    // --- GESTIÓN DE PROSPECTOS ---
    Route::get('/prospects', [ProspectoController::class, 'index'])->name('prospects');

    // --- ALUMNOS (inscritos) ---
    Route::get('/alumnos', [AlumnoController::class, 'index'])->name('alumnos');
    Route::post('/prospectos/{id}/aprobar', [ProspectoController::class, 'aprobar'])->name('prospectos.aprobar');
    Route::post('/prospectos/{id}/rechazar', [ProspectoController::class, 'rechazar'])->name('prospectos.rechazar');
    Route::put('/prospectos/{id}/marcar-inscrito', [ProspectoController::class, 'marcarInscrito'])->name('prospectos.marcar-inscrito');
    Route::delete('/prospectos/{id}/eliminar', [ProspectoController::class, 'destroy']);
    Route::post('/prospectos/enviar-correo-custom', [ProspectoController::class, 'enviarCorreoCustom']);

    // --- BITÁCORA ---
    Route::get('/bitacora/prospecto/{id}', [BitacoraController::class, 'getBitacora']);
    Route::post('/bitacora/guardar', [BitacoraController::class, 'store']);
    Route::put('/bitacora/actualizar/{id}', [BitacoraController::class, 'update'])->name('bitacora.actualizar');
    Route::delete('/bitacora/eliminar/{id}', [BitacoraController::class, 'destroy'])->name('bitacora.eliminar');

    // --- VISTAS GENERALES / REPORTES ---
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports');
    Route::get('/announcements', function () {
        return view('announcements');
    })->name('announcements');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::post('/settings/email/verify', [SettingsController::class, 'verifyEmailCode'])->name('settings.email.verify');
    Route::post('/settings/email/resend', [SettingsController::class, 'resendEmailCode'])->name('settings.email.resend');
    Route::delete('/settings/email/cancel', [SettingsController::class, 'cancelEmailChange'])->name('settings.email.cancel');
});