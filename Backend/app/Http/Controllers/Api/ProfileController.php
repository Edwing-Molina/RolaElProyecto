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
            $relations['specialtys'] = $user->doctor->specialtys()->get()->map(function ($specialty) {
                return [
                    'id' => $specialty->id,
                    'name' => $specialty->name,
                ];
            });
            
            // Agregar clínicas y consultorios del doctor
            $relations['clinics'] = $user->doctor->clinics()->get()->map(function ($clinic) {
                return [
                    'id' => $clinic->id,
                    'name' => $clinic->name,
                    'address' => $clinic->address,
                    'office_number' => $clinic->pivot->office_number,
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

        // Debug: Log de los datos recibidos
        Log::info('Profile update request:', $request->all());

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
            $doctorData = $request->input('doctor', []);
            $user->doctor->update($doctorData);

            if ($request->has('specialty_ids')) {
                $specialtyIds = $request->input('specialty_ids');
                Log::info('Specialty IDs received:', ['specialty_ids' => $specialtyIds]);

                $validSpecialties = \App\Models\Specialty::whereIn('id', $specialtyIds)->pluck('id')->toArray();

                if (count($validSpecialties) !== count($specialtyIds)) {
                    return response()->json([
                        'message' => 'Una o mas especialidades invalidas.',
                    ], 422);
                }

                Log::info('Syncing specialties for doctor:', ['doctor_id' => $user->doctor->id, 'specialty_ids' => $specialtyIds]);
                $user->doctor->specialtys()->sync($specialtyIds);
            }

            // Buscar clínicas tanto en el nivel superior como en doctor
            $clinicsData = $request->input('clinics', $doctorData['clinics'] ?? []);
            
            if (!empty($clinicsData)) {
                $syncData = [];

                foreach ($clinicsData as $clinicData) {
                    if (isset($clinicData['clinic_id'])) {
                        $clinic = \App\Models\Clinic::find($clinicData['clinic_id']);
                        if (!$clinic) {
                            return response()->json([
                                'message' => 'Clínica con ID ' . $clinicData['clinic_id'] . ' no encontrada.',
                            ], 422);
                        }

                        $syncData[$clinicData['clinic_id']] = [
                            'office_number' => $clinicData['office_number'] ?? null
                        ];
                    }
                }

                if (!empty($syncData)) {
                    $user->doctor->clinics()->sync($syncData);
                }
            }
        }

        return response()->json([
            'message' => 'Perfil de usuario actualizado.',
            'data' => $user->load('patient', 'doctor.specialtys', 'doctor.clinics'),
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
            
            // Agregar clínicas y consultorios del doctor (sin información sensible)
            $relations['clinics'] = $doctor->clinics()->get()->map(function ($clinic) {
                return [
                    'id' => $clinic->id,
                    'name' => $clinic->name,
                    'address' => $clinic->address,
                    'office_number' => $clinic->pivot->office_number,
                ];
            });
        }

        return response()->json([
            'message' => 'User profile retrieved successfully.',
            'data' => array_merge($user->toArray(), $relations),
        ], 200);
    }
}
