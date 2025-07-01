<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AppointmentPolicy
{
    public function viewAnyAsDoctor(User $user): Response
        {
            if (!$user->hasRole('doctor') || !$user->doctor) {
                return Response::deny('No estás autorizado para ver citas de doctor o no tienes un perfil de doctor asociado.');
            }

            return Response::allow();
        }

}
