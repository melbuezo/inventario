<?php

namespace App\Filament\Resources\Movements\Schemas;

use App\Models\Customer;
use App\Models\EquipmentUnit;
use App\Models\Location;
use App\Models\Movement;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class MovementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')->label('Tipo de movimiento')
                    ->options(fn () => auth()->user()?->hasRole('administrador') ? Movement::TYPES : collect(Movement::TYPES)->except(['instalacion', 'retiro_cliente', 'baja'])->all())
                    ->default(fn () => in_array(request('movimiento'), ['entrega_tecnico', 'devolucion_bodega'], true) ? request('movimiento') : null)
                    ->required()->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('equipment_unit_id', null);
                        $set('to_location_id', null);
                        $set('customer_id', null);
                    }),

                Select::make('equipment_unit_id')->label('Equipo (por serie)')
                    ->options(fn (Get $get) => EquipmentUnit::query()->with('product')
                        ->whereIn('status', Movement::ALLOWED_FROM[$get('type')] ?? [])
                        ->get()
                        ->mapWithKeys(fn (EquipmentUnit $unit) => [
                            $unit->id => view('filament.forms.product-option', [
                                'product' => $unit->product,
                                'serial' => $unit->serial,
                            ])->render(),
                        ]))
                    ->allowHtml()
                    ->searchable()->required()
                    ->visible(fn (Get $get) => filled($get('type'))),

                Select::make('to_location_id')
                    ->label(fn (Get $get) => $get('type') === 'devolucion_bodega' ? 'Bodega de destino' : 'Técnico que recibe')
                    ->options(fn (Get $get) => Location::query()->where('active', true)
                        ->whereIn('type', $get('type') === 'devolucion_bodega' ? ['bodega'] : ['tecnico', 'vehiculo'])
                        ->pluck('name', 'id'))
                    ->searchable()->required()
                    ->visible(fn (Get $get) => in_array($get('type'), ['entrega_tecnico', 'devolucion_bodega', 'retiro_cliente'], true)),

                Select::make('customer_id')->label('Instalación')
                    ->options(fn () => Customer::query()->where('active', true)->pluck('name', 'id'))
                    ->searchable()->required()
                    ->visible(fn (Get $get) => $get('type') === 'instalacion'),

                Textarea::make('notes')->label('Notas'),
            ]);
    }
}
