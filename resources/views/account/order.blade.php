@extends('account.layout', ['heading' => 'Order '.$order->order_number])
@section('title', 'Order '.$order->order_number)
@section('account')
<div class="card p-6 sm:p-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div><p class="text-sm text-ink-muted">Placed on {{ $order->created_at->format('d M Y, h:i a') }}</p><p class="mt-1"><span class="badge bg-burgundy-50 text-burgundy-700">{{ $order->status_label }}</span> <span class="badge bg-cream">Payment: {{ $order->payment_status_label }}</span></p></div>
        <div class="flex flex-wrap gap-2">
            @if ($order->awaitingOnlinePayment())
                <a href="{{ route('payment.show', ['order' => $order->order_number, 'token' => $order->access_token]) }}" class="btn-primary btn-sm"><i data-lucide="credit-card" class="h-4 w-4"></i> Complete payment</a>
            @endif
            @if (in_array($order->status, ['pending', 'confirmed'], true) && ! ($order->payment_method === 'online' && in_array($order->payment_status, ['paid', 'partially_refunded'], true)))
                <form method="POST" action="{{ route('account.orders.cancel', $order) }}" onsubmit="return confirm('Cancel this order?')">@csrf<button class="btn-secondary btn-sm">Cancel order</button></form>
            @endif
        </div>
    </div>

    @php $steps = ['pending' => 'Placed', 'confirmed' => 'Confirmed', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered']; $idx = array_search($order->status, array_keys($steps)); @endphp
    @if ($idx !== false)
        <ol class="mt-8 grid grid-cols-5 gap-2 text-center text-xs">
            @foreach ($steps as $k => $l)
                <li><span class="mx-auto mb-2 block h-1.5 rounded-full {{ $loop->index <= $idx ? 'bg-burgundy-600' : 'bg-beige' }}"></span><span class="{{ $loop->index <= $idx ? 'text-ink' : 'text-ink-muted' }}">{{ $l }}</span></li>
            @endforeach
        </ol>
    @elseif ($order->status === 'cancelled')
        <p class="mt-6 rounded-xl bg-burgundy-50 px-4 py-3 text-sm text-burgundy-800">This order was cancelled{{ $order->cancelled_at ? ' on '.$order->cancelled_at->format('d M Y') : '' }}.</p>
    @endif

    @foreach ($order->shipments as $s)
        <div class="mt-6 rounded-xl border border-beige p-4 text-sm"><p class="font-medium"><i data-lucide="truck" class="mr-1 inline h-4 w-4"></i> {{ $s->carrier ?: 'Shipment' }} — {{ \App\Models\Shipment::STATUSES[$s->status] ?? $s->status }}</p>
            @if ($s->tracking_number)<p class="mt-1 text-ink-soft">Tracking: {{ $s->tracking_number }} @if ($s->tracking_url && str_starts_with($s->tracking_url, 'http'))<a href="{{ $s->tracking_url }}" target="_blank" rel="noopener" class="text-burgundy-700 underline">Track</a>@endif</p>@endif
        </div>
    @endforeach

    <table class="mt-8 w-full text-sm">
        <thead><tr class="border-b border-beige text-left text-ink-muted"><th class="py-2 font-normal">Item</th><th class="py-2 font-normal">Price</th><th class="py-2 font-normal">Qty</th><th class="py-2 text-right font-normal">Total</th></tr></thead>
        <tbody class="divide-y divide-beige">
            @foreach ($order->items as $item)
                <tr><td class="py-3">{{ $item->product_name }}@if ($item->variant_name)<span class="text-ink-muted"> — {{ $item->variant_name }}</span>@endif</td><td>{{ money($item->unit_price) }}</td><td>{{ $item->quantity }}</td><td class="text-right">{{ money($item->line_total) }}</td></tr>
            @endforeach
        </tbody>
    </table>
    <dl class="mt-4 ml-auto max-w-xs space-y-2 border-t border-beige pt-4 text-sm">
        <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ money($order->subtotal) }}</dd></div>
        @if ($order->discount_total > 0)<div class="flex justify-between text-leaf-700"><dt>Discount</dt><dd>− {{ money($order->discount_total) }}</dd></div>@endif
        <div class="flex justify-between"><dt>Shipping</dt><dd>{{ money($order->shipping_total) }}</dd></div>
        <div class="flex justify-between text-base font-semibold"><dt>Total</dt><dd>{{ money($order->grand_total) }}</dd></div>
    </dl>
    <div class="mt-8 grid gap-6 border-t border-beige pt-6 text-sm sm:grid-cols-2">
        <div><p class="font-medium">Shipping address</p><p class="mt-1 whitespace-pre-line text-ink-soft">{{ \App\Models\Order::formatAddress($order->shipping_address) }}</p></div>
        <div><p class="font-medium">Payment</p><p class="mt-1 text-ink-soft">{{ $order->payment_method_label }}</p></div>
    </div>
</div>
<a href="{{ route('account.orders') }}" class="link-arrow mt-6"><i data-lucide="arrow-left" class="h-4 w-4"></i> All orders</a>
@endsection
