<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\SpecialtyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\DoctorAppointmentController;
use App\Http\Controllers\Api\PatientAppointmentController;
use App\Http\Controllers\Api\AvailableSchedulesController;
use App\Http\Controllers\Api\WorkPatternsController;
use App\Models\Doctor;
use App\Models\Patient;

require __DIR__.'/auth.php';

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me',[ProfileController::class, 'show']);
    Route::put('/me',[ProfileController::class, 'update']);

    // Rutas para usuarios con el rol de pacientes
    Route::middleware('role:patient')->group(function() {

        Route::prefix('appointments')->group(function() {

            Route::post('/create',[PatientAppointmentController::class, 'store']);

            Route::get('/patients',[PatientAppointmentController::class, 'index']);
            
            Route::put('/cancel', [PatientAppointmentController::class, 'edit']);
        });

        Route::prefix('doctors')->group(function () {

            Route::get('/', [DoctorController::class, 'index']);

        });

        Route::prefix('specialtys')->group(function () {

            Route::get('/', [SpecialtyController::class, 'index']);

        });
        
    });

    // Rutas para usuarios con el rol de doctores
    Route::middleware('role:doctor')->group(function () {

        Route::prefix('appointments')->group(function() {

                Route::post('/', [DoctorAppointmentController::class, 'store']);

                Route::get('/', [DoctorAppointmentController::class, 'index']);

                Route::put('/complete', [DoctorAppointmentController::class, 'update']);
                
            });
        
        Route::prefix('available-schedules')->group(function() {

            Route::get('/', [AvailableSchedulesController::class, 'index']);

            Route::post('/generate', [AvailableSchedulesController::class, 'generate']);

        });

        Route::apiResource('work-patterns', WorkPatternsController::class);


        });

});