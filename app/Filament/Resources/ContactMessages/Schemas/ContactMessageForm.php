<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        // Read-only: submissions come from the public form and are never edited.
        return $schema
            ->components([
                TextInput::make('name')->disabled(),
                TextInput::make('email')->disabled(),
                Textarea::make('message')->rows(8)->disabled()->columnSpanFull(),
                TextInput::make('ip_address')->label('IP address')->disabled(),
                TextInput::make('created_at')->label('Received')->disabled(),
            ])
            ->columns(2);
    }
}
