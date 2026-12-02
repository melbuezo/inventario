<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nombre')->required(),
                TextInput::make('contract')->label('N.º de contrato')->unique(ignoreRecord: true),
                TextInput::make('phone')->label('Teléfono')->tel(),
                TextInput::make('address')->label('Dirección'),
                TextInput::make('zone')->label('Zona'),
                Toggle::make('active')->label('Activo')->default(true),
            ]);
    }
}
