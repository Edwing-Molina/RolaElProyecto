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


class AppointmentController extends Controller
{
    use AuthorizesRequests;

    /**
     * Listar citas del doctor autenticado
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
     * Registrar una cita
     */
    public function store(StoreAppointmentRequest $request)
    {
        $patientUser = Auth::user();

        $patientId = $patientUser->id;

        $doctorId = $request->doctor_id;

        $doctor = Doctor::where('user_id', $doctorId)->first();

        if (!$doctor) {
            return response()->json(['message' => 'Doctor seleccionado no válido.'], 422);
        }
    }

    /**
     * Crear un patrón de trabajo recurrente del doctor
     */
    public function storeWorkPattern(Request $request)
    {
        $request->validate([
            'clinic_id'             => 'required|exists:clinics,id',
            'day_of_week'           => ['required', Rule::in(\App\Enums\DayOfWeek::toArray())],
            'start_time_pattern'    => 'required|date_format:H:i',
            'end_time_pattern'      => 'required|date_format:H:i|after:start_time_pattern',
            'slot_duration_minutes' => 'required|integer|min:1',
            'is_active'             => 'required|boolean',
            'start_date_effective'  => 'nullable|date',
            'end_date_effective'    => 'nullable|date|after_or_equal:start_date_effective',
        ]);

        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        // Aplicar Policy si quieres mayor control
        $this->authorize('viewAnyAsDoctor', Appointment::class);

        $pattern = DoctorWorkPattern::create([
            'doctor_id'             => $doctor->id,
            'clinic_id'             => $request->clinic_id,
            'day_of_week'           => $request->day_of_week,
            'start_time_pattern'    => $request->start_time_pattern,
            'end_time_pattern'      => $request->end_time_pattern,
            'slot_duration_minutes' => $request->slot_duration_minutes,
            'is_active'             => $request->is_active,
            'start_date_effective'  => $request->start_date_effective,
            'end_date_effective'    => $request->end_date_effective,
        ]);

        return response()->json([
            'message' => 'Patrón de trabajo registrado exitosamente.',
            'data'    => $pattern
        ], 201);
    }
    
    /**
     * Completar una cita (Doctor)
     */
    public function complete(Request $request)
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

    public function show(Appointment $appointment)
    {
        //
    }

    public function update(Request $request, Appointment $appointment)
    {
        //
    }

    public function destroy(Request $appointment)
    {
        //
    }
}

