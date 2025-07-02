<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\AppointmentController;

require __DIR__.'/auth.php';

Route::middleware('auth:sanctum')->group(function () {

    // Rutas para usuarios con el rol de pacientes
    Route::middleware('role:patient')->prefix('appointments')->group(function () {
        Route::post('/', [AppointmentController::class, 'store']);
        Route::get('/', [AppointmentController::class, 'index']);
    });

    Route::middleware('role:patient')->prefix('doctors')->group(function () {
        Route::get('/', [DoctorController::class, 'index']);
    });

    // Rutas para usuarios con el rol de doctores
    Route::middleware('role:doctor')->prefix('appointments')->group(function () {
        Route::post('/', [AppointmentController::class, 'store']);
        Route::get('/', [AppointmentController::class, 'index']);
    });

    Route::middleware('role:doctor')->group(function () {
        Route::post('/doctor-work-patterns', [AppointmentController::class, 'storeWorkPattern']);
    });

});

