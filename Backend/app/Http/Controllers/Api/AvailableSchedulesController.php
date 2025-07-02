<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AvailableSchedule;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\DoctorWorkPattern;
use Illuminate\Support\Facades\DB;

class AvailableSchedulesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index(Request $request)
    {
        //Lista todas los horarios de los doctores solo prueba
        $doctorId = $request->query('doctor_id'); 

        $query = AvailableSchedule::query();

        if ($doctorId) {
            $query->where('doctor_id', $doctorId);
        }

        $schedules = $query->orderBy('date')
                        ->orderBy('start_time')
                        ->get();

        return response()->json([
            'count' => $schedules->count(),
            'data' => $schedules,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function generate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        $workPatterns = DoctorWorkPattern::where('is_active', true)->get();

        foreach ($workPatterns as $pattern) {
            $currentDate = $startDate->copy();

            while ($currentDate <= $endDate) {
                // Compara el día en español usando el enum y un mapeo
                $daysMap = [
                    'Monday' => 'Lunes',
                    'Tuesday' => 'Martes',
                    'Wednesday' => 'Miércoles',
                    'Thursday' => 'Jueves',
                    'Friday' => 'Viernes',
                    'Saturday' => 'Sábado',
                    'Sunday' => 'Domingo',
                ];

                $currentDaySpanish = $daysMap[$currentDate->format('l')] ?? null;

                if ($currentDaySpanish && $currentDaySpanish === $pattern->day_of_week) {

                    // Ya que $pattern->start_time_pattern y end_time_pattern son objetos Carbon
                    $slotStart = Carbon::instance($pattern->start_time_pattern);
                $endTime = Carbon::instance($pattern->end_time_pattern);

                    while ($slotStart->lt($endTime)) {
                        $slotEnd = $slotStart->copy()->addMinutes($pattern->slot_duration_minutes);

                        AvailableSchedule::updateOrCreate([
                            'doctor_id' => $pattern->doctor_id,
                            'clinic_id' => $pattern->clinic_id,
                            'date' => $currentDate->toDateString(),
                            'start_time' => $slotStart->format('H:i:s'),
                        ], [
                            'end_time' => $slotEnd->format('H:i:s'),
                            'available' => true,
                        ]);

                        $slotStart->addMinutes($pattern->slot_duration_minutes);
                    }
                }

                $currentDate->addDay();
            }
        }

        return response()->json(['message' => 'Horarios generados exitosamente']);
    }
}