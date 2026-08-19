<?php

namespace App\Filament\Resources\Products\RelationManagers;

use App\Models\ProductVariant;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VariantsRelationManager extends RelationManager
{
    protected static string $relationship = 'variants';

    protected static ?string $title = 'Sizes & colours';

    protected static ?string $modelLabel = 'variant';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('size')
                    ->placeholder('S, M, L, 10, 12…')
                    ->maxLength(50),

                TextInput::make('colour')
                    ->placeholder('Navy, Black…')
                    ->maxLength(50),

                TextInput::make('sku')
                    ->label('SKU')
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Toggle::make('is_available')
                    ->label('Available')
                    ->default(true)
                    ->helperText('A switch rather than a stock count: with no ordering system nothing would decrement a number, so it would drift.'),

                TextInput::make('retail_price')
                    ->label('Retail price')
                    ->numeric()
                    ->prefix('$')
                    ->minValue(0)
                    ->placeholder('Uses the product price')
                    ->helperText('Only set this when the variant costs a different amount.'),

                TextInput::make('compare_at_price')
                    ->label('Was price')
                    ->numeric()
                    ->prefix('$')
                    ->minValue(0)
                    ->placeholder('Uses the product "was" price')
                    ->helperText('Higher than the price shows a discount badge.'),

                TextInput::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->default(0),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('sku')
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('size')->placeholder('—'),
                TextColumn::make('colour')->placeholder('—'),

                TextColumn::make('sku')->label('SKU')->searchable()->placeholder('—'),

                TextColumn::make('retail_price')
                    ->label('Price')
                    // Falls back to the product's price, so the table shows what
                    // a customer would actually be charged.
                    ->state(fn (ProductVariant $record) => $record->retailPrice())
                    ->money('AUD')
                    ->placeholder('No price'),

                IconColumn::make('is_available')
                    ->label('Available')
                    ->boolean(),
            ])
            ->headerActions([
                CreateAction::make()->label('Add variant'),
            ])
            // No Associate/Dissociate: a variant belongs to exactly one product
            // and is meaningless detached from it.
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No sizes or colours yet')
            ->emptyStateDescription('Without variants the product is sold as a single item at its own price.');
    }
}
