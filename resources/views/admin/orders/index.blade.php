@extends('admin.layouts.app')

@section('title', 'Orders')
@section('subtitle', 'Search and manage shop orders. Payments are never marked as paid automatically for Cash on Delivery.')

@section('content')
    <form method="GET" class="card mb-5 grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6 lg:items-end">
        @include('admin.partials.field', ['name' => 'q', 'label' => 'Search', 'value' => request('q'), 'placeholder' => 'Order no., name, email or phone', 'class' => 'sm:col-span-2'])
        @include('admin.partials.field', ['name' => 'status', 'label' => 'Order status', 'type' => 'select', 'value' => request('status'), 'placeholder' => 'Any', 'options' => \App\Models\Order::STATUSES])
        @include('admin.partials.field', ['name' => 'payment_status', 'label' => 'Payment', 'type' => 'select', 'value' => request('payment_status'), 'placeholder' => 'Any', 'options' => \App\Models\Order::PAYMENT_STATUSES])
        @include('admin.partials.field', ['name' => 'from', 'label' => 'From', 'type' => 'date', 'value' => request('from')])
        @include('admin.partials.field', ['name' => 'to', 'label' => 'To', 'type' => 'date', 'value' => request('to')])
        <div class="sm:col-span-2 lg:col-span-6">@include('admin.partials.filter-bar', ['reset' => route('admin.orders.index')])</div>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Payment</th><th class="text-right">Total</th><th></th></tr></thead>
                <tbody class="divide-y divide-beige/60">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-medium whitespace-nowrap text-burgundy-700 hover:underline">{{ $order->order_number }}</a>
                                <span class="block text-xs text-ink-muted">{{ $order->created_at->format('d M Y, h:i a') }}</span>
                            </td>
                            <td class="min-w-[12rem]">{{ $order->customer_name }}
                                <span class="block text-xs text-ink-muted">{{ $order->phone }} · {{ $order->email }}</span></td>
                            <td>@include('admin.partials.badge', ['status' => $order->status, 'label' => $order->status_label])</td>
                            <td>@include('admin.partials.badge', ['status' => $order->payment_status, 'label' => $order->payment_status_label])
                                <span class="block text-xs text-ink-muted">{{ $order->payment_method_label }}</span></td>
                            <td class="text-right whitespace-nowrap"><span class="font-medium">{{ money($order->grand_total) }}</span>
                                <span class="block text-xs text-ink-muted">{{ $order->items_count }} {{ \Illuminate\Support\Str::plural('item', $order->items_count) }}</span></td>
                            <td class="text-right"><a href="{{ route('admin.orders.show', $order) }}" class="btn-ghost btn-sm"><i data-lucide="eye" class="h-4 w-4"></i> View</a></td>
                        </tr>
                    @empty
                        @include('admin.partials.empty', ['colspan' => 6, 'icon' => 'shopping-cart', 'title' => 'No orders found'])
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $orders->links('pagination::tailwind') }}</div>
@endsection
