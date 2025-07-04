<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $user->update($request->only(['name', 'phone']));

        if ($user->patient) {
            $user->patient->update($request->input('patient', []));
        }

        if ($user->doctor) {
            $user->doctor->update($request->input('doctor', []));
        }

        return response()->json([
            'message' => 'User profile updated successfully.',
            'data' => $user->load('patient', 'doctor'),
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
