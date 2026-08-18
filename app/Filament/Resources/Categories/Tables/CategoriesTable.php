<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('image_path')
                    ->label('')
                    ->disk(config('site.media_disk'))
                    ->height(48),

                TextColumn::make('name')
                    ->sortable(),

                TextColumn::make('heading'),

                TextColumn::make('products_count')
                    ->label('Products')
                    ->counts('products')
                    ->badge(),
            ])
            // Categories map onto fixed URLs, so they are edit-only:
            // no create, no delete, no bulk actions.
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }
}
