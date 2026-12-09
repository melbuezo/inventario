<?php

namespace App\Filament\Resources\EquipmentUnits\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EquipmentUnitsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product.name')->label('Producto')->searchable()->sortable(),
                TextColumn::make('serial')->label('Serie')->searchable()->copyable(),
                TextColumn::make('mac')->label('MAC')->searchable()->copyable(),
                TextColumn::make('status')->label('Estado')->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'en_bodega' => 'En bodega',
                        'con_tecnico' => 'Con técnico',
                        'instalado' => 'Instalado',
                        'en_reparacion' => 'En reparación',
                        'danado' => 'Dañado',
                        'baja' => 'Baja',
                        default => $state,
                    }),
                TextColumn::make('location.name')->label('Ubicación')->sortable(),
                TextColumn::make('warranty_until')->label('Garantía hasta')->date()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Estado')->options([
                    'en_bodega' => 'En bodega',
                    'con_tecnico' => 'Con técnico',
                    'instalado' => 'Instalado',
                    'en_reparacion' => 'En reparación',
                    'danado' => 'Dañado',
                    'baja' => 'Baja',
                ]),
                SelectFilter::make('location_id')->label('Ubicación')
                    ->relationship('location', 'name'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()->authorize(fn (): bool => auth()->user()?->hasRole('administrador') && ! auth()->user()->hasRole('bodeguero'))]),
            ]);
    }
}
