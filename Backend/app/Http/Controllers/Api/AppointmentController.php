<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest; 
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class AppointmentController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Policy: verifica que el usuario puede ver citas como doctor
        $this->authorize('viewAnyAsDoctor', Appointment::class);

        // Obtén el doctor relacionado con el usuario
        $doctor = $user->doctor;
        if (!$doctor) {
            return response()->json(['message' => 'El usuario no es un doctor'], 403);
        }

        $query = Appointment::where('doctor_id', $doctor->id);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('from_date') && $request->has('to_date')) {
            $query->whereBetween('appointment_date', [$request->from_date, $request->to_date]);
        }

        $appointments = $query->paginate($request->get('per_page', 10));

        return response()->json($appointments, 200);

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
    public function destroy(Request $appointment)
    {

    }
        //
}
