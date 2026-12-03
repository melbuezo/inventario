<?php

namespace App\Livewire;

use App\Reports\ConsumoMensual;
use Carbon\CarbonImmutable;
use Filament\Widgets\Widget;

class ConsumoEnCompras extends Widget
{
    protected string $view = 'livewire.consumo-en-compras';

    protected int|string|array $columnSpan = 'full';

    public string $mes = '';

    public bool $soloSinMovimiento = false;

    public function mount(): void
    {
        $this->mes = now()->format('Y-m');
    }

    protected function getViewData(): array
    {
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $this->mes)) {
            return ['grupos' => collect()];
        }

        $fecha = CarbonImmutable::createFromFormat('!Y-m', $this->mes);

        $productos = ConsumoMensual::porProducto($fecha)
            ->orderBy('name')
            ->get();

        foreach ($productos as $producto) {
            $producto->salida = $producto->type === 'serializado'
                ? (float) $producto->instalaciones_del_mes
                : (float) $producto->cantidad_consumida;
        }

        if ($this->soloSinMovimiento) {
            $productos = $productos->where('salida', 0);
        }

        return [
            'grupos' => $productos->sortByDesc('salida')->groupBy('unit'),
        ];
    }
}
