<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\Payments\PaymentVerificationException;
use App\Services\Payments\RazorpayException;
use App\Services\Payments\RazorpayPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Customer payment page for online orders, the Razorpay Checkout callbacks and the Razorpay webhook.
 * The browser's success callback only *starts* verification; the order is marked paid by the server.
 */
class RazorpayPaymentController extends Controller
{
    public function __construct(protected RazorpayPaymentService $razorpay) {}

    /** Owner, staff, or anyone holding the order's private access token (guest checkout). */
    protected function authorizeOrder(Request $request, Order $order): void
    {
        $allowed = ($request->user() && ($request->user()->id === $order->user_id || $request->user()->isStaff()))
            || hash_equals($order->access_token, (string) ($request->input('token') ?? $request->query('token')));
        abort_unless($allowed, 404);
    }

    protected function confirmationUrl(Order $order): string
    {
        return route('checkout.confirmation', ['order' => $order->order_number, 'token' => $order->access_token]);
    }

    public function show(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);
        if ($order->payment_method !== 'online') {
            return redirect($this->confirmationUrl($order));
        }

        // Payment window passed: check with Razorpay, then cancel and return the stock if nothing was paid.
        if ($order->awaitingOnlinePayment() && $order->payment_expires_at?->isPast()) {
            $this->razorpay->expireUnpaid($order);
            $order->refresh();
        }
        if (! $order->awaitingOnlinePayment()) {
            return redirect($this->confirmationUrl($order));
        }

        $gateway = $this->razorpay->gateway();
        $payment = $this->razorpay->paymentFor($order);
        $problem = $gateway->configurationProblem();
        $startError = null;

        if (! $problem && $payment && ! $payment->gateway_order_id) {
            try {
                $payment = $this->razorpay->startPayment($order);
            } catch (RazorpayException $e) {
                Log::warning('Razorpay order creation failed on payment page', ['order' => $order->order_number, 'error' => $e->getMessage()]);
                $startError = 'We could not reach the payment provider just now. Please try again in a moment.';
            }
        }

        return view('shop.payment', [
            'order' => $order->load('items'),
            'payment' => $payment,
            'unavailable' => $problem !== null,
            'startError' => $startError,
            'testMode' => $gateway->isTestMode(),
            'checkout' => ! $problem && ! $startError && $payment?->gateway_order_id ? [
                // Public values only. The key secret and webhook secret never reach the browser.
                'key' => $gateway->publicKey(),
                'amount' => $payment->amountInPaise(),
                'currency' => $payment->currency ?: $gateway->currency(),
                'order_id' => $payment->gateway_order_id,
                'name' => config('app.name', 'Arogya Mantra'),
                'description' => 'Order '.$order->order_number,
                'prefill' => ['name' => $order->customer_name, 'email' => $order->email, 'contact' => preg_replace('/[^0-9+]/', '', $order->phone)],
                'notes' => ['order_number' => $order->order_number],
            ] : null,
        ]);
    }

    public function verify(Request $request, Order $order): JsonResponse
    {
        $this->authorizeOrder($request, $order);
        $data = $request->validate([
            'razorpay_payment_id' => ['required', 'string', 'max:64', 'regex:/^pay_[A-Za-z0-9]+$/'],
            'razorpay_order_id' => ['required', 'string', 'max:64', 'regex:/^order_[A-Za-z0-9]+$/'],
            'razorpay_signature' => ['required', 'string', 'max:128', 'regex:/^[a-f0-9]+$/'],
        ]);

        if (! $this->razorpay->gateway()->isConfigured()) {
            return response()->json(['status' => 'error', 'message' => 'Online payment is not available right now.'], 503);
        }

        try {
            $outcome = $this->razorpay->confirmCheckout($order, $data['razorpay_order_id'], $data['razorpay_payment_id'], $data['razorpay_signature']);
        } catch (PaymentVerificationException $e) {
            return response()->json(['status' => 'error', 'message' => 'We could not verify this payment. If money was deducted, please contact the clinic with order '.$order->order_number.'.'], 422);
        } catch (RazorpayException $e) {
            Log::warning('Razorpay verification could not reach the API', ['order' => $order->order_number, 'error' => $e->getMessage()]);

            return response()->json([
                'status' => 'processing',
                'message' => 'Your payment was received by Razorpay and is being confirmed. This page will show it once confirmed — please do not pay again.',
                'redirect' => $this->confirmationUrl($order),
            ], 202);
        }

        return match ($outcome) {
            'paid' => response()->json(['status' => 'paid', 'redirect' => $this->confirmationUrl($order)]),
            'failed' => response()->json(['status' => 'failed', 'message' => 'The payment was not successful. You have not been charged — please try again.'], 422),
            default => response()->json([
                'status' => 'processing',
                'message' => 'Your payment is being confirmed by Razorpay. Please do not pay again — your order page will update shortly.',
                'redirect' => $this->confirmationUrl($order),
            ], 202),
        };
    }

    /** Razorpay Checkout's "payment.failed" event, as reported by the browser. Recorded as information only. */
    public function failed(Request $request, Order $order): JsonResponse
    {
        $this->authorizeOrder($request, $order);
        $data = $request->validate([
            'code' => ['nullable', 'string', 'max:64'],
            'description' => ['nullable', 'string', 'max:300'],
            'payment_id' => ['nullable', 'string', 'max:64'],
        ]);
        if ($payment = $this->razorpay->paymentFor($order)) {
            $this->razorpay->recordFailure($payment, $data['code'] ?? null, $data['description'] ?? null, $data['payment_id'] ?? null, false, 'checkout');
        }

        return response()->json(['status' => 'recorded']);
    }

    /** Customer gives up on paying online: cancel the order, return the stock, and put the items back in the cart. */
    public function cancel(Request $request, Order $order, OrderService $orders, CartService $cart)
    {
        $this->authorizeOrder($request, $order);
        if (! $order->awaitingOnlinePayment()) {
            return redirect($this->confirmationUrl($order));
        }

        try {
            if ($this->razorpay->gateway()->isConfigured() && $this->razorpay->sync($order) === 'paid') {
                return redirect($this->confirmationUrl($order))->with('success', 'Your payment had already gone through, so the order was not cancelled.');
            }
        } catch (Throwable $e) {
            return back()->with('error', 'We could not confirm the payment status with Razorpay just now, so the order was not cancelled. Please try again in a minute.');
        }

        try {
            $orders->cancel($order, 'Cancelled by the customer before paying online');
        } catch (ValidationException) {
            return redirect($this->confirmationUrl($order));
        }

        foreach ($order->items as $item) {
            if ($item->product && $item->product->status === 'published') {
                try {
                    $cart->add($item->product, $item->quantity, $item->product_variant_id);
                } catch (Throwable) {
                    // Item no longer purchasable — leave it out of the cart.
                }
            }
        }

        return redirect()->route('cart.index')->with('info', 'Order '.$order->order_number.' was cancelled and nothing was charged. Your items are back in your cart.');
    }

    /** POST /webhooks/razorpay — called by Razorpay's servers (no session, no CSRF token). */
    public function webhook(Request $request): JsonResponse
    {
        $gateway = $this->razorpay->gateway();
        if (! $gateway->webhookConfigured()) {
            return response()->json(['status' => 'unavailable'], 503);
        }

        $raw = $request->getContent();
        if (! $gateway->verifyWebhookSignature($raw, (string) $request->header('X-Razorpay-Signature'))) {
            Log::warning('Razorpay webhook rejected: invalid signature', ['ip' => $request->ip()]);

            return response()->json(['status' => 'invalid signature'], 400);
        }

        $body = json_decode($raw, true);
        if (! is_array($body) || ! is_string($body['event'] ?? null) || ! is_array($body['payload'] ?? null)) {
            return response()->json(['status' => 'malformed'], 400);
        }

        $eventId = (string) ($request->header('X-Razorpay-Event-Id') ?: 'sha256:'.hash('sha256', $raw));

        try {
            [$status, $message] = $this->razorpay->handleWebhook($body, $eventId);
        } catch (Throwable $e) {
            Log::error('Razorpay webhook processing failed', ['event' => $body['event'], 'event_id' => $eventId, 'error' => $e->getMessage()]);

            return response()->json(['status' => 'error'], 500); // Razorpay will retry
        }

        return response()->json(['status' => $status]);
    }
}
