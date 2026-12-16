@extends('admin.layouts.app')

@section('title', 'Coupons')
@section('subtitle', 'Discount codes customers can apply in the cart.')
@section('actions')
    <a href="{{ route('admin.coupons.create') }}" class="btn-primary btn-sm"><i data-lucide="plus" class="h-4 w-4"></i> Add coupon</a>
@endsection

@section('content')
    <form method="GET" class="card mb-5 flex flex-wrap items-end gap-3 p-4">
        @include('admin.partials.field', ['name' => 'q', 'label' => 'Search code', 'value' => request('q'), 'class' => 'min-w-[12rem] flex-1'])
        @include('admin.partials.field', ['name' => 'sample', 'label' => 'Data', 'type' => 'select', 'value' => request('sample'), 'placeholder' => 'All', 'options' => ['1' => 'Sample only'], 'class' => 'w-40'])
        @include('admin.partials.filter-bar', ['reset' => route('admin.coupons.index')])
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Code</th><th>Discount</th><th>Minimum</th><th>Usage</th><th>Valid</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-beige/60">
                    @forelse ($coupons as $coupon)
                        @php
                            $expired = $coupon->ends_at && $coupon->ends_at->isPast();
                            $state = ! $coupon->is_active ? ['inactive', 'Inactive'] : ($expired ? ['cancelled', 'Expired'] : ($coupon->starts_at?->isFuture() ? ['pending', 'Scheduled'] : ['active', 'Active']));
                        @endphp
                        <tr>
                            <td class="whitespace-nowrap"><a href="{{ route('admin.coupons.edit', $coupon) }}" class="font-mono font-semibold tracking-wide text-ink hover:text-burgundy-700">{{ $coupon->code }}</a>
                                @if ($coupon->is_sample)<span class="badge-sample ml-1">Sample</span>@endif</td>
                            <td class="whitespace-nowrap">{{ $coupon->type === 'percent' ? rtrim(rtrim(number_format((float) $coupon->value, 2), '0'), '.').'%' : money($coupon->value) }}</td>
                            <td class="whitespace-nowrap text-ink-soft">{{ (float) $coupon->min_subtotal > 0 ? money($coupon->min_subtotal) : '—' }}</td>
                            <td class="whitespace-nowrap">{{ $coupon->used_count }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</td>
                            <td class="text-xs whitespace-nowrap text-ink-soft">{{ $coupon->starts_at?->format('d M Y') ?? 'Any time' }} → {{ $coupon->ends_at?->format('d M Y') ?? 'no end' }}</td>
                            <td>@include('admin.partials.badge', ['status' => $state[0], 'label' => $state[1]])</td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn-ghost btn-sm"><i data-lucide="pencil" class="h-4 w-4"></i> Edit</a>
                                <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" class="inline" onsubmit="return confirm('Delete this coupon permanently?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-ghost btn-sm text-ink-muted" title="Delete"><i data-lucide="trash-2" class="h-4 w-4"></i><span class="sr-only">Delete</span></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        @include('admin.partials.empty', ['colspan' => 7, 'icon' => 'gift', 'title' => 'No coupons yet'])
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $coupons->links('pagination::tailwind') }}</div>
@endsection
