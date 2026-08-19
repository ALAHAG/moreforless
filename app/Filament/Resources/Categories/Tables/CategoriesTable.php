<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('image_path')
                    ->label('')
                    ->disk(config('site.media_disk'))
                    ->height(48),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Category $record) => '/'.$record->slug),

                TextColumn::make('products_count')
                    ->label('Products')
                    ->counts('products')
                    ->badge(),

                IconColumn::make('show_in_menu')
                    ->label('Menu')
                    ->boolean(),

                IconColumn::make('show_on_home')
                    ->label('Home card')
                    ->boolean(),

                IconColumn::make('show_as_feature')
                    ->label('Home block')
                    ->boolean(),
            ])
            ->recordActions([
                EditAction::make(),

                DeleteAction::make()
                    // Products cascade with the category, so deletion is only
                    // offered once it is empty. The policy enforces the same
                    // rule; this just avoids showing an action that would fail.
                    ->visible(fn (Category $record) => $record->isDeletable())
                    ->modalHeading('Delete category')
                    ->modalDescription(fn (Category $record) => "This removes the page at /{$record->slug}. Any existing links to it will stop working."),
            ])
            // No bulk delete: it cannot check each record for products.
            ->toolbarActions([])
            ->emptyStateHeading('No categories yet')
            ->emptyStateDescription('Add one to create a page and, optionally, a menu link.');
    }
}
