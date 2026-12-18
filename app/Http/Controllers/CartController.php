<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cart) {}

    public function index()
    {
        $items = $this->cart->items();

        return view('shop.cart', ['items' => $items, 'totals' => $this->cart->totals($items)]);
    }

    public function data()
    {
        return response()->json($this->cart->toArray());
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);
        $product = Product::findOrFail($data['product_id']);
        $this->cart->add($product, (int) ($data['quantity'] ?? 1), $data['variant_id'] ?? null);
        $message = $product->name.' added to your cart.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'cart' => $this->cart->toArray()]);
        }

        return back()->with('success', $message);
    }

    /** "Buy Now": add the item and go straight to checkout. */
    public function buyNow(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);
        $this->cart->add(Product::findOrFail($data['product_id']), (int) ($data['quantity'] ?? 1), $data['variant_id'] ?? null);

        return redirect()->to(route('checkout.create').'#checkout-form');
    }

    public function update(Request $request, int $item)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:99']]);
        $this->cart->update($item, $data['quantity']);

        return $request->expectsJson()
            ? response()->json(['message' => 'Cart updated.', 'cart' => $this->cart->toArray()])
            : back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, int $item)
    {
        $this->cart->remove($item);

        return $request->expectsJson()
            ? response()->json(['message' => 'Item removed.', 'cart' => $this->cart->toArray()])
            : back()->with('success', 'Item removed from your cart.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon' => ['required', 'string', 'max:40']]);
        $coupon = $this->cart->applyCoupon($request->coupon);
        $message = "Coupon {$coupon->code} applied.";

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'cart' => $this->cart->toArray()]);
        }

        return back()->with('success', $message);
    }

    public function removeCoupon()
    {
        $this->cart->removeCoupon();

        return back()->with('success', 'Coupon removed.');
    }
}
