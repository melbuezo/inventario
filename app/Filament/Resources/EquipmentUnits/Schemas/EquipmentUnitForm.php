<?php

namespace App\Filament\Resources\EquipmentUnits\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EquipmentUnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')->label('Producto')
                    ->relationship('product', 'name', fn ($query) => $query->where('type', 'serializado'))
                    ->searchable()->preload()->required(),
                TextInput::make('serial')->label('Número de serie')
                    ->required()->unique(ignoreRecord: true),
                TextInput::make('mac')->label('MAC')
                    ->unique(ignoreRecord: true),
                Select::make('status')->label('Estado')->options([
                    'en_bodega' => 'En bodega',
                    'con_tecnico' => 'Con técnico',
                    'instalado' => 'Instalado en cliente',
                    'en_reparacion' => 'En reparación',
                    'danado' => 'Dañado',
                    'baja' => 'Dado de baja',
                ])->required()->default('en_bodega'),
                Select::make('location_id')->label('Ubicación actual')
                    ->relationship('location', 'name')->searchable()->preload(),
                DatePicker::make('purchase_date')->label('Fecha de compra'),
                DatePicker::make('warranty_until')->label('Garantía hasta'),
                Textarea::make('notes')->label('Notas'),
            ]);
    }
}
