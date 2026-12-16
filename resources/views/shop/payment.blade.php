@extends('layouts.app')
@section('title', 'Pay for order '.$order->order_number)
@section('noindex', true)
@section('content')
<section class="bg-texture py-10 lg:py-14">
    <div class="container-site max-w-2xl">
        <div class="text-center">
            <h1 class="heading-lg">Complete your payment</h1>
            <p class="mt-3 text-ink-soft">Order <strong class="text-burgundy-700">{{ $order->order_number }}</strong> · {{ money($order->grand_total) }}</p>
            @if ($order->payment_expires_at)
                <p class="mt-1 text-sm text-ink-muted">Your items are reserved until {{ $order->payment_expires_at->format('h:i a') }}. Unpaid orders are then cancelled automatically.</p>
            @endif
        </div>

        <div class="card mt-8 p-6 sm:p-8"
             @if ($checkout)
                 x-data="razorpayPayment(@js($checkout), @js([
                     'verify' => route('payment.verify', $order),
                     'failed' => route('payment.failed', $order),
                     'token' => $order->access_token,
                 ]))"
                 x-init="open()"
             @endif>
            @if ($testMode && ! $unavailable)
                <p class="mb-5 rounded-xl bg-gold-300/30 px-4 py-3 text-sm text-gold-600"><i data-lucide="flask-conical" class="mr-1 inline h-4 w-4"></i> <strong>Razorpay test mode.</strong> No real money is charged. Use Razorpay’s test cards or UPI IDs.</p>
            @endif

            @if ($unavailable)
                <div class="rounded-xl bg-burgundy-50 px-4 py-4 text-burgundy-800" role="alert">
                    <p class="font-medium">Online payment is not available right now.</p>
                    <p class="mt-1 text-sm">Nothing has been charged. You can cancel this order below and place it again with Cash on Delivery, or contact the clinic.</p>
                </div>
            @elseif ($startError)
                <div class="rounded-xl bg-burgundy-50 px-4 py-4 text-burgundy-800" role="alert">
                    <p class="font-medium">{{ $startError }}</p>
                    <p class="mt-1 text-sm">Nothing has been charged.</p>
                </div>
                <a href="{{ request()->fullUrl() }}" class="btn-primary mt-5 w-full"><i data-lucide="refresh-cw" class="h-4 w-4"></i> Try again</a>
            @else
                {{-- Messages from the Razorpay window --}}
                <div x-show="message" x-cloak class="mb-5 rounded-xl px-4 py-3 text-sm" :class="tone === 'error' ? 'bg-burgundy-50 text-burgundy-800' : 'bg-cream text-ink'" role="status" aria-live="polite">
                    <p x-text="message"></p>
                </div>

                @if ($payment?->failure_reason)
                    <p x-show="! message" class="mb-5 rounded-xl bg-cream px-4 py-3 text-sm text-ink-soft">Your previous payment attempt did not go through. You have not been charged for it — you can try again.</p>
                @endif

                <button type="button" class="btn-primary w-full" @click="open()" :disabled="busy || done">
                    <i data-lucide="lock" class="h-4 w-4"></i>
                    <span x-text="done ? 'Payment received' : (busy ? 'Please wait…' : 'Pay {{ money($order->grand_total) }} securely')">Pay {{ money($order->grand_total) }} securely</span>
                </button>
                <p class="mt-3 text-center text-xs text-ink-muted">Payments are processed by Razorpay. UPI, cards, net banking and wallets accepted. We never see your card details.</p>
                <noscript><p class="mt-3 text-center text-sm text-burgundy-700">Please enable JavaScript to pay online.</p></noscript>
            @endif

            <div class="mt-6 border-t border-beige pt-5">
                <h2 class="font-serif text-xl">Order summary</h2>
                <ul class="mt-3 divide-y divide-beige text-sm">
                    @foreach ($order->items as $item)
                        <li class="flex justify-between gap-4 py-2"><span>{{ $item->product_name }}@if ($item->variant_name)<span class="text-ink-muted"> — {{ $item->variant_name }}</span>@endif <span class="text-ink-muted">× {{ $item->quantity }}</span></span><span class="whitespace-nowrap">{{ money($item->line_total) }}</span></li>
                    @endforeach
                </ul>
                <dl class="mt-3 space-y-1 border-t border-beige pt-3 text-sm">
                    <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ money($order->subtotal) }}</dd></div>
                    @if ((float) $order->discount_total > 0)<div class="flex justify-between text-leaf-700"><dt>Discount @if ($order->coupon_code)({{ $order->coupon_code }})@endif</dt><dd>− {{ money($order->discount_total) }}</dd></div>@endif
                    <div class="flex justify-between"><dt>Shipping</dt><dd>{{ (float) $order->shipping_total > 0 ? money($order->shipping_total) : 'Free' }}</dd></div>
                    <div class="flex justify-between pt-1 text-base font-semibold"><dt>Total</dt><dd>{{ money($order->grand_total) }}</dd></div>
                </dl>
            </div>
        </div>

        <form method="POST" action="{{ route('payment.cancel', $order) }}" class="mt-6 text-center" onsubmit="return confirm('Cancel this order? Your items go back to your cart and nothing is charged.')">
            @csrf
            <input type="hidden" name="token" value="{{ $order->access_token }}">
            <button type="submit" class="text-sm text-ink-muted underline hover:text-burgundy-700">Cancel this order and return to the cart</button>
        </form>
    </div>
</section>
@endsection

@if ($checkout)
    @push('scripts')
        <script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
        <script>
            // Razorpay Checkout. Only public values reach this page; the server verifies every payment before the order is marked paid.
            window.razorpayPayment = (options, urls) => ({
                busy: false, done: false, message: '', tone: 'info', instance: null,
                csrf: document.querySelector('meta[name="csrf-token"]').content,

                post(url, body) {
                    return fetch(url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf },
                        body: JSON.stringify({ ...body, token: urls.token }),
                    });
                },

                open() {
                    if (this.busy || this.done) return;
                    if (typeof window.Razorpay === 'undefined') {
                        // checkout.js still loading (or blocked): retry shortly, then explain.
                        this.busy = true;
                        return setTimeout(() => {
                            this.busy = false;
                            if (typeof window.Razorpay === 'undefined') {
                                this.tone = 'error';
                                this.message = 'The payment window could not be loaded. Please check your connection and press Pay again.';
                            } else {
                                this.open();
                            }
                        }, 1500);
                    }
                    this.message = '';
                    this.busy = true;
                    this.instance = new window.Razorpay({
                        ...options,
                        theme: { color: '#7a1f2b' },
                        retry: { enabled: true },
                        handler: (response) => this.verify(response),
                        modal: {
                            ondismiss: () => {
                                if (this.done) return;
                                this.busy = false;
                                this.tone = 'info';
                                this.message = 'Payment window closed. You have not been charged — press Pay when you are ready.';
                            },
                        },
                    });
                    this.instance.on('payment.failed', (response) => {
                        const e = response.error || {};
                        this.tone = 'error';
                        this.message = (e.description || 'The payment did not go through.') + ' You can try again or use a different method.';
                        this.post(urls.failed, { code: e.code, description: e.description, payment_id: e.metadata?.payment_id }).catch(() => {});
                    });
                    this.instance.open();
                },

                async verify(response) {
                    this.busy = true;
                    this.tone = 'info';
                    this.message = 'Confirming your payment… please do not close this page.';
                    try {
                        const res = await this.post(urls.verify, {
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_signature: response.razorpay_signature,
                        });
                        const data = await res.json().catch(() => ({}));
                        if (data.status === 'paid' || data.status === 'processing') {
                            this.done = true;
                            this.message = data.message || 'Payment confirmed. Taking you to your order…';
                            setTimeout(() => { window.location.href = data.redirect; }, data.status === 'paid' ? 300 : 2500);
                            return;
                        }
                        this.tone = 'error';
                        this.message = data.message || 'We could not confirm this payment. Please contact the clinic before paying again.';
                    } catch (e) {
                        // Network problem after paying: the server will still pick the payment up from Razorpay.
                        this.done = true;
                        this.tone = 'error';
                        this.message = 'Your connection dropped while confirming. If money was deducted, the order will update automatically within a few minutes — please do not pay again. Refresh this page to check.';
                    }
                    this.busy = false;
                },
            });
        </script>
    @endpush
@endif
