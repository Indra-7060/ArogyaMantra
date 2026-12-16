@extends('account.layout', ['heading' => 'My orders'])
@section('title', 'My Orders')
@section('account')
@if ($orders->isEmpty())
    <div class="card p-12 text-center"><i data-lucide="package" class="mx-auto h-8 w-8 text-gold-500"></i><p class="mt-4 font-serif text-2xl">No orders yet</p><a href="{{ route('shop.index') }}" class="btn-primary mt-6">Start shopping</a></div>
@else
    <div class="card overflow-x-auto">
        <table class="admin-table">
            <thead><tr><th>Order</th><th>Date</th><th>Items</th><th>Status</th><th>Payment</th><th class="text-right">Total</th></tr></thead>
            <tbody>
                @foreach ($orders as $o)
                    <tr>
                        <td><a href="{{ route('account.orders.show', $o) }}" class="font-medium text-burgundy-700">{{ $o->order_number }}</a></td>
                        <td>{{ $o->created_at->format('d M Y') }}</td><td>{{ $o->items_count }}</td>
                        <td><span class="badge bg-cream">{{ $o->status_label }}</span></td><td>{{ $o->payment_status_label }}</td>
                        <td class="text-right font-medium">{{ money($o->grand_total) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
@endif
@endsection
