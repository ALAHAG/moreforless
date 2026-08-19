<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product')
                    ->schema([
                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->required()
                            ->native(false),

                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, $set, $context) {
                                // Only auto-fill the slug for new products, so
                                // editing a name never breaks an existing URL.
                                if ($context === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),

                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Used in the product page URL. Changing it breaks existing links.'),

                        TextInput::make('price')
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0)
                            ->maxValue(99999.99)
                            ->helperText('Leave blank to hide the price.'),

                        TextInput::make('compare_at_price')
                            ->label('Was price')
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0)
                            ->maxValue(99999.99)
                            ->helperText('Set higher than the price to show a discount badge. Leave blank for no discount.')
                            ->gt('price')
                            ->validationMessages(['gt' => 'The "was" price must be higher than the price, otherwise it is not a discount.']),

                        Textarea::make('description')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Image')
                    ->schema([
                        FileUpload::make('image_path')
                            ->label('Photo')
                            ->helperText('Shown at 4:5 — portrait images work best.')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageEditor()
                            ->disk(config('site.media_disk'))
                            ->directory('products')
                            ->visibility('public')
                            ->maxSize(6144),

                        TextInput::make('image_alt')
                            ->label('Image description')
                            ->helperText('Defaults to the product name if left blank.')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Gallery')
                    ->description('Extra photos beyond the cover. Group them by colour so choosing a colour on the product page shows the right pictures.')
                    ->schema([
                        Repeater::make('gallery')
                            ->hiddenLabel()
                            ->addActionLabel('Add a colour group')
                            ->schema([
                                Select::make('colour')
                                    ->label('Applies to')
                                    ->placeholder('All colours')
                                    // Options come from the product's own
                                    // variants, so the colour string always
                                    // matches and cannot be mistyped.
                                    ->options(fn (?Product $record) => $record
                                        ? collect($record->variants()->pluck('colour'))
                                            ->filter()
                                            ->unique()
                                            ->mapWithKeys(fn ($colour) => [$colour => $colour])
                                            ->all()
                                        : [])
                                    ->helperText('Leave blank to show these on every colour.')
                                    ->native(false),

                                FileUpload::make('images')
                                    ->hiddenLabel()
                                    ->multiple()
                                    ->reorderable()
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->disk(config('site.media_disk'))
                                    ->directory('products')
                                    ->visibility('public')
                                    ->maxSize(6144)
                                    ->panelLayout('grid')
                                    ->columnSpanFull(),
                            ])
                            ->columns(1)
                            ->reorderable()
                            ->defaultItems(0)
                            ->itemLabel(fn (array $state): string => $state['colour'] ?? 'All colours'),
                    ]),

                Section::make('Visibility')
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Published')
                            ->default(true),

                        TextInput::make('sort_order')
                            ->label('Order')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),
            ]);
    }
}
