<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nombre')->required(),
                TextInput::make('email')->label('Correo electrónico')
                    ->email()->required()->unique(ignoreRecord: true),
                TextInput::make('password')->label('Contraseña')
                    ->password()->revealable()->minLength(8)
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn ($state): bool => filled($state))
                    ->helperText(fn (string $operation): ?string => $operation === 'edit'
                        ? 'Déjala vacía para no cambiarla.' : 'Mínimo 8 caracteres.'),
                Select::make('roles')->label('Roles')
                    ->relationship('roles', 'name')
                    ->multiple()->preload()->required()
                    ->helperText('Puedes agregar o quitar roles. Sin rol, el usuario no puede entrar.'),
            ]);
    }
}
