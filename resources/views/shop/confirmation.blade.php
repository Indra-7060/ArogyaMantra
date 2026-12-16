@extends('layouts.app')
@section('title', 'Order '.$order->order_number)
@section('noindex', true)
@section('content')
<section class="bg-texture py-10 lg:py-14">
    <div class="container-site max-w-3xl">
        <div class="text-center animate-fade-up">
            @if ($order->awaitingOnlinePayment())
                <span class="mx-auto inline-flex rounded-full bg-gold-300/30 p-5 text-gold-600"><i data-lucide="clock" class="h-10 w-10"></i></span>
                <h1 class="heading-lg mt-6">Payment not completed yet</h1>
                <p class="mt-3 text-lg text-ink-soft">Your order <strong class="text-burgundy-700">{{ $order->order_number }}</strong> is reserved, but we have not received a confirmed payment.</p>
                <p class="mt-2 text-ink-muted">If money was deducted, the payment will be confirmed automatically within a few minutes — please don’t pay twice.@if ($order->payment_expires_at) Unpaid orders are released at {{ $order->payment_expires_at->format('h:i a') }}.@endif</p>
                <a href="{{ route('payment.show', ['order' => $order->order_number, 'token' => $order->access_token]) }}" class="btn-primary mt-6"><i data-lucide="credit-card" class="h-4 w-4"></i> Complete payment</a>
            @elseif ($order->status === 'cancelled')
                <span class="mx-auto inline-flex rounded-full bg-burgundy-50 p-5 text-burgundy-600"><i data-lucide="x-circle" class="h-10 w-10"></i></span>
                <h1 class="heading-lg mt-6">This order was cancelled</h1>
                <p class="mt-3 text-lg text-ink-soft">Order <strong class="text-burgundy-700">{{ $order->order_number }}</strong>@if ($order->payment_status === 'paid') — your payment was received after cancellation and the clinic will refund it.@else was cancelled and nothing was charged.@endif</p>
            @else
                <span class="mx-auto inline-flex rounded-full bg-leaf-50 p-5 text-leaf-600"><i data-lucide="check-circle-2" class="h-10 w-10"></i></span>
                <h1 class="heading-lg mt-6">Thank you for your order</h1>
                <p class="mt-3 text-lg text-ink-soft">Your order <strong class="text-burgundy-700">{{ $order->order_number }}</strong> has been received@if ($order->payment_method === 'online' && $order->payment_status === 'paid') and your payment is confirmed@endif.</p>
            @endif
            <p class="mt-2 text-ink-muted">Payment method: {{ $order->payment_method_label }} · Payment status: {{ $order->payment_status_label }}. We will contact you on {{ $order->phone }} to confirm.</p>
        </div>
        <div class="card mt-10 p-6 sm:p-8 animate-fade-up" style="animation-delay:150ms">
            <h2 class="font-serif text-2xl">Order summary</h2>
            <table class="mt-4 w-full text-sm">
                <thead class="sr-only"><tr><th>Item</th><th>Qty</th><th>Total</th></tr></thead>
                <tbody class="divide-y divide-beige">
                    @foreach ($order->items as $item)
                        <tr><td class="py-3">{{ $item->product_name }}@if ($item->variant_name)<span class="text-ink-muted"> — {{ $item->variant_name }}</span>@endif</td><td class="py-3 text-ink-muted">× {{ $item->quantity }}</td><td class="py-3 text-right">{{ money($item->line_total) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
            <dl class="mt-4 space-y-2 border-t border-beige pt-4 text-base">
                <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ money($order->subtotal) }}</dd></div>
                @if ($order->discount_total > 0)<div class="flex justify-between text-leaf-700"><dt>Discount ({{ $order->coupon_code }})</dt><dd>− {{ money($order->discount_total) }}</dd></div>@endif
                <div class="flex justify-between"><dt>Shipping</dt><dd>{{ $order->shipping_total > 0 ? money($order->shipping_total) : 'Free' }}</dd></div>
                <div class="flex justify-between text-lg font-semibold"><dt>Total</dt><dd>{{ money($order->grand_total) }}</dd></div>
            </dl>
            <div class="mt-6 grid gap-6 border-t border-beige pt-6 text-sm sm:grid-cols-2">
                <div><p class="font-medium">Shipping to</p><p class="mt-1 whitespace-pre-line text-ink-soft">{{ \App\Models\Order::formatAddress($order->shipping_address) }}</p></div>
                <div><p class="font-medium">Billing</p><p class="mt-1 whitespace-pre-line text-ink-soft">{{ \App\Models\Order::formatAddress($order->billing_address) }}</p></div>
            </div>
        </div>
        <div class="mt-10 flex flex-wrap justify-center gap-3">
            @auth<a href="{{ route('account.orders.show', $order) }}" class="btn-secondary">View in my account</a>@endauth
            <a href="{{ route('shop.index') }}" class="btn-primary">Continue shopping</a>
        </div>
    </div>
</section>
@endsection
