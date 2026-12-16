<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'min_subtotal', 'max_uses', 'used_count', 'starts_at', 'ends_at', 'is_active', 'is_sample'];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2', 'min_subtotal' => 'decimal:2', 'starts_at' => 'datetime', 'ends_at' => 'datetime',
            'is_active' => 'boolean', 'is_sample' => 'boolean',
        ];
    }

    /** Returns null when valid, otherwise a human readable reason. */
    public function invalidReason(float $subtotal): ?string
    {
        if (! $this->is_active) {
            return 'This coupon is not active.';
        }
        if ($this->starts_at && $this->starts_at->isFuture()) {
            return 'This coupon is not active yet.';
        }
        if ($this->ends_at && $this->ends_at->isPast()) {
            return 'This coupon has expired.';
        }
        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return 'This coupon has reached its usage limit.';
        }
        if ($subtotal < (float) $this->min_subtotal) {
            return 'A minimum order of '.money($this->min_subtotal).' is required for this coupon.';
        }

        return null;
    }

    public function discountFor(float $subtotal): float
    {
        $d = $this->type === 'percent' ? $subtotal * ((float) $this->value / 100) : (float) $this->value;

        return round(min($d, $subtotal), 2);
    }
}
