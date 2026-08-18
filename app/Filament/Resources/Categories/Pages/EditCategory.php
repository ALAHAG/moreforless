<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Resources\Pages\EditRecord;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    // No delete action: removing a category would break its public URL.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
