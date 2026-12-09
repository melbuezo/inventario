<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\EquipmentUnits\EquipmentUnitResource;
use App\Filament\Resources\Movements\MovementResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\StockMovements\StockMovementResource;
use App\Models\Product;
use Filament\Widgets\Widget;

class WarehouseActions extends Widget
{
    protected string $view = 'filament.widgets.warehouse-actions';

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return auth()->user()?->hasRole('bodeguero') ?? false;
    }

    protected function getViewData(): array
    {
        return [
            'products' => Product::query()->where('active', true)
                ->whereNotNull('photo')->where('photo', '!=', '')
                ->orderBy('name')->limit(8)->get(['id', 'name', 'code', 'photo']),
            'actions' => [
                'Recibir en bodega' => [
                    'Material' => StockMovementResource::getUrl('create', ['movimiento' => 'compra']),
                    'Equipo con serie' => EquipmentUnitResource::getUrl('create'),
                ],
                'Entregar a un técnico' => [
                    'Material' => StockMovementResource::getUrl('create', ['movimiento' => 'entrega_tecnico']),
                    'Equipo con serie' => MovementResource::getUrl('create', ['movimiento' => 'entrega_tecnico']),
                ],
                'Recibir devolución' => [
                    'Material' => StockMovementResource::getUrl('create', ['movimiento' => 'devolucion']),
                    'Equipo con serie' => MovementResource::getUrl('create', ['movimiento' => 'devolucion_bodega']),
                ],
                '¿Cuánto hay en bodega?' => [
                    'Ver productos' => ProductResource::getUrl(),
                ],
            ],
        ];
    }
}
