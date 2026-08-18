<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canManageUsers();
    }

    public function view(User $user, User $record): bool
    {
        return $user->canManageUsers();
    }

    public function create(User $user): bool
    {
        return $user->canManageUsers();
    }

    public function update(User $user, User $record): bool
    {
        return $user->canManageUsers();
    }

    public function delete(User $user, User $record): bool
    {
        // Never let an administrator delete their own account and lock
        // themselves — or everyone — out of the panel.
        return $user->canManageUsers() && $user->isNot($record);
    }

    public function deleteAny(User $user): bool
    {
        return $user->canManageUsers();
    }
}
