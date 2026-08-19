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

    public function create(User $user): bool
    {
        return $user->canManageContent();
    }

    public function update(User $user, Category $record): bool
    {
        return $user->canManageContent();
    }

    /**
     * Deleting a category takes its products with it — the foreign key
     * cascades — and 404s a URL that may already be linked or indexed. So a
     * category is only deletable once it is empty, and the confirmation spells
     * out the URL consequence.
     */
    public function delete(User $user, Category $record): bool
    {
        return $user->canManageContent() && $record->isDeletable();
    }

    public function deleteAny(User $user): bool
    {
        // Bulk delete cannot check each record's products, so it stays off.
        return false;
    }
}
