<?php

use App\Http\Controllers\ParkingController;
use App\Http\Controllers\PlantaController;
use App\Http\Controllers\PlazaController;
use App\Http\Controllers\TarifaController;
use App\Http\Controllers\RegistroAccesoController;
use App\Http\Controllers\ProfileController;

// Quita el middleware auth:sanctum y usa web para mantener la sesión
Route::middleware('web')->group(function () {
    Route::get('/parkings', function () {
        return \App\Models\Parking::select('idParking', 'nombreParking', 'direccionParking', 'ciudadParking', 'plazasDisponibles')->get();
    });
    Route::get('/plantas/{planta}/plazas', [PlazaController::class, 'getPlazas']);
    Route::post('/plazas/{plaza}/aparcar', [PlazaController::class, 'aparcar']);
    Route::post('/plazas/{plaza}/desaparcar', [PlazaController::class, 'desaparcar']);
    Route::post('/plazas/{plaza}/bloquear', [PlazaController::class, 'bloquear']);
    Route::post('/plazas/{plaza}/desbloquear', [PlazaController::class, 'desbloquear']);

    // Rutas de Reservas
    Route::get('/reservas', [\App\Http\Controllers\Api\ReservaController::class, 'index']);
    Route::post('/reservas', [\App\Http\Controllers\Api\ReservaController::class, 'store']);
    Route::get('/reservas/{id}', [\App\Http\Controllers\Api\ReservaController::class, 'show']);
    Route::put('/reservas/{id}/cancelar', [\App\Http\Controllers\Api\ReservaController::class, 'cancel']);
    Route::get('/parkings/{id}/plazas-disponibles', [\App\Http\Controllers\Api\ReservaController::class, 'getPlazasDisponibles']);
}); 