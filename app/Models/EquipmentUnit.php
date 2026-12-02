<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipmentUnit extends Model
{
    protected $fillable = [
        'product_id', 'serial', 'mac', 'status',
        'location_id', 'purchase_date', 'warranty_until', 'notes',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'warranty_until' => 'date',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}
