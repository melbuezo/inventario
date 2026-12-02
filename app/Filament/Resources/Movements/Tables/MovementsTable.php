<?php

namespace App\Filament\Resources\Movements\Tables;

use App\Models\Movement;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MovementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('type')->label('Movimiento')->badge()
                    ->formatStateUsing(fn (string $state): string => Movement::TYPES[$state] ?? $state),
                TextColumn::make('unit.serial')->label('Serie')->searchable()->copyable(),
                TextColumn::make('unit.product.name')->label('Producto'),
                TextColumn::make('fromLocation.name')->label('Origen'),
                TextColumn::make('toLocation.name')->label('Destino'),
                TextColumn::make('customer.name')->label('Instalación'),
                TextColumn::make('user.name')->label('Registrado por'),
            ])
            ->filters([
                SelectFilter::make('type')->label('Tipo')->options(Movement::TYPES),
            ]);
    }
}
