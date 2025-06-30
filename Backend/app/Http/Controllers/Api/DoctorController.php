<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Doctor;
use Illuminate\Routing\Controller;

class DoctorController extends Controller
{

    public function index(Request $request)
    {
         $query = Doctor::with(['user', 'specialties', 'clinics']);

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('specialties', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->has('specialty_id')) {
            $query->whereHas('specialties', function ($q) use ($request) {
                $q->where('id', $request->input('specialty_id'));
            });
        }

        $perPage = $request->input('per_page', 10);
        $doctors = $query->paginate($perPage);

        return response()->json($doctors);
    }

}
