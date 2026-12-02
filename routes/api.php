<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SolicitudesController;
use App\Http\Controllers\Api\NotificacionController;
use App\Http\Controllers\Api\DashboardController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/solicitudes', [SolicitudesController::class, 'index']);

    // [NUEVO]: Se agregó esta ruta POST para que cuando Flutter envíe datos a '/api/solicitudes',
    // se ejecute el método store() que creamos en SolicitudesController.
    Route::post('/solicitudes', [SolicitudesController::class, 'store']);

    Route::post('/notificar-asesores', [NotificacionController::class, 'notificar']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/dashboard', [DashboardController::class, 'index']);
});