<?php

namespace App\Filament\Resources\StockMovements\Schemas;

use App\Models\Customer;
use App\Models\Location;
use App\Models\Product;
use App\Models\StockMovement;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class StockMovementForm
{
    public static function configure(Schema $schema): Schema
    {
        $esAdmin = fn (): bool => auth()->user()?->hasRole('administrador') ?? false;

        return $schema
            ->components([
                Select::make('type')->label('Tipo de movimiento')
                    ->options(fn () => $esAdmin()
                        ? StockMovement::TYPES
                        : collect(StockMovement::TYPES)->except(['consumo'])->all())
                    ->default(fn () => in_array(request('movimiento'), ['compra', 'entrega_tecnico', 'devolucion'], true) ? request('movimiento') : null)
                    ->required()->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('from_location_id', null);
                        $set('to_location_id', null);
                        $set('customer_id', null);
                    }),

                Select::make('product_id')->label('Material')
                    ->options(fn () => Product::query()->where('type', 'consumible')->where('active', true)
                        ->orderBy('name')->get()->mapWithKeys(fn (Product $product) => [
                            $product->id => view('filament.forms.product-option', ['product' => $product])->render(),
                        ]))
                    ->allowHtml()
                    ->searchable()->required()->live(),

                Select::make('from_location_id')->label('Sale de')
                    ->options(fn (Get $get) => Location::where('active', true)
                        ->when($get('type') === 'entrega_tecnico', fn ($q) => $q->where('type', 'bodega'))
                        ->when(in_array($get('type'), ['devolucion', 'consumo']), fn ($q) => $q->whereIn('type', ['tecnico', 'vehiculo']))
                        ->pluck('name', 'id'))
                    ->searchable()->live()
                    ->required(fn (Get $get) => $get('type') !== 'compra')
                    ->visible(fn (Get $get) => filled($get('type')) && $get('type') !== 'compra'),

                Select::make('to_location_id')
                    ->label(fn (Get $get) => in_array($get('type'), ['devolucion', 'compra'], true) ? 'Bodega que recibe' : 'Técnico que recibe')
                    ->options(fn (Get $get) => Location::where('active', true)
                        ->whereIn('type', in_array($get('type'), ['devolucion', 'compra'], true) ? ['bodega'] : ['tecnico', 'vehiculo'])
                        ->pluck('name', 'id'))
                    ->searchable()->required()
                    ->visible(fn (Get $get) => in_array($get('type'), ['entrega_tecnico', 'devolucion', 'compra'], true)),

                Select::make('customer_id')->label('Instalación')
                    ->options(fn () => Customer::where('active', true)->pluck('name', 'id'))
                    ->searchable()->required()
                    ->visible(fn (Get $get) => $get('type') === 'consumo'),

                TextInput::make('quantity')->label('Cantidad')->numeric()->minValue(0.01)->required()
                    ->helperText(function (Get $get) {
                        if (! $get('product_id') || ! $get('from_location_id')) {
                            return null;
                        }
                        $unidad = Product::find($get('product_id'))?->unit;

                        return 'Disponible ahí: '.number_format(StockMovement::stockAt($get('product_id'), $get('from_location_id')), 2).' '.$unidad;
                    }),

                DatePicker::make('movement_date')->label('Fecha')->default(now())->required(),
                Textarea::make('notes')->label('Notas'),
            ]);
    }
}
