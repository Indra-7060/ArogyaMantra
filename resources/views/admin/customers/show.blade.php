@extends('admin.layouts.app')

@section('title', $customer->name)
@section('subtitle', 'Customer since '.$customer->created_at?->format('d M Y'))
@section('actions')
    <a href="{{ route('admin.customers.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> All customers</a>
@endsection

@section('content')
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <aside class="min-w-0 space-y-6">
            <section class="card p-5">
                <h2 class="mb-3 text-2xl">Profile</h2>
                <dl class="space-y-2 text-sm">
                    <div><dt class="text-ink-muted">Email</dt><dd><a href="mailto:{{ $customer->email }}" class="text-burgundy-700 hover:underline">{{ $customer->email }}</a></dd></div>
                    <div><dt class="text-ink-muted">Phone</dt><dd>{{ $customer->phone ?? '—' }}</dd></div>
                    <div><dt class="text-ink-muted">Last sign in</dt><dd>{{ $customer->last_login_at?->format('d M Y, h:i a') ?? '—' }}</dd></div>
                    <div><dt class="text-ink-muted">Orders</dt><dd>{{ $orders->total() }}</dd></div>
                    <div><dt class="text-ink-muted">Total spent (excl. cancelled)</dt><dd class="font-medium">{{ money($totalSpent) }}</dd></div>
                </dl>
            </section>
            <section class="card p-5">
                <h2 class="mb-3 text-2xl">Account access</h2>
                <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="space-y-3">
                    @csrf @method('PUT')
                    @include('admin.partials.checkbox', ['name' => 'is_active', 'label' => 'Account active', 'help' => 'Disabled customers cannot sign in or place orders while signed in.', 'checked' => $customer->is_active])
                    <button type="submit" class="btn-primary btn-sm w-full"><i data-lucide="check" class="h-4 w-4"></i> Save</button>
                </form>
                <p class="mt-3 text-xs text-ink-muted">Profile details are managed by the customer from their account page.</p>
            </section>
        </aside>
        <section class="card min-w-0 overflow-hidden xl:col-span-2">
            <h2 class="border-b border-beige/70 px-5 py-4 text-2xl">Orders</h2>
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead><tr><th>Order</th><th>Status</th><th>Payment</th><th class="text-right">Total</th></tr></thead>
                    <tbody class="divide-y divide-beige/60">
                        @forelse ($orders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="font-medium whitespace-nowrap text-burgundy-700 hover:underline">{{ $order->order_number }}</a>
                                    <span class="block text-xs text-ink-muted">{{ $order->created_at->format('d M Y') }} · {{ $order->items_count }} {{ \Illuminate\Support\Str::plural('item', $order->items_count) }}</span></td>
                                <td>@include('admin.partials.badge', ['status' => $order->status, 'label' => $order->status_label])</td>
                                <td>@include('admin.partials.badge', ['status' => $order->payment_status, 'label' => $order->payment_status_label])</td>
                                <td class="text-right whitespace-nowrap">{{ money($order->grand_total) }}</td>
                            </tr>
                        @empty
                            @include('admin.partials.empty', ['colspan' => 4, 'icon' => 'shopping-cart', 'title' => 'No orders yet'])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    <div class="mt-5">{{ $orders->links('pagination::tailwind') }}</div>
@endsection
