<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipping extends Model
{
    protected $fillable = [
        'order_id',
        'address',
        'city',
        'postal_code',
        'status',
        'shipped_date',
    ];

    protected $casts = [
        'shipped_date' => 'datetime',
    ];

    /**
     * Szállítás rendelése
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
