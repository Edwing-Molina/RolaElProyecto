<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AvailableSchedule;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AvailableSchedulesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('doctor')) {
            $doctorId = $user->doctor->id ?? null;
            if (!$doctorId) {
                return response()->json(['message' => 'No autorizado.'], 403);
            }
        } else if ($user->hasRole('patient')) {
            $doctorId = $request->route('doctor_id');
            if (!$doctorId) {
                return response()->json(['message' => 'Debe proporcionar un ID de doctor.'], 400);
            }
        } else {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $query = AvailableSchedule::query()
            ->where('doctor_id', $doctorId)
            ->where('available', true);

        $schedules = $query->orderBy('date')
                        ->orderBy('start_time')
                        ->get();

        return response()->json([
            'count' => $schedules->count(),
            'data' => $schedules,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        $doctorId = $request->user()->doctor->id;

        // Delegate the logic to the AvailableSchedule model
        AvailableSchedule::generateSchedules($startDate, $endDate, $doctorId);

        return response()->json(['message' => 'Horarios generados exitosamente']);
    }

}