<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorWorkPattern;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Validator;



class DoctorAppointmentController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user->hasRole('doctor')) {
            return response()->json([
                'message' => 'No autorizado. Solo los doctores pueden acceder a esta ruta.',
                'status' => 'error'
            ], 403);
        }

        $user->load('roles');

        $doctor = Doctor::where('user_id', $user->id)->first();

        if (!$doctor) {
            return response()->json([
                'message' => 'Doctor no encontrado.',
                'status' => 'error'
            ], 404);
        }

        $query = Appointment::whereHas('availableSchedule', function ($query) use ($doctor) {
            $query->where('doctor_id', $doctor->id);
        });

        if ($request->has('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->has('from_date') && $request->has('to_date')) {
            $query->whereHas('availableSchedule', function ($query) use ($request) {
                $query->whereBetween('date', [$request->query('from_date'), $request->query('to_date')]);
            });
        }

        $query->with(['availableSchedule', 'patient.user']);

        $perPage = $request->get('per_page', 10);
        $appointments = $query->paginate($perPage);

        return response()->json([
            'message' => 'Citas obtenidas correctamente.',
            'data' => $appointments,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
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
    public function update(Request $request, $appointment_id)
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $appointment = Appointment::where('id', $appointment_id)
            ->whereHas('availableSchedule', function ($query) use ($doctor) {
                $query->where('doctor_id', $doctor->id);
            })
            ->first();

        if (!$appointment) {
            return response()->json(['message' => 'Cita no encontrada o no pertenece al doctor.'], 404);
        }

        if ($appointment->status === \App\Enums\AppointmentStatus::Completado->value) {
            return response()->json(['message' => 'La cita ya está completada.'], 400);
        }

        $appointment->status = \App\Enums\AppointmentStatus::Completado->value;
        $appointment->save();

        return response()->json([
            'message' => 'Cita marcada como completada.',
            'appointment' => $appointment
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $appointment)
    {

    }
        //
}
