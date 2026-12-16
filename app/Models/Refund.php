<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    public const STATUSES = [
        'requested' => 'Requested', 'pending' => 'Pending at Razorpay', 'processed' => 'Processed', 'failed' => 'Failed', 'rejected' => 'Rejected',
    ];

    /** Statuses staff can choose when recording a refund made outside Razorpay (COD, bank transfer…). */
    public const MANUAL_STATUSES = ['requested' => 'Requested', 'processed' => 'Processed', 'rejected' => 'Rejected'];

    protected $fillable = ['order_id', 'payment_id', 'amount', 'reason', 'status', 'gateway', 'gateway_refund_id', 'reference', 'failure_reason', 'processed_at', 'recorded_by'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'processed_at' => 'datetime'];
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
