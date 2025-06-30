<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest; 
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAppointmentRequest $request)
    {
        $patientUser = Auth::user();

        $patientId = $patientUser->id;

        $doctorId = $request->doctor_id;

        $doctor = Doctor::where('user_id', $doctorId)->first();

        if(!$doctor){
            return response()->json(['message' => 'Doctor seleccionado no válido.'], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        //
    }
}
