<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasColor, HasLabel
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Viewer = 'viewer';

    public function getLabel(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Editor => 'Editor',
            self::Viewer => 'Viewer',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Admin => 'danger',
            self::Editor => 'warning',
            self::Viewer => 'gray',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Admin => 'Full access, including managing users.',
            self::Editor => 'Can add and edit all site content, but not manage users.',
            self::Viewer => 'Read-only access to everything.',
        };
    }

    /** Slides, products, categories, site content and message deletion. */
    public function canManageContent(): bool
    {
        return $this !== self::Viewer;
    }

    public function canManageUsers(): bool
    {
        return $this === self::Admin;
    }
}
