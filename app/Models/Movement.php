<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class Movement extends Model
{
    public const TYPES = [
        'entrega_tecnico' => 'Entrega a técnico',
        'instalacion' => 'Instalación en cliente',
        'devolucion_bodega' => 'Devolución a bodega',
        'retiro_cliente' => 'Retiro de cliente',
        'reparacion' => 'Envío a reparación',
        'baja' => 'Baja',
    ];

    public const ALLOWED_FROM = [
        'entrega_tecnico' => ['en_bodega'],
        'instalacion' => ['con_tecnico'],
        'devolucion_bodega' => ['con_tecnico'],
        'retiro_cliente' => ['instalado'],
        'reparacion' => ['en_bodega', 'danado'],
        'baja' => ['en_bodega', 'con_tecnico', 'instalado', 'en_reparacion', 'danado'],
    ];

    protected $fillable = [
        'type', 'equipment_unit_id', 'from_location_id', 'to_location_id',
        'customer_id', 'user_id', 'notes',
    ];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(EquipmentUnit::class, 'equipment_unit_id');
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
        static::creating(function (Movement $m) {
            $unit = EquipmentUnit::lockForUpdate()->find($m->equipment_unit_id);

            if (! $unit || ! in_array($unit->status, self::ALLOWED_FROM[$m->type] ?? [], true)) {
                throw ValidationException::withMessages([
                    'data.equipment_unit_id' => 'El equipo no está en un estado válido para este movimiento.',
                ]);
            }

            $m->from_location_id = $unit->location_id;
        });

        static::created(function (Movement $m) {
            $m->unit->update(match ($m->type) {
                'entrega_tecnico' => ['status' => 'con_tecnico', 'location_id' => $m->to_location_id, 'customer_id' => null],
                'instalacion' => ['status' => 'instalado', 'location_id' => null, 'customer_id' => $m->customer_id],
                'devolucion_bodega' => ['status' => 'en_bodega', 'location_id' => $m->to_location_id, 'customer_id' => null],
                'retiro_cliente' => ['status' => 'con_tecnico', 'location_id' => $m->to_location_id, 'customer_id' => null],
                'reparacion' => ['status' => 'en_reparacion', 'location_id' => null],
                'baja' => ['status' => 'baja', 'location_id' => null],
            });
        });

        static::updating(fn () => false);
        static::deleting(fn () => false);
    }
}
