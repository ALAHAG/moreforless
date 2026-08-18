<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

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
                            ->maxLength(255),

                        TextInput::make('slug')
                            ->required()
                            ->disabled()
                            ->dehydrated(false)
                            ->helperText('Fixed — this is the page URL.'),

                        TextInput::make('eyebrow')
                            ->label('Small label above the heading')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('heading')
                            ->label('Heading')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('intro')
                            ->rows(3)
                            ->required()
                            ->columnSpanFull(),

                        Textarea::make('card_description')
                            ->label('Home page card text')
                            ->rows(2)
                            ->required()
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
