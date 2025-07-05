<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): Response
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:20', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],

        ]);

        Log::info('Validation passed:', $request->all());

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->string('password')),
        ]);

        Log::info('User created:', $user->toArray());

        $user->assignRole('patient');

        Log::info('Request data:', $request->all());
        Log::info('User data:', $user->toArray());

        if(!$user->patient){
            Log::info('Creating patient profile for user:', ['user_id' => $user->id]);
            $patient = $user->patient()->create([
            'user_id' => $user->id,
            'birth' => null,
            'gender' => null,
            'blood_type' => null,
            'emergency_contact_name' => null,
            'emergency_contact_phone' => null,
            'nss_number' => null,
        ]);
        }else 
        {
            Log::info('Patient profile already exists for user:', ['user_id' => $user->id]);
        }
        

        

        Log::info('Patient creation attempted:', $patient ? $patient->toArray() : 'Failed to create patient');

        Log::info('Patient profile created:', $patient->toArray());

        event(new Registered($user));

        Auth::login($user);

        return response()->noContent();
    }
}