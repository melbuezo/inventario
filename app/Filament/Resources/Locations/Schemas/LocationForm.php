<?php

namespace App\Filament\Resources\Locations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class LocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nombre')->required(),
                Select::make('type')->label('Tipo')->options([
                    'bodega' => 'Bodega',
                    'tecnico' => 'Técnico',
                    'vehiculo' => 'Vehículo',
                ])->required()->default('bodega'),
                Select::make('user_id')->label('Usuario responsable')
                    ->relationship('user', 'name')->searchable()->preload(),
                Toggle::make('active')->label('Activa')->default(true),
            ]);
    }
}
