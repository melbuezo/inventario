<x-filament-panels::page>
    <div style="margin-bottom:1rem">
        <label for="mes"><strong>Mes:</strong></label>
        <input id="mes" type="month" wire:model.live="month"
               style="margin-left:.5rem;padding:.4rem;border-radius:.5rem;border:1px solid #666;background:transparent;color:inherit">
    </div>

    @php($rows = $this->getRows())

    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse">
            <thead>
                <tr style="text-align:left;border-bottom:1px solid #666">
                    <th style="padding:.6rem">Producto</th>
                    <th style="padding:.6rem">Cantidad comprada</th>
                    <th style="padding:.6rem">Total gastado</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr style="border-bottom:1px solid #333">
                        <td style="padding:.6rem">{{ $row->product?->name }}</td>
                        <td style="padding:.6rem">{{ number_format($row->qty, 2) }} {{ $row->product?->unit }}</td>
                        <td style="padding:.6rem">Q {{ number_format($row->total, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" style="padding:.6rem">No hay compras en este mes.</td></tr>
                @endforelse
            </tbody>
            @if ($rows->isNotEmpty())
                <tfoot>
                    <tr style="font-weight:bold">
                        <td style="padding:.6rem">Total del mes</td>
                        <td></td>
                        <td style="padding:.6rem">Q {{ number_format($rows->sum('total'), 2) }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</x-filament-panels::page>
