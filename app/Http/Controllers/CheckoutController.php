<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\Payments\RazorpayException;
use App\Services\Payments\RazorpayGateway;
use App\Services\Payments\RazorpayPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function __construct(protected CartService $cart) {}

    protected function paymentMethods(): array
    {
        $methods = [];
        if (setting('cod_enabled', '1') === '1') {
            $methods['cod'] = 'Cash on Delivery';
        }
        if (app(RazorpayGateway::class)->isConfigured()) {
            $methods['online'] = 'Pay online — UPI, cards, net banking (Razorpay)';
        }

        return $methods;
    }

    public function create()
    {
        $items = $this->cart->items();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('info', 'Your cart is empty.');
        }

        return view('shop.checkout', [
            'items' => $items,
            'totals' => $this->cart->totals($items),
            'methods' => $this->paymentMethods(),
            'onlineUnavailable' => app(RazorpayGateway::class)->configurationProblem() !== null,
            'onlineTestMode' => app(RazorpayGateway::class)->isTestMode(),
            'user' => auth()->user(),
            'lastOrder' => auth()->user()?->orders()->latest()->first(),
        ]);
    }

    public function store(Request $request, OrderService $orders)
    {
        if ($request->filled('website')) {
            abort(422);
        }
        $methods = $this->paymentMethods();
        $address = fn (string $p, bool $required) => [
            "{$p}.name" => [$required ? 'required' : 'nullable', 'string', 'max:120'],
            "{$p}.phone" => [$required ? 'required' : 'nullable', 'string', 'regex:/^[0-9+\-\s]{10,15}$/'],
            "{$p}.line1" => [$required ? 'required' : 'nullable', 'string', 'max:200'],
            "{$p}.line2" => ['nullable', 'string', 'max:200'],
            "{$p}.city" => [$required ? 'required' : 'nullable', 'string', 'max:80'],
            "{$p}.state" => [$required ? 'required' : 'nullable', 'string', 'max:80'],
            "{$p}.postcode" => [$required ? 'required' : 'nullable', 'regex:/^[1-9][0-9]{5}$/'],
        ];
        $billingRequired = ! $request->boolean('billing_same');
        $data = $request->validate(array_merge([
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'billing_same' => ['nullable', 'boolean'],
            'payment_method' => ['required', Rule::in(array_keys($methods))],
            'notes' => ['nullable', 'string', 'max:1000'],
            'terms' => ['accepted'],
        ], $address('shipping', true), $address('billing', $billingRequired)), [
            'payment_method.in' => 'Please choose an available payment method.',
            '*.postcode.regex' => 'Please enter a valid 6-digit PIN code.',
            'phone.regex' => 'Please enter a valid phone number.',
            '*.phone.regex' => 'Please enter a valid phone number.',
            'terms.accepted' => 'Please accept the terms to place your order.',
        ]);
        foreach (['shipping', 'billing'] as $p) {
            if (isset($data[$p])) {
                $data[$p]['country'] = 'India';
            }
        }
        $data['billing_same'] = $request->boolean('billing_same');

        if ($data['payment_method'] === 'online') {
            // The order is created as pending (stock reserved) and the cart is kept until Razorpay accepts the order.
            // It is marked paid only after the server verifies the payment — see RazorpayPaymentService.
            $order = $orders->placeOrder($data, clearCart: false);
            try {
                app(RazorpayPaymentService::class)->startPayment($order);
            } catch (RazorpayException $e) {
                Log::warning('Razorpay order creation failed at checkout', ['order' => $order->order_number, 'error' => $e->getMessage()]);
                $order->payments()->update(['failure_reason' => 'Could not start online payment: '.mb_substr($e->getMessage(), 0, 300)]);
                $orders->cancel($order, 'Online payment could not be started');

                return back()->withInput()->with('error', 'We could not start the online payment just now. Nothing has been charged and your cart is unchanged — please try again, or choose Cash on Delivery.');
            }
            $this->cart->clear();
            session()->put('last_order', $order->order_number);

            return redirect()->route('payment.show', ['order' => $order->order_number, 'token' => $order->access_token]);
        }

        $order = $orders->placeOrder($data);
        session()->put('last_order', $order->order_number);

        return redirect()->route('checkout.confirmation', ['order' => $order->order_number, 'token' => $order->access_token]);
    }

    public function confirmation(Request $request, Order $order)
    {
        $allowed = ($request->user() && ($request->user()->id === $order->user_id || $request->user()->isStaff()))
            || hash_equals($order->access_token, (string) $request->query('token'));
        abort_unless($allowed, 404);

        return view('shop.confirmation', ['order' => $order->load('items')]);
    }
}
