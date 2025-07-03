<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Doctor;
use Illuminate\Routing\Controller;

class DoctorController extends Controller
{

    public function index(Request $request)
    {
         $query = Doctor::with(['user', 'specialtys', 'clinics']);

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('specialtys', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->has('specialty_id')) {
            $query->whereHas('specialtys', function ($q) use ($request) {
                $q->where('id', $request->input('specialty_id'));
            });
        }

        $perPage = $request->input('per_page', 10);
        $doctors = $query->paginate($perPage);

        return response()->json($doctors);
    }

    public function filterBySpecialty($specialty_id)
    {
        $doctors = Doctor::filterBySpecialty($specialty_id);
        return response()->json($doctors);
    }

}
