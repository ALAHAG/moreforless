<?php

namespace App\Policies;

use App\Models\HeroSlide;
use App\Models\User;

class HeroSlidePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, HeroSlide $record): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->canManageContent();
    }

    public function update(User $user, HeroSlide $record): bool
    {
        return $user->canManageContent();
    }

    public function delete(User $user, HeroSlide $record): bool
    {
        return $user->canManageContent();
    }

    public function deleteAny(User $user): bool
    {
        return $user->canManageContent();
    }

    /** Filament checks this for drag-to-reorder tables. */
    public function reorder(User $user): bool
    {
        return $user->canManageContent();
    }
}
