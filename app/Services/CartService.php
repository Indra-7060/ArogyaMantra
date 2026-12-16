<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

/**
 * Database-backed cart. Guests are tracked by a long-lived cart token kept in the session;
 * logged-in customers keep their cart across devices and guest carts are merged on login.
 */
class CartService
{
    protected ?Cart $cart = null;

    public function current(bool $create = false): ?Cart
    {
        if ($this->cart) {
            return $this->cart;
        }
        $user = Auth::user();
        if ($user) {
            $this->cart = Cart::firstWhere('user_id', $user->id);
        } elseif ($token = Session::get('cart_token')) {
            $this->cart = Cart::whereNull('user_id')->firstWhere('session_id', $token);
        }
        if (! $this->cart && $create) {
            $token = Session::get('cart_token') ?: bin2hex(random_bytes(20));
            Session::put('cart_token', $token);
            $this->cart = Cart::create(['user_id' => $user?->id, 'session_id' => $user ? null : $token]);
        }

        return $this->cart;
    }

    public function items()
    {
        $cart = $this->current();
        if (! $cart) {
            return collect();
        }

        return $cart->items()->with(['product.images', 'product.category', 'variant.product'])->get()
            ->filter(fn ($i) => $i->product && ! $i->product->trashed())->values();
    }

    public function count(): int
    {
        $cart = $this->current();

        return $cart ? (int) $cart->items()->sum('quantity') : 0;
    }

    public function add(Product $product, int $qty = 1, ?int $variantId = null): CartItem
    {
        $variant = $this->resolveVariant($product, $variantId);
        $cart = $this->current(true);
        $item = $cart->items()->where('product_id', $product->id)->where('product_variant_id', $variant?->id)->first();
        $newQty = ($item?->quantity ?? 0) + $qty;
        $this->assertPurchasable($product, $newQty, $variant);

        if ($item) {
            $item->update(['quantity' => $newQty]);
        } else {
            $item = $cart->items()->create(['product_id' => $product->id, 'product_variant_id' => $variant?->id, 'quantity' => $qty]);
        }
        $cart->touch();

        return $item;
    }

    public function update(int $itemId, int $qty): void
    {
        $item = $this->findItem($itemId);
        if ($qty <= 0) {
            $item->delete();

            return;
        }
        $this->assertPurchasable($item->product, $qty, $item->variant);
        $item->update(['quantity' => $qty]);
    }

    public function remove(int $itemId): void
    {
        $this->findItem($itemId)->delete();
    }

    public function clear(): void
    {
        if ($cart = $this->current()) {
            $cart->items()->delete();
            $cart->update(['coupon_code' => null]);
        }
    }

    public function applyCoupon(string $code): Coupon
    {
        $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper(trim($code))])->first();
        if (! $coupon) {
            throw ValidationException::withMessages(['coupon' => 'This coupon code is not valid.']);
        }
        if ($reason = $coupon->invalidReason($this->subtotal())) {
            throw ValidationException::withMessages(['coupon' => $reason]);
        }
        $this->current(true)->update(['coupon_code' => $coupon->code]);

        return $coupon;
    }

    public function removeCoupon(): void
    {
        $this->current()?->update(['coupon_code' => null]);
    }

    public function subtotal($items = null): float
    {
        return round(($items ?? $this->items())->sum(fn ($i) => $i->line_total), 2);
    }

    /** Full totals summary used by cart, drawer and checkout. */
    public function totals($items = null): array
    {
        $items ??= $this->items();
        $subtotal = $this->subtotal($items);
        $discount = 0.0;
        $couponCode = null;
        $couponError = null;
        $cart = $this->current();
        if ($cart?->coupon_code) {
            $coupon = Coupon::where('code', $cart->coupon_code)->first();
            if ($coupon && ! ($couponError = $coupon->invalidReason($subtotal))) {
                $discount = $coupon->discountFor($subtotal);
                $couponCode = $coupon->code;
            }
        }
        $afterDiscount = max(0, $subtotal - $discount);
        $fee = (float) setting('shipping_flat_fee', 0);
        $threshold = (float) setting('free_shipping_threshold', 0);
        $shipping = ($items->isEmpty() || ($threshold > 0 && $afterDiscount >= $threshold)) ? 0.0 : $fee;

        return [
            'count' => (int) $items->sum('quantity'),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'coupon_code' => $couponCode,
            'coupon_error' => $couponError,
            'shipping' => $shipping,
            'free_shipping_threshold' => $threshold,
            'total' => round($afterDiscount + $shipping, 2),
        ];
    }

    /** Merge a guest cart into the customer's cart after login/registration. */
    public function mergeGuestCart(?string $guestToken, int $userId): void
    {
        if (! $guestToken) {
            return;
        }
        $guest = Cart::whereNull('user_id')->where('session_id', $guestToken)->with('items')->first();
        if (! $guest) {
            return;
        }
        $userCart = Cart::firstOrCreate(['user_id' => $userId]);
        foreach ($guest->items as $gi) {
            $existing = $userCart->items()->where('product_id', $gi->product_id)->where('product_variant_id', $gi->product_variant_id)->first();
            if ($existing) {
                $existing->update(['quantity' => $existing->quantity + $gi->quantity]);
            } else {
                $userCart->items()->create($gi->only('product_id', 'product_variant_id', 'quantity'));
            }
        }
        if ($guest->coupon_code && ! $userCart->coupon_code) {
            $userCart->update(['coupon_code' => $guest->coupon_code]);
        }
        $guest->delete();
        $this->cart = null;
    }

    /** Payload for the Alpine cart drawer. */
    public function toArray(): array
    {
        $items = $this->items();

        return [
            'items' => $items->map(fn (CartItem $i) => [
                'id' => $i->id,
                'name' => $i->product->name,
                'variant' => $i->variant?->name,
                'url' => route('shop.product', $i->product),
                'image' => $i->product->primary_image_url,
                'quantity' => $i->quantity,
                'unit_price' => money($i->unit_price),
                'line_total' => money($i->line_total),
                'max' => $i->product->manage_stock ? $i->product->availableStock($i->variant) : 99,
            ])->values(),
            'totals' => collect($this->totals($items))->map(fn ($v, $k) => in_array($k, ['subtotal', 'discount', 'shipping', 'total', 'free_shipping_threshold']) ? money($v) : $v),
        ];
    }

    protected function resolveVariant(Product $product, ?int $variantId): ?ProductVariant
    {
        $hasVariants = $product->activeVariants()->exists();
        if (! $hasVariants) {
            return null;
        }
        $variant = $variantId ? $product->activeVariants()->whereKey($variantId)->first() : null;
        if (! $variant) {
            throw ValidationException::withMessages(['variant' => 'Please choose an option for '.$product->name.'.']);
        }

        return $variant;
    }

    protected function assertPurchasable(Product $product, int $qty, ?ProductVariant $variant): void
    {
        if ($product->status !== 'published') {
            throw ValidationException::withMessages(['product' => 'This product is not available.']);
        }
        if ($product->availability === 'on_request') {
            throw ValidationException::withMessages(['product' => $product->name.' is available on request only. Please send an enquiry.']);
        }
        if (! $product->canPurchase($qty, $variant)) {
            $stock = $product->availableStock($variant);
            throw ValidationException::withMessages(['quantity' => $stock > 0
                ? "Only {$stock} unit(s) of {$product->name} are available."
                : "{$product->name} is currently out of stock."]);
        }
        if ($qty > 99) {
            throw ValidationException::withMessages(['quantity' => 'Maximum quantity per product is 99.']);
        }
    }

    protected function findItem(int $itemId): CartItem
    {
        $cart = $this->current();
        abort_unless($cart, 404);

        return $cart->items()->with(['product', 'variant'])->findOrFail($itemId);
    }
}
