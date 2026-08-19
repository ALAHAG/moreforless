<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Category')
                    ->description('This copy appears both in the home page section and at the top of the category page.')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, $set, string $operation) {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),

                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->alphaDash()
                            // Editable while creating, fixed afterwards: it is
                            // the public URL, and changing it 404s every link.
                            ->disabled(fn (string $operation) => $operation !== 'create')
                            ->dehydrated(fn (string $operation) => $operation === 'create')
                            ->helperText(fn (string $operation) => $operation === 'create'
                                ? 'The page address, e.g. "sale" becomes /sale.'
                                : 'Fixed — this is the page URL.'),

                        TextInput::make('eyebrow')
                            ->label('Small label above the heading')
                            ->maxLength(255),

                        TextInput::make('heading')
                            ->label('Heading')
                            ->maxLength(255),

                        Textarea::make('intro')
                            ->rows(3)
                            ->columnSpanFull(),

                        Textarea::make('card_description')
                            ->label('Home page card text')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Image')
                    ->schema([
                        FileUpload::make('image_path')
                            ->label('Section photo')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageEditor()
                            ->disk(config('site.media_disk'))
                            ->directory('categories')
                            ->visibility('public')
                            ->maxSize(6144),

                        TextInput::make('image_alt')
                            ->label('Image description')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Highlight cards')
                    ->description('The three small tiles beside the section image.')
                    ->schema([
                        Repeater::make('highlight_cards')
                            ->hiddenLabel()
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('description')
                                    ->rows(2)
                                    ->required()
                                    ->maxLength(500),
                            ])
                            ->columns(2)
                            ->maxItems(3)
                            ->reorderable()
                            ->defaultItems(0),
                    ]),

                Section::make('Where it appears')
                    ->description('A category always has its own page. These control where it is linked from.')
                    ->schema([
                        Toggle::make('show_in_menu')
                            ->label('In the navigation menu')
                            ->default(true),

                        Toggle::make('show_on_home')
                            ->label('As a card on the home page')
                            ->helperText('The compact "Something for Everyone" grid.')
                            ->default(true),

                        Toggle::make('show_as_feature')
                            ->label('As a full-width block on the home page')
                            ->helperText('The large alternating sections. Best kept to a few — every one makes the home page longer.')
                            ->default(false),

                        ColorPicker::make('menu_colour')
                            ->label('Menu accent colour')
                            ->helperText('Leave blank for the normal menu styling. Useful for a campaign like "Sale".')
                            ->rgba(false),

                        Toggle::make('menu_highlight')
                            ->label('Show it as a filled pill')
                            ->helperText('Uses the accent as a background instead of text colour. The label switches to black or white automatically for readability.')
                            ->default(false),
                    ])
                    ->columns(3),

                Section::make('Layout')
                    ->schema([
                        Toggle::make('reverse')
                            ->label('Image on the right')
                            ->helperText('Alternates the layout down the home page.'),

                        Toggle::make('muted')
                            ->label('Cream background'),

                        TextInput::make('sort_order')
                            ->label('Order')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(3),
            ]);
    }
}
