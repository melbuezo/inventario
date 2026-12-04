<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class StockMovement extends Model
{
    public const TYPES = [
        'compra' => 'Recepción de compra',
        'entrega_tecnico' => 'Entrega a técnico',
        'devolucion' => 'Devolución a bodega',
        'consumo' => 'Consumo en instalación',
        'merma' => 'Merma o pérdida',
    ];

    protected $fillable = [
        'type', 'product_id', 'quantity', 'from_location_id', 'to_location_id',
        'customer_id', 'user_id', 'notes', 'movement_date',
    ];

    protected $casts = ['movement_date' => 'date'];

    public static function stockAt(int $productId, int $locationId): float
    {
        $in = static::where('product_id', $productId)->where('to_location_id', $locationId)->sum('quantity');
        $out = static::where('product_id', $productId)->where('from_location_id', $locationId)->sum('quantity');

        return (float) ($in - $out);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function fromLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'from_location_id');
    }

    public function toLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'to_location_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::creating(function (StockMovement $m) {
            if ($m->from_location_id && static::stockAt($m->product_id, $m->from_location_id) < (float) $m->quantity) {
                throw ValidationException::withMessages([
                    'data.quantity' => 'No hay suficiente material en ese lugar para este movimiento.',
                ]);
            }
        });

        static::updating(fn () => false);
        static::deleting(fn () => false);
    }
}
