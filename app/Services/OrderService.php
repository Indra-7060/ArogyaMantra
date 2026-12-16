<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(protected CartService $cart) {}

    /**
     * Converts the current cart into an order inside a single DB transaction.
     * Stock rows are locked (SELECT ... FOR UPDATE) to prevent overselling.
     *
     * Online (Razorpay) orders reserve stock the same way as COD; if the customer does not pay before
     * payment_expires_at, the order is cancelled and the stock returned (see RazorpayPaymentService::expireUnpaid).
     * Pass $clearCart = false to keep the cart until the payment gateway has accepted the order.
     */
    public function placeOrder(array $data, bool $clearCart = true): Order
    {
        $items = $this->cart->items();
        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
        }

        return DB::transaction(function () use ($items, $data, $clearCart) {
            $lines = [];
            foreach ($items as $item) {
                $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
                $variant = $item->product_variant_id ? ProductVariant::whereKey($item->product_variant_id)->lockForUpdate()->first() : null;
                if (! $product || ! $product->canPurchase($item->quantity, $variant) || $product->availability === 'on_request') {
                    $available = $product?->availableStock($variant);
                    throw ValidationException::withMessages(['cart' => ($product->name ?? 'A product').' is no longer available in the requested quantity'.
                        ($available !== null ? " (available: {$available})" : '').'. Please update your cart.']);
                }
                $unit = $variant ? $variant->effective_price : $product->effective_price;
                $lines[] = compact('product', 'variant', 'unit') + ['qty' => $item->quantity];
            }

            $subtotal = round(collect($lines)->sum(fn ($l) => $l['unit'] * $l['qty']), 2);
            $totals = $this->cart->totals($items);
            $discount = 0.0;
            $couponCode = null;
            if ($totals['coupon_code']) {
                $coupon = Coupon::where('code', $totals['coupon_code'])->lockForUpdate()->first();
                if ($coupon && ! $coupon->invalidReason($subtotal)) {
                    $discount = $coupon->discountFor($subtotal);
                    $couponCode = $coupon->code;
                    $coupon->increment('used_count');
                }
            }
            $shipping = (float) $totals['shipping'];
            $shippingAddress = $data['shipping'];
            $billingAddress = ! empty($data['billing_same']) ? $shippingAddress : $data['billing'];

            $order = Order::create([
                'order_number' => $this->nextOrderNumber(),
                'user_id' => Auth::id(),
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => $data['payment_method'],
                'customer_name' => $data['customer_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'shipping_address' => $shippingAddress,
                'billing_address' => $billingAddress,
                'subtotal' => $subtotal,
                'discount_total' => $discount,
                'shipping_total' => $shipping,
                'grand_total' => round(max(0, $subtotal - $discount) + $shipping, 2),
                'coupon_code' => $couponCode,
                'customer_notes' => $data['notes'] ?? null,
                'access_token' => Str::random(48),
                'payment_expires_at' => $data['payment_method'] === 'online'
                    ? now()->addMinutes(max(5, (int) config('payments.razorpay.pending_minutes', 30))) : null,
            ]);

            foreach ($lines as $l) {
                $order->items()->create([
                    'product_id' => $l['product']->id,
                    'product_variant_id' => $l['variant']?->id,
                    'product_name' => $l['product']->name,
                    'variant_name' => $l['variant']?->name,
                    'sku' => $l['variant']?->sku ?? $l['product']->sku,
                    'unit_price' => $l['unit'],
                    'quantity' => $l['qty'],
                    'line_total' => round($l['unit'] * $l['qty'], 2),
                ]);
                if ($l['product']->manage_stock) {
                    $this->adjustStock($l['product'], $l['variant'], -$l['qty'], 'order', $order->order_number);
                }
            }

            $order->payments()->create([
                'method' => $data['payment_method'],
                'gateway' => $data['payment_method'] === 'cod' ? null : config('payments.gateway'),
                'amount' => $order->grand_total,
                'currency' => 'INR',
                'status' => 'pending', // COD is collected on delivery; online is marked paid only after server-side verification
            ]);

            if ($clearCart) {
                $this->cart->clear();
            }

            return $order;
        });
    }

    public function cancel(Order $order, ?string $reason, ?int $byUserId = null): void
    {
        DB::transaction(function () use ($order, $reason, $byUserId) {
            $order = Order::whereKey($order->id)->lockForUpdate()->first();
            if (! $order->isCancellable()) {
                throw ValidationException::withMessages(['status' => 'This order can no longer be cancelled.']);
            }
            foreach ($order->items as $item) {
                $product = $item->product_id ? Product::withTrashed()->whereKey($item->product_id)->lockForUpdate()->first() : null;
                if ($product && $product->manage_stock) {
                    $variant = $item->product_variant_id ? ProductVariant::whereKey($item->product_variant_id)->lockForUpdate()->first() : null;
                    $this->adjustStock($product, $variant, $item->quantity, 'cancellation', $order->order_number, $byUserId);
                }
            }
            if ($order->coupon_code) {
                // Release the coupon use so a cancelled order does not count against its usage limit.
                Coupon::where('code', $order->coupon_code)->where('used_count', '>', 0)->decrement('used_count');
            }
            $order->update(['status' => 'cancelled', 'cancelled_at' => now(), 'cancellation_reason' => $reason]);
            $order->payments()->where('status', 'pending')->update(['status' => 'failed', 'failed_at' => now(),
                'failure_reason' => DB::raw("COALESCE(failure_reason, 'Order cancelled before payment was received')")]);
        });
    }

    public function adjustStock(Product $product, ?ProductVariant $variant, int $change, string $reason, ?string $reference = null, ?int $userId = null): void
    {
        $target = $variant ?? $product;
        $target->stock_quantity = $target->stock_quantity + $change;
        $target->save();
        InventoryMovement::create([
            'product_id' => $product->id,
            'product_variant_id' => $variant?->id,
            'change' => $change,
            'balance_after' => $target->stock_quantity,
            'reason' => $reason,
            'reference' => $reference,
            'user_id' => $userId ?? Auth::id(),
        ]);
    }

    protected function nextOrderNumber(): string
    {
        do {
            $n = 'AM'.now()->format('ymd').'-'.strtoupper(Str::random(5));
        } while (Order::where('order_number', $n)->exists());

        return $n;
    }
}
