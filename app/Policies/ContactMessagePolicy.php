<?php

namespace App\Policies;

use App\Models\ContactMessage;
use App\Models\User;

class ContactMessagePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ContactMessage $record): bool
    {
        return true;
    }

    // Submissions only ever arrive from the public contact form.
    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, ContactMessage $record): bool
    {
        return false;
    }

    public function delete(User $user, ContactMessage $record): bool
    {
        return $user->canManageContent();
    }

    public function deleteAny(User $user): bool
    {
        return $user->canManageContent();
    }
}
