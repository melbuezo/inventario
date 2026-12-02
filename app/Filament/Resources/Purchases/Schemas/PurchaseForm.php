<?php

namespace App\Filament\Resources\Purchases\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PurchaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')->label('Producto')
                    ->relationship('product', 'name')->searchable()->preload()->required(),
                TextInput::make('quantity')->label('Cantidad')->numeric()->required(),
                TextInput::make('unit_cost')->label('Costo unitario')->numeric()->prefix('Q')->required(),
                TextInput::make('supplier')->label('Proveedor'),
                DatePicker::make('purchase_date')->label('Fecha de compra')->default(now())->required(),
                Hidden::make('user_id')->default(fn () => auth()->id()),
            ]);
    }
}
