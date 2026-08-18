<?php

namespace App\Filament\Resources\HeroSlides\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HeroSlidesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Desktop')
                    ->disk(config('site.media_disk'))
                    ->height(48),

                ImageColumn::make('image_mobile_path')
                    ->label('Mobile')
                    ->disk(config('site.media_disk'))
                    ->height(48)
                    ->placeholder('—'),

                TextColumn::make('headline')
                    ->searchable()
                    ->placeholder('Image only')
                    ->wrap(),

                TextColumn::make('cta_label')
                    ->label('Button')
                    ->placeholder('—'),

                IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No slides yet')
            ->emptyStateDescription('With no published slides the hero shows the logo and headline block instead.');
    }
}
