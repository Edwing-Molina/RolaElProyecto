<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\AvailableSchedule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PatientAppointmentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Buscar paciente relacionado
        $patient = Patient::where('user_id', $user->id)->first();

        // Validar si existe
        if (!$patient) {
            return response()->json([
                'message' => 'Paciente no encontrado.',
                'status' => 'error'
            ], 404);
        }

        // Usar solo si el paciente existe
        $query = Appointment::where('appointments.patient_id', $patient->id)
            ->join('available_schedules', 'appointments.available_schedule_id', '=', 'available_schedules.id')
            ->select('appointments.*')  
            ->with('doctor');

        if ($request->filled('status')) {
            $query->where('appointments.status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('available_schedules.date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('available_schedules.date', '<=', $request->to_date);
        }

        $perPage = $request->get('per_page', 10);
        $appointments = $query->orderBy('available_schedules.date', 'desc')->paginate($perPage);

        if ($appointments->total() === 0) {
            return response()->json([
                'message' => 'No se encontraron citas con los filtros proporcionados.',
                'status' => 'empty',
                'data' => []
            ], 200);
        }

        return response()->json([
            'message' => 'Citas obtenidas correctamente.',
            'status' => 'success',
            'data' => $appointments
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
            'specialty_id' => [
                'required',
                'integer',
                'exists:specialtys,id',
            ],
            'appointment_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
            ],
            'appointment_time' => [
                'required',
                'date_format:H:i',
            ],
        ], [
            // Mensajes de error
        ]);

        $doctorUser = Doctor::where('user_id', $request->doctor_id)->first();

        if (!$doctorUser || !$doctorUser->user || !$doctorUser->user->hasRole('doctor')) {
            return response()->json(['message' => 'El ID de doctor proporcionado no corresponde a un doctor válido.'], 400);
        }

        $requestedDateTime = Carbon::parse($request->appointment_date . ' ' . $request->appointment_time);

        $availableSchedule = AvailableSchedule::where('doctor_id', $doctorUser->id)
                                              ->where('date', $requestedDateTime->toDateString())
                                              ->where('start_time', $requestedDateTime->format('H:i:s'))
                                              ->where('available', true)
                                              ->first();

        if (!$availableSchedule) {
            return response()->json(['message' => 'El doctor no tiene un horario disponible en la fecha y hora seleccionadas.'], 400);
        }

        $existingAppointment = Appointment::where('available_schedule_id', $availableSchedule->id)
                                          ->whereIn('status', [AppointmentStatus::Pendiente->value, AppointmentStatus::Completado->value]) // Usar valores del Enum
                                          ->exists();

        if ($existingAppointment) {
            return response()->json(['message' => 'El horario seleccionado ya está reservado.'], 400);
        }

        $patientUser = Auth::user();

        $appointment = new Appointment();
        $appointment->patient_id = $patientUser->id;
        $appointment->available_schedule_id = $availableSchedule->id;
        $appointment->status = AppointmentStatus::Pendiente->value;

        $appointment->save();

        return response()->json([
            'message' => 'Cita creada exitosamente.',
            'appointment' => $appointment
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {

        $user = $request->user();

        $patient = Patient::where('user_id', $user->id)->first();
        if (!$patient) {
            return response()->json(['message' => 'Paciente no encontrado.'], 404);
        }

        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
        ]);

        $appointment = Appointment::where('id', $validated['appointment_id'])
            ->where('patient_id', $patient->id)
            ->first();

        if (!$appointment) {
            return response()->json(['message' => 'Cita no encontrada o no pertenece al paciente.'], 404);
        }

        
        $appointment->status = AppointmentStatus::Cancelada->value ?? 'cancelada';
        $appointment->save();

        return response()->json([
            'message' => 'Cita cancelada correctamente.',
            'data' => $appointment,
        ]);
    }


}
