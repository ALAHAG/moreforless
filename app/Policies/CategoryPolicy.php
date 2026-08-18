<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Category $record): bool
    {
        return true;
    }

    // The three categories map onto fixed public URLs, so nobody creates or
    // deletes them — not even an administrator.
    public function create(User $user): bool
    {
        return false;
    }

    public function delete(User $user, Category $record): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function update(User $user, Category $record): bool
    {
        return $user->canManageContent();
    }
}
