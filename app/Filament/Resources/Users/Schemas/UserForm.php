<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\UserRole;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Account')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Email address')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->minLength(12)
                            ->helperText('At least 12 characters. Leave blank when editing to keep the current password.')
                            ->dehydrateStateUsing(fn (?string $state) => filled($state) ? Hash::make($state) : null)
                            // Never overwrite a stored hash with an empty value.
                            ->dehydrated(fn (?string $state) => filled($state))
                            ->required(fn (string $operation) => $operation === 'create')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Role')
                    ->schema([
                        Radio::make('role')
                            ->hiddenLabel()
                            ->options(UserRole::class)
                            ->descriptions(collect(UserRole::cases())
                                ->mapWithKeys(fn (UserRole $role) => [$role->value => $role->description()])
                                ->all())
                            ->default(UserRole::Viewer)
                            ->required(),
                    ]),
            ]);
    }
}
