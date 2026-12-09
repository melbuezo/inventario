<?php

namespace App\Filament\Resources\EquipmentUnits\Schemas;

use App\Models\Product;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EquipmentUnitForm
{
    public static function configure(Schema $schema): Schema
    {
        // Al editar, solo el administrador puede cambiar estado y ubicación a mano
        $bloqueado = fn (string $operation): bool => $operation === 'edit'
            && ! (auth()->user()?->hasRole('administrador') ?? false);

        return $schema
            ->components([
                Select::make('product_id')->label('Producto')
                    ->relationship('product', 'name', fn ($query) => $query->where('type', 'serializado'))
                    ->getOptionLabelFromRecordUsing(fn (Product $record) => view('filament.forms.product-option', ['product' => $record])->render())
                    ->searchable(['name', 'code'])->preload()->allowHtml()->required(),
                TextInput::make('serial')->label('Número de serie')
                    ->required()->unique(ignoreRecord: true),
                TextInput::make('mac')->label('MAC')
                    ->unique(ignoreRecord: true),
                Select::make('status')->label('Estado')->options([
                    'en_bodega' => 'En bodega',
                    'con_tecnico' => 'Con técnico',
                    'instalado' => 'Instalado',
                    'en_reparacion' => 'En reparación',
                    'danado' => 'Dañado',
                    'baja' => 'Dado de baja',
                ])->required()->default('en_bodega')
                    ->disabled($bloqueado)
                    ->helperText(fn (string $operation) => $operation === 'edit'
                        ? 'Para cambiarlo, registra un movimiento.' : null),
                Select::make('location_id')->label('Ubicación actual')
                    ->relationship('location', 'name')->searchable()->preload()
                    ->disabled($bloqueado),
                DatePicker::make('purchase_date')->label('Fecha de compra'),
                DatePicker::make('warranty_until')->label('Garantía hasta'),
                Textarea::make('notes')->label('Notas'),
            ]);
    }
}
