<?php

namespace App\Filament\Resources\StockMovements\Tables;

use App\Models\StockMovement;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StockMovementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('movement_date', 'desc')
            ->columns([
                TextColumn::make('movement_date')->label('Fecha')->date('d/m/Y')->sortable(),
                TextColumn::make('type')->label('Movimiento')->badge()
                    ->formatStateUsing(fn (string $state): string => StockMovement::TYPES[$state] ?? $state),
                TextColumn::make('product.name')->label('Material')->searchable(),
                TextColumn::make('quantity')->label('Cantidad')->numeric(2),
                TextColumn::make('fromLocation.name')->label('Sale de'),
                TextColumn::make('toLocation.name')->label('Entra a'),
                TextColumn::make('customer.name')->label('Instalación'),
                TextColumn::make('user.name')->label('Registró'),
            ])
            ->filters([
                SelectFilter::make('type')->label('Tipo')->options(StockMovement::TYPES),
            ]);
    }
}
