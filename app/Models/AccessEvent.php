<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessEvent extends Model
{
    public $timestamps = false;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(?int $userId, ?string $key = null, ?int $attempts = null): void
    {
        try {
            static::query()->insert([
                'successful' => $key === null,
                'user_id' => $userId,
                'ip' => request()->ip(),
                'reference' => $key === null ? null : substr($key, -16),
                'attempts' => $attempts,
                'occurred_at' => now('UTC')->toDateTimeString(),
            ]);
        } catch (\Throwable $exception) {
            // El registro de Laravel permanece disponible si falla la tabla.
            report($exception);
        }
    }
}
