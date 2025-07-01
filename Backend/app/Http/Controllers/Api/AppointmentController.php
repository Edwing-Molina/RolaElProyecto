<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AppointmentController extends Controller
{
    use AuthorizesRequests;

    public function doctorAppointments(Request $request)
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
}
