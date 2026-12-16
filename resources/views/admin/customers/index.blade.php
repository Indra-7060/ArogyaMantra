@extends('admin.layouts.app')

@section('title', 'Customers')
@section('subtitle', 'Registered shop customers. Guest orders are listed under Orders.')

@section('content')
    <form method="GET" class="card mb-5 flex flex-wrap items-end gap-3 p-4">
        @include('admin.partials.field', ['name' => 'q', 'label' => 'Search', 'value' => request('q'), 'placeholder' => 'Name, email or phone', 'class' => 'min-w-[14rem] flex-1'])
        @include('admin.partials.field', ['name' => 'active', 'label' => 'Account', 'type' => 'select', 'value' => request('active'), 'placeholder' => 'All', 'options' => ['1' => 'Active', '0' => 'Disabled'], 'class' => 'w-40'])
        @include('admin.partials.filter-bar', ['reset' => route('admin.customers.index')])
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Customer</th><th>Phone</th><th class="text-right">Orders</th><th class="text-right">Total spent</th><th>Joined</th><th>Account</th><th></th></tr></thead>
                <tbody class="divide-y divide-beige/60">
                    @forelse ($customers as $customer)
                        <tr>
                            <td class="min-w-[14rem]"><a href="{{ route('admin.customers.show', $customer) }}" class="font-medium hover:text-burgundy-700">{{ $customer->name }}</a>
                                <span class="block text-xs text-ink-muted">{{ $customer->email }}</span></td>
                            <td class="whitespace-nowrap text-ink-soft">{{ $customer->phone ?? '—' }}</td>
                            <td class="text-right">{{ $customer->orders_count }}</td>
                            <td class="text-right whitespace-nowrap">{{ money($customer->total_spent ?? 0) }}</td>
                            <td class="whitespace-nowrap text-ink-soft">{{ $customer->created_at?->format('d M Y') }}</td>
                            <td>@include('admin.partials.badge', ['status' => $customer->is_active ? 'active' : 'cancelled', 'label' => $customer->is_active ? 'Active' : 'Disabled'])</td>
                            <td class="text-right"><a href="{{ route('admin.customers.show', $customer) }}" class="btn-ghost btn-sm"><i data-lucide="eye" class="h-4 w-4"></i> View</a></td>
                        </tr>
                    @empty
                        @include('admin.partials.empty', ['colspan' => 7, 'icon' => 'users', 'title' => 'No customers found'])
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $customers->links('pagination::tailwind') }}</div>
@endsection
