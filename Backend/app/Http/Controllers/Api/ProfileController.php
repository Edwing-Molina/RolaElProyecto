<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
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
    public function show(Request $request)
    {
        $user = $request->user();
        $relations = [];
        if ($user->patient) {
            $relations['patient'] = $user->patient;
        }

        if ($user->doctor) {
            $relations['doctor'] = $user->doctor;
            $relations['specialties'] = $user->doctor->specialtys()->get()->map(function ($specialty) {
                return [
                    'id' => $specialty->id,
                    'name' => $specialty->name,
                ];
            });
        }

        return response()->json([
            'message' => 'Perfil de usuario recuperado exitosamente.',
            'data' => array_merge($user->toArray(), $relations)
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $user->update($request->only(['name', 'phone']));

        if ($user->patient) {
            $patientData = $request->input('patient', []);

            if (isset($patientData['gender']) && !in_array($patientData['gender'], \App\Enums\Genres::toArray())) {
                return response()->json([
                    'message' => 'El género proporcionado no es válido.',
                ], 422);
            }

            if (isset($patientData['gender'])) {
                $user->patient->gender = $patientData['gender'];
            }

            $user->patient->update($patientData);
        }

        if ($user->doctor) {
            $user->doctor->update($request->input('doctor', []));

            if ($request->has('specialty_ids')) {
                $specialtyIds = $request->input('specialty_ids');

                $validSpecialties = \App\Models\Specialty::whereIn('id', $specialtyIds)->pluck('id')->toArray();

                if (count($validSpecialties) !== count($specialtyIds)) {
                    return response()->json([
                        'message' => 'Una o mas especialidades invalidas.',
                    ], 422);
                }

                $user->doctor->specialtys()->sync($specialtyIds);
            }
        }

        return response()->json([
            'message' => 'Perfil de usuario actualizado.',
            'data' => $user->load('patient', 'doctor.specialtys'),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Display the specified resource for other users.
     */
    public function showOtherUser($id)
    {
        $user = \App\Models\User::with(['patient', 'doctor'])->findOrFail($id);

        $relations = [];
        if ($user->patient) {
            $relations['patient'] = $user->patient;
        }

        if ($user->doctor) {
            $doctor = $user->doctor->makeHidden(['license_number']); // Ocultar la cédula profesional
            $relations['doctor'] = $doctor;
            $relations['specialties'] = $doctor->specialtys()->get()->map(function ($specialty) {
                return [
                    'id' => $specialty->id,
                    'name' => $specialty->name,
                ];
            });
        }

        return response()->json([
            'message' => 'User profile retrieved successfully.',
            'data' => array_merge($user->toArray(), $relations),
        ], 200);
    }
}
