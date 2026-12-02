<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nombre')->required(),
                TextInput::make('code')->label('Código interno')->required()->unique(ignoreRecord: true),
                TextInput::make('category')->label('Categoría'),
                TextInput::make('brand')->label('Marca'),
                TextInput::make('model')->label('Modelo'),
                Select::make('type')->label('Tipo')->options([
                    'serializado' => 'Equipo con serie y MAC',
                    'consumible' => 'Consumible (por cantidad)',
                ])->required(),
                TextInput::make('unit')->label('Unidad (unidad, metros, bobina)')->required()->default('unidad'),
                TextInput::make('min_stock')->label('Stock mínimo')->numeric()->default(0),
                Toggle::make('active')->label('Activo')->default(true),
            ]);
    }
}
