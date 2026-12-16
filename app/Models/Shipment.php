<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipment extends Model
{
    public const STATUSES = ['pending' => 'Pending', 'shipped' => 'Shipped', 'in_transit' => 'In transit', 'delivered' => 'Delivered', 'returned' => 'Returned'];

    protected $fillable = ['order_id', 'carrier', 'tracking_number', 'tracking_url', 'status', 'shipped_at', 'delivered_at', 'notes'];

    protected function casts(): array
    {
        return ['shipped_at' => 'datetime', 'delivered_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
