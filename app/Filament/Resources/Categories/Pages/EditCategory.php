<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use App\Models\Category;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Only once the category is empty — deleting it would otherwise
            // cascade and take every product with it.
            DeleteAction::make()
                ->visible(fn (Category $record) => $record->isDeletable())
                ->modalHeading('Delete category')
                ->modalDescription(fn (Category $record) => "This removes the page at /{$record->slug}. Any existing links to it will stop working."),
        ];
    }
}
