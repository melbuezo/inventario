<?php

namespace App\Filament\Resources\Purchases\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PurchasesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('purchase_date', 'desc')
            ->columns([
                TextColumn::make('purchase_date')->label('Fecha')->date()->sortable(),
                TextColumn::make('product.name')->label('Producto')->searchable(),
                TextColumn::make('quantity')->label('Cantidad')->numeric(),
                TextColumn::make('unit_cost')->label('Costo unitario')->prefix('Q ')->numeric(2),
                TextColumn::make('total')->label('Total')->state(fn ($record) => $record->quantity * $record->unit_cost)->prefix('Q ')->numeric(2),
                TextColumn::make('supplier')->label('Proveedor')->searchable(),
            ])
            ->recordActions([EditAction::make()]);
    }
}
