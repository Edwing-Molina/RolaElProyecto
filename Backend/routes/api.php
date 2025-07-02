<?php


use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\SpecialtyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\PatientAppointmentController;
use App\Http\Controllers\Api\AvailableSchedulesController;
use App\Models\Appointment;

require __DIR__.'/auth.php';

Route::middleware('auth:sanctum')->group(function() {

    //rutas generales, se controla el acceso con policies para asegurar que cada usuario solo pueda acceder a su propio perfil
    //Route::get('/profile',[ProfileController::class, 'show']);


    // rutas para usuarios con el rol de pacientes
    Route::middleware('role:patient')->group(function() {

        Route::prefix('appointments')->group(function() {

            Route::post('/',[AppointmentController::class, 'store']);

            Route::get('/',[AppointmentController::class, 'index']);

        });


        Route::prefix('doctors')->group(function () {

            Route::get('/', [DoctorController::class, 'index']);

        });
        
    });
    

    //rutas para usuarios con el rol de doctores
    Route::middleware('role:doctor')->group(function(){
        
        Route::prefix('appointments')->group(function() {

            Route::post('/', [AppointmentController::class, 'store']);

            Route::get('/', [AppointmentController::class, 'index']);

        });

    });

});

Route::get('/specialties/search', [SpecialtyController::class, 'search']);
Route::get('/specialties', [SpecialtyController::class, 'index']);
Route::get('/appointments', [PatientAppointmentController::class, 'index']);
Route::put('/appointments/cancel', [PatientAppointmentController::class, 'edit']);
Route::post('/available-schedules/generate', [AvailableSchedulesController::class, 'generate']);

//Esta la puse de mas y solo mustra todos los horarios de todos los doctores.
//Route::get('/available-schedules', [AvailableSchedulesController::class, 'index']);