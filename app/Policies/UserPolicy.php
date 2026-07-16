<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function updateSettings(User $authenticatedUser, User $targetUser): bool
    {
        return $authenticatedUser->id === $targetUser->id
            || $authenticatedUser->isAdmin();
    }
}