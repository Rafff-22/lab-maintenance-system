<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class UserPolicy
{
    /**
     * Hanya Super Admin yang boleh mengelola user dan role.
     */
    public function manage(User $user): bool
    {
        return $user->hasRole(Role::SUPER_ADMIN);
    }
}
