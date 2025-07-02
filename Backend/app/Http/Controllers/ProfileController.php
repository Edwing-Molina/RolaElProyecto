<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
    public function show(Request $request)
    {
        $user = $request->user();

        $relations = [];
        if ($user->patient) {
            $relations['patient'] = $user->patient;
        }

        if ($user->doctor) {
            $relations['doctor'] = $user->doctor;
        }

        return response()->json([
            'message' => 'User profile retrieved successfully.',
            'data' => array_merge($user->toArray(), $relations)
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'patient.description' => 'nullable|string',
            'doctor.description' => 'nullable|string',
        ]);

        if (isset($validatedData['password'])) {
            $validatedData['password'] = bcrypt($validatedData['password']);
        }

        $user->update($validatedData);

        if ($user->patient && isset($validatedData['patient']['description'])) {
            $user->patient->update(['description' => $validatedData['patient']['description']]);
        }

        if ($user->doctor && isset($validatedData['doctor']['description'])) {
            $user->doctor->update(['description' => $validatedData['doctor']['description']]);
        }

        return response()->json([
            'message' => 'User profile updated successfully.',
            'data' => $user->load('patient', 'doctor')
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
