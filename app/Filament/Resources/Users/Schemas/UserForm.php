<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('username')
                    ->required()
                    ->unique()
                    ->maxLength(40)
                    ->trim()->autofocus(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->unique()
                    ->trim(),
                TextInput::make('password')
                    ->password()
                    ->required(fn(string $operation): bool => $operation === 'create')
                    ->saved(fn(?string $state): bool => filled($state))
                    ->minLength(8)
                    ->revealable(),
                Select::make('role_id')
                    ->relationship('role', 'role_name')
                    ->required(),
                FileUpload::make('avatar_path')
                    ->label('Profile Photo')
                    ->disk('public')
                    ->directory('avatars')
                    ->visibility('public')
                    ->image()
                    ->avatar()
                    ->disabled(fn(string $operation): bool => $operation === 'edit')
                    ->imageEditor()
                    ->circleCropper()
                    ->maxSize(3072),
            ]);
    }
}
