<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'method', 'gateway', 'gateway_order_id', 'gateway_mode', 'transaction_id', 'amount', 'currency', 'status',
        'gateway_status', 'failure_code', 'failure_reason', 'payload', 'paid_at', 'failed_at', 'recorded_by',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'payload' => 'array', 'paid_at' => 'datetime', 'failed_at' => 'datetime'];
    }

    public function isRazorpay(): bool
    {
        return $this->gateway === 'razorpay';
    }

    /** Amount in the smallest currency unit (paise), as Razorpay expects. */
    public function amountInPaise(): int
    {
        return (int) round((float) $this->amount * 100);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
