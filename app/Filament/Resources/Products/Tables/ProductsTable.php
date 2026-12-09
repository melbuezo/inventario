<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withSum([
                    'stockMovements as warehouse_in' => fn (Builder $movements) => $movements
                        ->whereHas('toLocation', fn (Builder $locations) => $locations->where('type', 'bodega')),
                    'stockMovements as warehouse_out' => fn (Builder $movements) => $movements
                        ->whereHas('fromLocation', fn (Builder $locations) => $locations->where('type', 'bodega')),
                ], 'quantity')
                ->withCount([
                    'equipmentUnits as warehouse_units' => fn (Builder $units) => $units
                        ->where('status', 'en_bodega')
                        ->whereHas('location', fn (Builder $locations) => $locations->where('type', 'bodega')),
                ]))
            ->columns([
                ImageColumn::make('photo')->label('Foto')->disk('public')->visibility('public')->height(48),
                TextColumn::make('code')->label('Código')->searchable()->sortable(),
                TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('category')->label('Categoría')->searchable()->sortable(),
                TextColumn::make('brand')->label('Marca')->searchable(),
                TextColumn::make('model')->label('Modelo')->searchable(),
                TextColumn::make('type')->label('Tipo')->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'serializado' ? 'Con serie y MAC' : 'Consumible'),
                TextColumn::make('unit')->label('Unidad'),
                TextColumn::make('warehouse_stock')->label('Existencias en bodega')
                    ->state(fn (Product $record): float => $record->type === 'serializado'
                        ? (float) $record->warehouse_units
                        : round($record->warehouse_in - $record->warehouse_out, 2))
                    ->numeric(decimalPlaces: fn (Product $record): int => $record->type === 'serializado' ? 0 : 2),
                TextColumn::make('min_stock')->label('Stock mínimo')->numeric(),
                IconColumn::make('active')->label('Activo')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->authorize(fn (): bool => auth()->user()?->hasRole('administrador') && ! auth()->user()->hasRole('bodeguero')),
                ]),
            ]);
    }
}
