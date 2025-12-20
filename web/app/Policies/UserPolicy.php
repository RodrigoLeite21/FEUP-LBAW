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

    /**
     * Determine whether the user can access functionalities not available to admins.
     */
    public function nonAdminAccess(User $user): bool
    {
        return !$user->is_admin;
    }
}
