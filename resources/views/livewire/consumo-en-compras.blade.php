<x-filament-widgets::widget>
    <x-filament::section heading="Instalaciones y consumo por mes">
        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:1rem;">
            <label>
                Mes
                <input type="month" wire:model.live="mes"
                       style="padding:.35rem; border:1px solid #888; border-radius:.4rem;">
            </label>

            <label>
                <input type="checkbox" wire:model.live="soloSinMovimiento">
                Solo productos sin movimiento
            </label>
        </div>

        @forelse ($grupos as $unidad => $productos)
            <div style="margin-top:1.25rem; overflow-x:auto;">
                <table style="width:100%; text-align:left;">
                    <caption style="text-align:left; font-weight:600; padding-bottom:.4rem;">
                        Unidad de medida: {{ $unidad }}
                    </caption>
                    <thead>
                        <tr>
                            <th scope="col">Producto</th>
                            <th scope="col">Movimiento</th>
                            <th scope="col" style="text-align:right;">Cantidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($productos as $producto)
                            <tr wire:key="consumo-producto-{{ $producto->id }}">
                                <td style="padding:.4rem 0;">{{ $producto->name }}</td>
                                <td>
                                    {{ $producto->type === 'serializado' ? 'Instalaciones' : 'Consumo' }}
                                </td>
                                <td style="text-align:right;">
                                    {{ number_format($producto->salida, $producto->type === 'serializado' ? 0 : 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @empty
            <p style="margin-top:1rem;">Sin productos para la selección actual.</p>
        @endforelse
    </x-filament::section>
</x-filament-widgets::widget>
