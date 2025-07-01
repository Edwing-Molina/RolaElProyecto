<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\AppointmentController;

require __DIR__.'/auth.php';

Route::post('mobile/login',[AuthController::class, 'login'])->name('api.mobile.login');

Route::middleware('auth:sanctum')->group(function () { 

    Route::post('/mobile/logout', [AuthController::class, 'logout'])->name('api.mobile.logout');

    Route::get('/user', function (Request $request) {
        return $request->user();
    })->name('user.show'); 

});

Route::get('/doctors', [DoctorController::class, 'index']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/appointments/doctor', [AppointmentController::class, 'doctorAppointments']);
}); 