<?php

namespace App\Reports;

use App\Models\Movement;
use App\Models\Product;
use App\Models\StockMovement;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

class ConsumoMensual
{
    public static function porProducto(CarbonImmutable $mes): Builder
    {
        $inicio = $mes->startOfMonth();
        $fin = $inicio->addMonth();

        $instalaciones = Movement::query()
            ->selectRaw('COUNT(*)')
            ->join('equipment_units', 'equipment_units.id', '=', 'movements.equipment_unit_id')
            ->whereColumn('equipment_units.product_id', 'products.id')
            ->where('movements.type', 'instalacion')
            ->where('movements.created_at', '>=', $inicio)
            ->where('movements.created_at', '<', $fin);

        $consumo = StockMovement::query()
            ->selectRaw('COALESCE(SUM(quantity), 0)')
            ->whereColumn('stock_movements.product_id', 'products.id')
            ->where('type', 'consumo')
            ->where('movement_date', '>=', $inicio->toDateString())
            ->where('movement_date', '<', $fin->toDateString());

        return Product::query()
            ->select('products.*')
            ->addSelect([
                'instalaciones_del_mes' => $instalaciones,
                'cantidad_consumida' => $consumo,
            ]);
    }
}
