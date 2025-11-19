<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProfilePhotoPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can update their profile photo.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function update(User $user)
    {
        if (!$user->isActive()) {
            return $this->deny('Your account is not active. Please contact support.');
        }

        if (!$user->hasVerifiedEmail()) {
            return $this->deny('Please verify your email address before updating your profile photo.');
        }

        return true;
    }
}
