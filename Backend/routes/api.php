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

        Route::apiResource('appointments',PatientAppointmentController::class);

        Route::prefix('doctors')->group(function () {

            Route::get('/', [DoctorController::class, 'index']);

            Route::get('/{specialty_id}', [DoctorController::class, 'filterBySpecialty']);

        });

        Route::prefix('specialtys')->group(function () {

            Route::get('/', [SpecialtyController::class, 'index']);

        });
        
        Route::prefix('available-schedules')->group(function () {

            Route::get('/{doctor_id}', [AvailableSchedulesController::class, 'index']);
        
        });
        
    });

    // Rutas para usuarios con el rol de doctores
    Route::middleware('role:doctor')->group(function () {

        Route::prefix('appointments')->group(function() {

            Route::get('/doctors', [DoctorAppointmentController::class, 'index']);

            Route::put('/{appointment_id}/complete', [DoctorAppointmentController::class, 'update']);
                
            });
        
        Route::prefix('available-schedules')->group(function() {

            Route::get('/', [AvailableSchedulesController::class, 'index']);

            //Route::post('/generate', [AvailableSchedulesController::class, 'store']);

        });

        Route::apiResource('work-patterns', WorkPatternsController::class);

        });

});
