<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AppointmentPolicy
{
    public function viewAnyAsDoctor(User $user): bool
    {
        return $user->hasRole('doctor');
    }

}
