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
        $user = Auth::user();
        $this->authorize('viewAnyAsDoctor', Appointment::class);

        $doctor = $user->doctor;

        $query = Appointment::whereHas('availableSchedule', function ($query) use ($doctor) {
            $query->where('doctor_id', $doctor->id);
        });

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('from_date') && $request->has('to_date')) {
            $query->whereHas('availableSchedule', function ($query) use ($request) {
                $query->whereBetween('date', [$request->from_date, $request->to_date]);
            });
        }

        $query->with(['availableSchedule.doctor.user', 'availableSchedule.clinic', 'patient.user']);

        $appointments = $query->paginate($request->get('per_page', 10));

        return response()->json($appointments, 200);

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
    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
        ]);

        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $appointment = Appointment::where('id', $request->appointment_id)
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
        $appointment->completed_at = now();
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
