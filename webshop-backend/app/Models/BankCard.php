<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankCard extends Model
{
    protected $fillable = [
        'customer_id',
        'card_number',
        'card_holder',
        'expiry_month',
        'expiry_year',
        'card_type',
        'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
