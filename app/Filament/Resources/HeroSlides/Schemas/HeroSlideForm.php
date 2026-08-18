<?php

namespace App\Filament\Resources\HeroSlides\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroSlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Images')
                    ->description('The wide image shows on tablet and desktop. The mobile image is optional — if no slide has one, phones fall back to the logo and headline block instead.')
                    ->schema([
                        FileUpload::make('image_path')
                            ->label('Desktop image')
                            ->helperText('Wide artwork, around 1920 × 730px.')
                            ->image()
                            // SVG excluded deliberately: it can carry script and
                            // is served same-origin from /storage.
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageEditor()
                            ->disk(config('site.media_disk'))
                            ->directory('slides')
                            ->visibility('public')
                            ->maxSize(6144)
                            ->required(),

                        FileUpload::make('image_mobile_path')
                            ->label('Mobile image (optional)')
                            ->helperText('Portrait crop, around 1080 × 1350px (4:5).')
                            ->image()
                            // SVG excluded deliberately: it can carry script and
                            // is served same-origin from /storage.
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageEditor()
                            ->disk(config('site.media_disk'))
                            ->directory('slides')
                            ->visibility('public')
                            ->maxSize(6144),

                        TextInput::make('alt')
                            ->label('Image description')
                            ->helperText('Describes the image for screen readers and search engines.')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Text overlay')
                    ->description('Leave blank for an image-only slide.')
                    ->schema([
                        TextInput::make('headline')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('subheadline')
                            ->rows(2)
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('cta_label')
                            ->label('Button text'),

                        TextInput::make('cta_url')
                            ->label('Button link')
                            ->helperText('A path like /women, or an anchor like #categories.')
                            ->maxLength(255),

                        TextInput::make('cta2_label')
                            ->label('Second button text (optional)'),

                        TextInput::make('cta2_url')
                            ->label('Second button link')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Visibility')
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Published')
                            ->default(true),

                        TextInput::make('sort_order')
                            ->label('Order')
                            ->helperText('Lower numbers show first. You can also drag rows on the list screen.')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),
            ]);
    }
}
