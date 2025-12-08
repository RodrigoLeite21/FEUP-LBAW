<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can access admin functionalities.
     */
    public function adminAccess(User $user): bool
    {
        return $user->is_admin;
    }
}
