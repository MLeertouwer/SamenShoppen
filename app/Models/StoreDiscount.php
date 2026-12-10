<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class StoreDiscount extends Model
{
    protected $fillable = [
        'user_id',
        'store_name',
        'code',
        'promo_text',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public static function cleanupExpired(): int
    {
        $now = Carbon::now('Europe/Amsterdam');

        return static::whereNotNull('ends_at')
            ->where('ends_at', '<=', $now)
            ->delete();
    }
}
