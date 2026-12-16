<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use App\Services\Payments\RazorpayGateway;
use App\Services\Payments\RazorpayPaymentService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('account.index', [
            'user' => $user,
            'recentOrders' => $user->orders()->latest()->take(3)->get(),
            'wishlistCount' => $user->wishlistItems()->count(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:150', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s]{10,15}$/'],
        ]);
        $user->update($data);

        return back()->with('success', 'Your profile has been updated.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ]);
        $request->user()->update(['password' => $request->password]);

        return back()->with('success', 'Your password has been changed.');
    }

    public function orders(Request $request)
    {
        return view('account.orders', ['orders' => $request->user()->orders()->withCount('items')->latest()->paginate(10)]);
    }

    public function order(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('account.order', ['order' => $order->load(['items', 'shipments'])]);
    }

    public function cancelOrder(Request $request, Order $order, OrderService $orders)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        if (! in_array($order->status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'This order can no longer be cancelled online. Please contact the clinic.');
        }
        if ($order->payment_method === 'online') {
            // Never cancel an order the customer has paid for without a refund — the clinic handles those.
            try {
                if ($order->awaitingOnlinePayment() && app(RazorpayGateway::class)->isConfigured()) {
                    app(RazorpayPaymentService::class)->sync($order);
                    $order->refresh();
                }
            } catch (\Throwable) {
                return back()->with('error', 'We could not confirm the payment status just now, so the order was not cancelled. Please try again shortly.');
            }
            if (in_array($order->payment_status, ['paid', 'partially_refunded'], true)) {
                return back()->with('error', 'This order has been paid online. Please contact the clinic to cancel it and arrange a refund.');
            }
        }
        $orders->cancel($order, 'Cancelled by customer');

        return back()->with('success', 'Your order has been cancelled.');
    }

    public function wishlist(Request $request)
    {
        $items = $request->user()->wishlistItems()->with(['product' => fn ($q) => $q->with(['images', 'category', 'activeVariants'])])->latest()->get()
            ->pluck('product')->filter(fn ($p) => $p && $p->status === 'published');

        return view('account.wishlist', ['products' => $items]);
    }

    public function toggleWishlist(Request $request, Product $product)
    {
        $user = $request->user();
        $existing = $user->wishlistItems()->where('product_id', $product->id)->first();
        if ($existing) {
            $existing->delete();
            $in = false;
        } else {
            abort_unless($product->status === 'published', 404);
            $user->wishlistItems()->create(['product_id' => $product->id]);
            $in = true;
        }
        $message = $in ? 'Saved to your wishlist.' : 'Removed from your wishlist.';

        return $request->expectsJson() ? response()->json(['in_wishlist' => $in, 'message' => $message]) : back()->with('success', $message);
    }
}
