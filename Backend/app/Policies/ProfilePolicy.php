<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProfilePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view their profile.
     */
    public function view(User $user): bool
    {
        return true; 
    }

    /**
     * Determine whether the user can update their profile.
     */
    public function update(User $user): bool
    {
        return true; 
    }
}
