@extends('admin.layouts.app')

@php
    $shipment = $order->shipments->first();
    $statusOptions = collect(\App\Models\Order::STATUSES)->except($order->status === 'cancelled' ? [] : ['cancelled'])->all();
@endphp

@section('title', 'Order '.$order->order_number)
@section('subtitle')
    Placed {{ $order->created_at->format('d M Y, h:i a') }} · {{ $order->payment_method_label }}
@endsection
@section('actions')
    <a href="{{ route('admin.orders.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> All orders</a>
    <button type="button" onclick="window.print()" class="btn-secondary btn-sm"><i data-lucide="receipt" class="h-4 w-4"></i> Print summary</button>
@endsection

@section('content')
    {{-- Print-only header --}}
    <div class="mb-6 hidden items-center justify-between border-b border-beige pb-4 print:flex">
        <x-logo variant="burgundy" class="h-20" />
        <div class="text-right text-sm">
            <p class="font-serif text-2xl font-semibold">Order summary</p>
            <p>{{ $order->order_number }} · {{ $order->created_at->format('d M Y') }}</p>
            <p>{{ setting('site_name', "Dr. Maisekar's Arogya Mantra") }}</p>
        </div>
    </div>

    <div class="mb-6 flex flex-wrap items-center gap-2">
        @include('admin.partials.badge', ['status' => $order->status, 'label' => 'Order: '.$order->status_label])
        @include('admin.partials.badge', ['status' => $order->payment_status, 'label' => 'Payment: '.$order->payment_status_label])
        @if ($order->coupon_code)<span class="badge bg-cream text-ink-soft"><i data-lucide="tag" class="h-3 w-3"></i> {{ $order->coupon_code }}</span>@endif
        @if ($order->status === 'cancelled')
            <span class="text-sm text-ink-muted">Cancelled {{ $order->cancelled_at?->format('d M Y, h:i a') }}@if ($order->cancellation_reason) — “{{ $order->cancellation_reason }}”@endif</span>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="min-w-0 space-y-6 xl:col-span-2">
            {{-- Items --}}
            <section class="card overflow-hidden">
                <h2 class="border-b border-beige/70 px-5 py-4 text-2xl">Items</h2>
                <div class="overflow-x-auto">
                    <table class="admin-table">
                        <thead><tr><th>Product</th><th>SKU</th><th class="text-right">Price</th><th class="text-right">Qty</th><th class="text-right">Total</th></tr></thead>
                        <tbody class="divide-y divide-beige/60">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="min-w-[12rem]">
                                        @if ($item->product && ! $item->product->trashed() && auth()->user()->canAccess('products'))
                                            <a href="{{ route('admin.products.edit', $item->product) }}" class="font-medium hover:text-burgundy-700 print:no-underline">{{ $item->product_name }}</a>
                                        @else
                                            <span class="font-medium">{{ $item->product_name }}</span>
                                        @endif
                                        @if ($item->variant_name)<span class="block text-xs text-ink-muted">{{ $item->variant_name }}</span>@endif
                                    </td>
                                    <td class="text-xs text-ink-soft">{{ $item->sku }}</td>
                                    <td class="text-right whitespace-nowrap">{{ money($item->unit_price) }}</td>
                                    <td class="text-right">{{ $item->quantity }}</td>
                                    <td class="text-right font-medium whitespace-nowrap">{{ money($item->line_total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <dl class="ml-auto max-w-sm space-y-1.5 border-t border-beige/70 px-5 py-4 text-sm">
                    <div class="flex justify-between"><dt class="text-ink-muted">Subtotal</dt><dd>{{ money($order->subtotal) }}</dd></div>
                    @if ((float) $order->discount_total > 0)
                        <div class="flex justify-between"><dt class="text-ink-muted">Discount @if ($order->coupon_code)({{ $order->coupon_code }})@endif</dt><dd class="text-leaf-700">− {{ money($order->discount_total) }}</dd></div>
                    @endif
                    <div class="flex justify-between"><dt class="text-ink-muted">Shipping</dt><dd>{{ (float) $order->shipping_total > 0 ? money($order->shipping_total) : 'Free' }}</dd></div>
                    <div class="flex justify-between border-t border-beige pt-2 text-base font-semibold"><dt>Grand total</dt><dd>{{ money($order->grand_total) }}</dd></div>
                    <div class="flex justify-between text-xs text-ink-muted"><dt>Paid so far</dt><dd>{{ money($paidTotal) }}</dd></div>
                    @if ($refundedTotal > 0)
                        <div class="flex justify-between text-xs text-ink-muted"><dt>Refunded</dt><dd>{{ money($refundedTotal) }}</dd></div>
                    @endif
                </dl>
            </section>

            {{-- Razorpay (online payment) — ids and statuses only; no keys or secrets are ever shown here. --}}
            @if ($order->payment_method === 'online' || $razorpayPayments->isNotEmpty())
                <section class="card overflow-hidden">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-beige/70 px-5 py-4">
                        <div>
                            <h2 class="text-2xl">Online payment (Razorpay)</h2>
                            <p class="text-sm text-ink-muted">Marked paid only after the server verifies the payment with Razorpay.</p>
                        </div>
                        @if ($razorpayPayments->contains(fn ($p) => $p->gateway_mode === 'test'))
                            <span class="badge bg-gold-300/40 text-gold-600">Test mode — no real money</span>
                        @endif
                    </div>
                    @forelse ($razorpayPayments as $rp)
                        <dl class="grid grid-cols-1 gap-x-6 gap-y-3 px-5 py-4 text-sm sm:grid-cols-2 {{ $loop->first ? '' : 'border-t border-beige/70' }}">
                            <div><dt class="text-xs text-ink-muted">Status</dt><dd class="mt-0.5">@include('admin.partials.badge', ['status' => $rp->status]) @if ($rp->gateway_status)<span class="text-xs text-ink-muted">Razorpay: {{ $rp->gateway_status }}</span>@endif @if (! empty($rp->payload['duplicate']))<span class="badge bg-burgundy-100 text-burgundy-700">Duplicate — refund</span>@endif</dd></div>
                            <div><dt class="text-xs text-ink-muted">Amount</dt><dd class="mt-0.5">{{ money($rp->amount) }} <span class="text-ink-muted">{{ $rp->currency }}</span></dd></div>
                            <div><dt class="text-xs text-ink-muted">Internal order</dt><dd class="mt-0.5 font-mono text-xs break-all">{{ $order->order_number }}</dd></div>
                            <div><dt class="text-xs text-ink-muted">Razorpay order ID</dt><dd class="mt-0.5 font-mono text-xs break-all">{{ $rp->gateway_order_id ?? 'Not created' }}</dd></div>
                            <div><dt class="text-xs text-ink-muted">Razorpay payment ID</dt><dd class="mt-0.5 font-mono text-xs break-all">{{ $rp->transaction_id ?? '—' }}</dd></div>
                            <div><dt class="text-xs text-ink-muted">Paid on</dt><dd class="mt-0.5">{{ $rp->paid_at?->format('d M Y, h:i a') ?? '—' }}@if ($rp->gateway_mode)<span class="text-xs text-ink-muted"> · {{ ucfirst($rp->gateway_mode) }} mode</span>@endif</dd></div>
                            @if ($rp->failure_reason)
                                <div class="sm:col-span-2 rounded-xl bg-burgundy-50 px-3 py-2 text-burgundy-800">
                                    <dt class="text-xs font-medium">Last failure{{ $rp->failed_at ? ' · '.$rp->failed_at->format('d M Y, h:i a') : '' }}</dt>
                                    <dd class="mt-0.5">{{ $rp->failure_reason }}</dd>
                                </div>
                            @endif
                            @if (! empty($rp->payload['failed_attempts']))
                                <div class="sm:col-span-2"><dt class="text-xs text-ink-muted">Failed attempts ({{ count($rp->payload['failed_attempts']) }})</dt>
                                    <dd class="mt-1 space-y-1 text-xs text-ink-soft">
                                        @foreach (array_reverse($rp->payload['failed_attempts']) as $attempt)
                                            <p>{{ \Illuminate\Support\Carbon::parse($attempt['at'])->format('d M, h:i a') }} — {{ $attempt['reason'] ?? 'Failed' }}@if (! empty($attempt['code'])) ({{ $attempt['code'] }})@endif @if (! empty($attempt['payment_id']))<span class="font-mono">{{ $attempt['payment_id'] }}</span>@endif <span class="text-ink-muted">· {{ ! empty($attempt['verified']) ? 'confirmed by Razorpay' : 'reported by browser' }}</span></p>
                                        @endforeach
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    @empty
                        <p class="px-5 py-4 text-sm text-ink-muted">No Razorpay payment record.</p>
                    @endforelse
                    @if ($order->payment_method === 'online' && ! in_array($order->payment_status, ['paid', 'refunded', 'partially_refunded'], true))
                        <div class="flex flex-wrap items-center gap-3 border-t border-beige/70 bg-ivory/60 px-5 py-3 print:hidden">
                            @if ($razorpayReady)
                                <form method="POST" action="{{ route('admin.orders.razorpay.sync', $order) }}">@csrf<button type="submit" class="btn-secondary btn-sm"><i data-lucide="refresh-cw" class="h-4 w-4"></i> Check payment with Razorpay</button></form>
                            @else
                                <p class="text-xs text-ink-muted">Razorpay is not configured on this site, so payments cannot be checked yet.</p>
                            @endif
                            @if ($order->payment_expires_at && $order->status === 'pending')<p class="text-xs text-ink-muted">Unpaid orders are cancelled automatically after {{ $order->payment_expires_at->format('d M, h:i a') }}.</p>@endif
                        </div>
                    @endif
                </section>
            @endif

            {{-- Payments --}}
            <section class="card overflow-hidden">
                <div class="border-b border-beige/70 px-5 py-4">
                    <h2 class="text-2xl">Payments</h2>
                    <p class="text-sm text-ink-muted">Record money received (e.g. COD collected, UPI transfer). When paid payments cover the total, the order is marked paid.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="admin-table">
                        <thead><tr><th>Date</th><th>Method</th><th>Transaction ID</th><th class="text-right">Amount</th><th>Status</th></tr></thead>
                        <tbody class="divide-y divide-beige/60">
                            @forelse ($order->payments as $payment)
                                <tr>
                                    <td class="whitespace-nowrap text-ink-soft">{{ ($payment->paid_at ?? $payment->created_at)->format('d M Y, h:i a') }}</td>
                                    <td>{{ \App\Http\Controllers\Admin\OrderController::PAYMENT_METHODS[$payment->method] ?? $payment->method }}@if ($payment->gateway)<span class="block text-xs text-ink-muted">{{ $payment->gateway }}</span>@endif</td>
                                    <td class="text-xs text-ink-soft">{{ $payment->transaction_id ?? '—' }}</td>
                                    <td class="text-right whitespace-nowrap">{{ money($payment->amount) }}</td>
                                    <td>@include('admin.partials.badge', ['status' => $payment->status])</td>
                                </tr>
                            @empty
                                @include('admin.partials.empty', ['colspan' => 5, 'icon' => 'wallet', 'title' => 'No payments recorded'])
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <form method="POST" action="{{ route('admin.orders.payments', $order) }}" class="grid grid-cols-1 gap-3 border-t border-beige/70 bg-ivory/60 p-5 sm:grid-cols-2 lg:grid-cols-5 lg:items-end print:hidden">
                    @csrf
                    @include('admin.partials.field', ['name' => 'method', 'label' => 'Method', 'type' => 'select', 'placeholder' => false, 'value' => $order->payment_method, 'options' => \App\Http\Controllers\Admin\OrderController::PAYMENT_METHODS, 'id' => 'pay_method'])
                    @include('admin.partials.field', ['name' => 'amount', 'label' => 'Amount (₹)', 'type' => 'number', 'value' => max(0, (float) $order->grand_total - $paidTotal) ?: null, 'required' => true, 'attrs' => ['step' => '0.01', 'min' => '0.01'], 'id' => 'pay_amount'])
                    @include('admin.partials.field', ['name' => 'transaction_id', 'label' => 'Transaction / receipt no.', 'id' => 'pay_txn'])
                    @include('admin.partials.field', ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'placeholder' => false, 'value' => 'paid', 'options' => \App\Http\Controllers\Admin\OrderController::PAYMENT_ROW_STATUSES, 'id' => 'pay_status'])
                    @include('admin.partials.field', ['name' => 'paid_at', 'label' => 'Paid on', 'type' => 'datetime-local', 'id' => 'pay_paid_at', 'help' => 'Blank = now'])
                    <div class="sm:col-span-2 lg:col-span-5"><button type="submit" class="btn-green btn-sm"><i data-lucide="banknote" class="h-4 w-4"></i> Record payment</button></div>
                </form>
            </section>

            {{-- Shipment --}}
            <section class="card overflow-hidden print:hidden">
                <div class="border-b border-beige/70 px-5 py-4">
                    <h2 class="text-2xl">Shipment</h2>
                    <p class="text-sm text-ink-muted">Marking the shipment as shipped or delivered also updates the order status.</p>
                </div>
                <form method="POST" action="{{ route('admin.orders.shipments', $order) }}" class="grid grid-cols-1 gap-3 p-5 sm:grid-cols-2 lg:grid-cols-3">
                    @csrf
                    @include('admin.partials.field', ['name' => 'carrier', 'label' => 'Courier', 'value' => $shipment?->carrier, 'placeholder' => 'e.g. India Post, Delhivery', 'id' => 'ship_carrier'])
                    @include('admin.partials.field', ['name' => 'tracking_number', 'label' => 'Tracking number', 'value' => $shipment?->tracking_number, 'id' => 'ship_tracking'])
                    @include('admin.partials.field', ['name' => 'status', 'label' => 'Shipment status', 'type' => 'select', 'placeholder' => false, 'value' => $shipment?->status ?? 'pending', 'options' => \App\Models\Shipment::STATUSES, 'id' => 'ship_status'])
                    @include('admin.partials.field', ['name' => 'tracking_url', 'label' => 'Tracking link', 'type' => 'url', 'value' => $shipment?->tracking_url, 'placeholder' => 'https://…', 'class' => 'sm:col-span-2 lg:col-span-3', 'id' => 'ship_url'])
                    @include('admin.partials.field', ['name' => 'shipped_at', 'label' => 'Shipped on', 'type' => 'datetime-local', 'value' => $shipment?->shipped_at?->format('Y-m-d\TH:i'), 'id' => 'ship_shipped'])
                    @include('admin.partials.field', ['name' => 'delivered_at', 'label' => 'Delivered on', 'type' => 'datetime-local', 'value' => $shipment?->delivered_at?->format('Y-m-d\TH:i'), 'id' => 'ship_delivered'])
                    @include('admin.partials.field', ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea', 'rows' => 2, 'value' => $shipment?->notes, 'class' => 'sm:col-span-2 lg:col-span-3', 'id' => 'ship_notes'])
                    <div class="sm:col-span-2 lg:col-span-3 flex flex-wrap items-center gap-3">
                        <button type="submit" class="btn-secondary btn-sm" @disabled($order->status === 'cancelled')><i data-lucide="truck" class="h-4 w-4"></i> Save shipment</button>
                        @if ($shipment?->tracking_url)<a href="{{ $shipment->tracking_url }}" target="_blank" rel="noopener noreferrer" class="text-sm text-burgundy-700 hover:underline">Open tracking page</a>@endif
                    </div>
                </form>
            </section>

            {{-- Refunds --}}
            <section class="card overflow-hidden">
                <div class="border-b border-beige/70 px-5 py-4">
                    <h2 class="text-2xl">Refunds</h2>
                    <p class="text-sm text-ink-muted">Record refunds sent to the customer. Up to {{ money($refundable) }} can still be refunded.</p>
                </div>
                @if ($order->refunds->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="admin-table">
                            <thead><tr><th>Date</th><th>Reason</th><th>Via / reference</th><th class="text-right">Amount</th><th>Status</th></tr></thead>
                            <tbody class="divide-y divide-beige/60">
                                @foreach ($order->refunds as $refund)
                                    <tr>
                                        <td class="whitespace-nowrap text-ink-soft">{{ ($refund->processed_at ?? $refund->created_at)->format('d M Y') }}</td>
                                        <td>{{ $refund->reason ?? '—' }}</td>
                                        <td class="text-xs text-ink-soft">@if ($refund->gateway === 'razorpay')<span class="block font-medium text-ink">Razorpay</span><span class="font-mono break-all">{{ $refund->gateway_refund_id ?? 'awaiting id' }}</span>@else{{ $refund->reference ?? '—' }}@endif
                                            @if ($refund->failure_reason)<span class="mt-1 block text-burgundy-700">{{ $refund->failure_reason }}</span>@endif</td>
                                        <td class="text-right whitespace-nowrap">{{ money($refund->amount) }}</td>
                                        <td>@include('admin.partials.badge', ['status' => $refund->status, 'label' => \App\Models\Refund::STATUSES[$refund->status] ?? $refund->status])
                                            @if ($refund->gateway === 'razorpay' && $refund->status === 'pending' && $razorpayReady)
                                                <form method="POST" action="{{ route('admin.orders.refunds.refresh', [$order, $refund]) }}" class="mt-1 print:hidden">@csrf<button type="submit" class="text-xs text-burgundy-700 hover:underline">Check status</button></form>
                                            @endif</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                @if ($razorpayRefundable->isNotEmpty())
                    <form method="POST" action="{{ route('admin.orders.razorpay.refund', $order) }}" class="grid grid-cols-1 gap-3 border-t border-beige/70 p-5 sm:grid-cols-2 lg:grid-cols-3 lg:items-end print:hidden"
                          onsubmit="return confirm('Send this refund to the customer through Razorpay? This moves real money in live mode and cannot be undone.')">
                        @csrf
                        <p class="text-sm font-medium sm:col-span-2 lg:col-span-3">Refund through Razorpay <span class="block text-xs font-normal text-ink-muted">Money goes back to the customer’s original payment method. The status is confirmed by Razorpay, not by this form.</span></p>
                        @if ($razorpayRefundable->count() > 1)
                            @include('admin.partials.field', ['name' => 'payment_id', 'label' => 'Payment', 'type' => 'select', 'placeholder' => false, 'id' => 'rzp_payment',
                                'options' => $razorpayRefundable->mapWithKeys(fn ($max, $id) => [$id => ($order->payments->firstWhere('id', $id)?->transaction_id).' — up to '.money($max)])->all()])
                        @else
                            <input type="hidden" name="payment_id" value="{{ $razorpayRefundable->keys()->first() }}">
                        @endif
                        @include('admin.partials.field', ['name' => 'amount', 'label' => 'Amount (₹)', 'type' => 'number', 'required' => true, 'id' => 'rzp_amount', 'value' => null,
                            'attrs' => ['step' => '0.01', 'min' => '1', 'max' => $razorpayRefundable->max()], 'help' => 'Up to '.money($razorpayRefundable->max())])
                        @include('admin.partials.field', ['name' => 'reason', 'label' => 'Reason', 'id' => 'rzp_reason'])
                        <div class="sm:col-span-2 lg:col-span-3">
                            <button type="submit" class="btn-secondary btn-sm" @disabled(! $razorpayReady)><i data-lucide="rotate-ccw" class="h-4 w-4"></i> Refund via Razorpay</button>
                            @unless ($razorpayReady)<span class="ml-2 text-xs text-ink-muted">Razorpay is not configured on this site.</span>@endunless
                        </div>
                    </form>
                @endif
                @if ($refundable > 0)
                    <form method="POST" action="{{ route('admin.orders.refunds', $order) }}" class="grid grid-cols-1 gap-3 border-t border-beige/70 bg-ivory/60 p-5 sm:grid-cols-2 lg:grid-cols-4 lg:items-end print:hidden">
                        @csrf
                        <p class="text-sm font-medium sm:col-span-2 lg:col-span-4">Record a refund made outside Razorpay <span class="block text-xs font-normal text-ink-muted">For Cash on Delivery, bank transfer or cash refunds. This only records it — no money is sent.</span></p>
                        @include('admin.partials.field', ['name' => 'amount', 'label' => 'Amount (₹)', 'type' => 'number', 'required' => true, 'attrs' => ['step' => '0.01', 'min' => '0.01', 'max' => $refundable], 'id' => 'ref_amount', 'value' => null])
                        @include('admin.partials.field', ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'placeholder' => false, 'value' => 'processed', 'options' => \App\Models\Refund::MANUAL_STATUSES, 'id' => 'ref_status'])
                        @include('admin.partials.field', ['name' => 'reference', 'label' => 'Reference', 'id' => 'ref_reference', 'placeholder' => 'UTR / transaction no.'])
                        @include('admin.partials.field', ['name' => 'reason', 'label' => 'Reason', 'id' => 'ref_reason'])
                        <div class="sm:col-span-2 lg:col-span-4"><button type="submit" class="btn-secondary btn-sm" onclick="return confirm('Record this refund?')"><i data-lucide="rotate-ccw" class="h-4 w-4"></i> Record refund</button></div>
                    </form>
                @endif
            </section>
        </div>

        <aside class="min-w-0 space-y-6">
            {{-- Status --}}
            <section class="card p-5 print:hidden">
                <h2 class="mb-4 text-2xl">Update order</h2>
                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="space-y-3">
                    @csrf @method('PUT')
                    @include('admin.partials.field', ['name' => 'status', 'label' => 'Order status', 'type' => 'select', 'placeholder' => false, 'value' => $order->status, 'options' => $statusOptions, 'id' => 'ord_status',
                        'help' => $order->status === 'cancelled' ? 'Cancelled orders cannot be reopened.' : 'To cancel, use “Cancel order” below — it restores stock.'])
                    @include('admin.partials.field', ['name' => 'payment_status', 'label' => 'Payment status', 'type' => 'select', 'placeholder' => false, 'value' => $order->payment_status, 'options' => \App\Models\Order::PAYMENT_STATUSES, 'id' => 'ord_payment_status'])
                    @include('admin.partials.field', ['name' => 'admin_notes', 'label' => 'Internal notes', 'type' => 'textarea', 'rows' => 4, 'value' => $order->admin_notes, 'help' => 'Only visible to staff.', 'id' => 'ord_notes'])
                    <button type="submit" class="btn-primary btn-sm w-full"><i data-lucide="check" class="h-4 w-4"></i> Save</button>
                </form>
            </section>

            @if ($order->isCancellable())
                <section class="card border-burgundy-200 p-5 print:hidden" x-data="{ open: false }">
                    <button type="button" @click="open = ! open" class="flex w-full items-center justify-between text-left">
                        <span class="flex items-center gap-2 font-medium text-burgundy-700"><i data-lucide="x" class="h-4 w-4"></i> Cancel order</span>
                        <i data-lucide="chevron-down" class="h-4 w-4 text-ink-muted transition" :class="open && 'rotate-180'"></i>
                    </button>
                    <form x-show="open" x-cloak method="POST" action="{{ route('admin.orders.cancel', $order) }}" class="mt-4 space-y-3" onsubmit="return confirm('Cancel this order? Stock will be returned to inventory. This cannot be undone.')">
                        @csrf
                        @include('admin.partials.field', ['name' => 'reason', 'label' => 'Reason for cancellation', 'required' => true, 'attrs' => ['maxlength' => 255], 'id' => 'cancel_reason'])
                        <button type="submit" class="btn btn-sm w-full bg-burgundy-600 text-white hover:bg-burgundy-700">Cancel order &amp; restore stock</button>
                    </form>
                </section>
            @endif

            {{-- Customer --}}
            <section class="card p-5">
                <h2 class="mb-3 text-2xl">Customer</h2>
                <p class="font-medium">{{ $order->customer_name }}</p>
                <p class="mt-1 text-sm"><a href="mailto:{{ $order->email }}" class="text-burgundy-700 hover:underline">{{ $order->email }}</a></p>
                <p class="text-sm"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $order->phone) }}" class="text-burgundy-700 hover:underline">{{ $order->phone }}</a></p>
                <p class="mt-2 text-xs text-ink-muted">
                    @if ($order->user && $order->user->role === 'customer' && auth()->user()->canAccess('customers'))
                        Registered customer · <a href="{{ route('admin.customers.show', $order->user) }}" class="text-burgundy-700 hover:underline">View profile</a>
                    @elseif ($order->user)
                        Registered account
                    @else
                        Guest checkout
                    @endif
                </p>
                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-1">
                    <div>
                        <h3 class="mb-1 font-sans text-xs font-semibold tracking-wide text-ink-muted uppercase">Shipping address</h3>
                        <p class="text-sm whitespace-pre-line">{{ \App\Models\Order::formatAddress($order->shipping_address) }}</p>
                    </div>
                    <div>
                        <h3 class="mb-1 font-sans text-xs font-semibold tracking-wide text-ink-muted uppercase">Billing address</h3>
                        <p class="text-sm whitespace-pre-line">{{ $order->billing_address == $order->shipping_address ? 'Same as shipping' : \App\Models\Order::formatAddress($order->billing_address) }}</p>
                    </div>
                </div>
                @if ($order->customer_notes)
                    <div class="mt-4 rounded-xl border border-gold-300 bg-gold-300/15 p-3">
                        <h3 class="mb-1 font-sans text-xs font-semibold tracking-wide text-gold-600 uppercase">Customer notes</h3>
                        <p class="text-sm whitespace-pre-line">{{ $order->customer_notes }}</p>
                    </div>
                @endif
            </section>
        </aside>
    </div>
@endsection
