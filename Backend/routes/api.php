<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

require __DIR__.'/auth.php';

Route::middleware('auth:sanctum')->group(function() {

    //rutas generales, se controla el acceso con policies para asegurar que cada usuario solo pueda acceder a su propio perfil
    //Route::get('/profile',[ProfileController::class, 'show']);


    //rutas para usuarios con el rol de pacientes
    Route::middleware('role:patient')->group(function() {

        Route::prefix('appointments')->group(function() {

            Route::post('/',[AppointmentController::class,'store']);

        });
        
    });
    

    //rutas para usuarios con el rol de doctores
    Route::middleware('role:doctor')->group(function(){
        
        //
    });

});

