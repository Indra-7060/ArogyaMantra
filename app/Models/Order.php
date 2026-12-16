<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'pending' => 'Pending', 'confirmed' => 'Confirmed', 'processing' => 'Processing', 'shipped' => 'Shipped',
        'delivered' => 'Delivered', 'cancelled' => 'Cancelled', 'refunded' => 'Refunded',
    ];

    public const PAYMENT_STATUSES = [
        'pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed', 'refunded' => 'Refunded', 'partially_refunded' => 'Partially refunded',
    ];

    public const PAYMENT_METHODS = ['cod' => 'Cash on Delivery', 'online' => 'Online Payment'];

    protected $fillable = [
        'order_number', 'user_id', 'status', 'payment_status', 'payment_method', 'customer_name', 'email', 'phone',
        'shipping_address', 'billing_address', 'subtotal', 'discount_total', 'shipping_total', 'grand_total',
        'coupon_code', 'customer_notes', 'admin_notes', 'cancelled_at', 'cancellation_reason', 'payment_expires_at', 'access_token',
    ];

    protected $hidden = ['access_token'];

    protected function casts(): array
    {
        return [
            'shipping_address' => 'array', 'billing_address' => 'array', 'subtotal' => 'decimal:2',
            'discount_total' => 'decimal:2', 'shipping_total' => 'decimal:2', 'grand_total' => 'decimal:2',
            'cancelled_at' => 'datetime', 'payment_expires_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class)->latest();
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class)->latest();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    /** An online order still waiting for the customer to pay (they can open the payment page and retry). */
    public function awaitingOnlinePayment(): bool
    {
        return $this->payment_method === 'online' && $this->status === 'pending'
            && in_array($this->payment_status, ['pending', 'failed'], true);
    }

    /** Appends a timestamped line to the staff-only notes (used for payment events that need attention). */
    public function addAdminNote(string $line): void
    {
        $this->admin_notes = trim(($this->admin_notes ? $this->admin_notes."\n" : '').'['.now()->format('d M Y H:i').'] '.$line);
        $this->save();
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, ['pending', 'confirmed', 'processing'], true);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? $this->payment_status;
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public static function formatAddress(?array $a): string
    {
        if (! $a) {
            return '';
        }

        return collect([$a['name'] ?? null, $a['line1'] ?? null, $a['line2'] ?? null,
            trim(($a['city'] ?? '').', '.($a['state'] ?? '').' '.($a['postcode'] ?? ''), ', '), $a['country'] ?? null, $a['phone'] ?? null])
            ->filter()->implode("\n");
    }
}
