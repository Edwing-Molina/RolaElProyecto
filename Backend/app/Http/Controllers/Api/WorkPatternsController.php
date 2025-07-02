<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DoctorWorkPattern;
use Illuminate\Validation\Rule;
use App\Enums\DayOfWeek;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class WorkPatternsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $workPatterns = DoctorWorkPattern::with(['doctor', 'clinic'])->get();

        return response()->json([
            'message' => 'Work patterns retrieved successfully.',
            'data' => $workPatterns
        ], 200);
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
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $user = $request->user();

        $doctor = $user->doctor;
        if (!$doctor) {
            return response()->json(['message' => 'Doctor not found for the authenticated user.'], 403);
        }

        $workPattern = DoctorWorkPattern::where('id', $id)->where('doctor_id', $doctor->id)->first();

        if (!$workPattern) {
            return response()->json(['message' => 'Work pattern not found or does not belong to the authenticated doctor.'], 404);
        }

        return response()->json([
            'message' => 'Work pattern retrieved successfully.',
            'data' => $workPattern
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = $request->user();

        $doctor = $user->doctor;
        if (!$doctor) {
            return response()->json(['message' => 'Doctor not found for the authenticated user.'], 403);
        }

        $workPattern = DoctorWorkPattern::where('id', $id)->where('doctor_id', $doctor->id)->first();

        if (!$workPattern) {
            return response()->json(['message' => 'Work pattern not found or does not belong to the authenticated doctor.'], 404);
        }

        $validatedData = $request->validate([
            'day_of_week' => ['required', Rule::in(DayOfWeek::cases())],
            'start_time_pattern' => 'required|date_format:H:i:s',
            'end_time_pattern' => 'required|date_format:H:i:s|after:start_time_pattern',
            'slot_duration_minutes' => 'required|integer|min:1',
            'is_active' => 'required|boolean',
            'start_date_effective' => 'required|date',
            'end_date_effective' => 'nullable|date|after_or_equal:start_date_effective',
        ]);

        $workPattern->update($validatedData);

        return response()->json([
            'message' => 'Work pattern updated successfully.',
            'data' => $workPattern
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
