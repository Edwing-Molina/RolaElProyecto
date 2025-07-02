<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\Request;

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
        //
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

        // Liberar el horario disponible si quieres
        //$schedule = $appointment->availableSchedule; // con la relación definida en el modelo
        //if ($schedule) {
        //    $schedule->available = true;
        //    $schedule->save();
        //}

        return response()->json([
            'message' => 'Cita cancelada correctamente.',
            'data' => $appointment,
        ]);
    }


}
