@extends('admin.layouts.app')

@section('title', 'Inventory')
@section('subtitle', 'Current stock for every tracked product and variant. Every change is recorded in the movement log below.')

@section('content')
    <form method="GET" class="card mb-5 flex flex-wrap items-end gap-3 p-4">
        @include('admin.partials.field', ['name' => 'q', 'label' => 'Search', 'value' => request('q'), 'placeholder' => 'Product, variant or SKU', 'class' => 'min-w-[14rem] flex-1'])
        @include('admin.partials.field', ['name' => 'stock', 'label' => 'Stock', 'type' => 'select', 'value' => request('stock'), 'placeholder' => 'All items', 'options' => ['low' => 'Low stock (≤ '.$low.')'], 'class' => 'w-48'])
        @include('admin.partials.filter-bar', ['reset' => route('admin.inventory.index')])
    </form>

    @php $reasonOptions = \App\Http\Controllers\Admin\InventoryController::REASONS; @endphp
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Item</th><th>SKU</th><th class="text-right">In stock</th><th class="min-w-[30rem]">Quick adjust</th></tr></thead>
                <tbody class="divide-y divide-beige/60">
                    @forelse ($products as $product)
                        @php
                            $lines = $product->variants->isNotEmpty()
                                ? $product->variants->map(fn ($v) => ['label' => $product->name, 'sub' => $v->name.($v->is_active ? '' : ' (inactive)'), 'sku' => $v->sku, 'stock' => $v->stock_quantity, 'variant' => $v->id])
                                : collect([['label' => $product->name, 'sub' => $product->category?->name, 'sku' => $product->sku, 'stock' => $product->stock_quantity, 'variant' => null]]);
                        @endphp
                        @foreach ($lines as $line)
                            <tr @class(['bg-burgundy-50/60' => $line['stock'] <= $low])>
                                <td class="min-w-[14rem]">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="font-medium text-ink hover:text-burgundy-700">{{ $line['label'] }}</a>
                                    @if ($line['sub'])<span class="block text-xs text-ink-muted">{{ $line['sub'] }}</span>@endif
                                </td>
                                <td class="text-xs whitespace-nowrap text-ink-soft">{{ $line['sku'] }}</td>
                                <td class="text-right whitespace-nowrap">
                                    <span @class(['font-serif text-xl font-semibold', 'text-burgundy-700' => $line['stock'] <= $low])>{{ $line['stock'] }}</span>
                                    @if ($line['stock'] <= 0)
                                        <span class="block">@include('admin.partials.badge', ['status' => 'out_of_stock', 'label' => 'Out of stock'])</span>
                                    @elseif ($line['stock'] <= $low)
                                        <span class="block">@include('admin.partials.badge', ['status' => 'low', 'label' => 'Low'])</span>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.inventory.adjust') }}" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        @if ($line['variant'])<input type="hidden" name="variant_id" value="{{ $line['variant'] }}">@endif
                                        <label class="sr-only" for="chg-{{ $product->id }}-{{ $line['variant'] }}">Change</label>
                                        <input id="chg-{{ $product->id }}-{{ $line['variant'] }}" type="number" name="change" step="1" required placeholder="+/-" class="form-input w-20 px-2 py-1.5 text-base sm:text-sm" title="Positive to add, negative to remove">
                                        <label class="sr-only" for="rsn-{{ $product->id }}-{{ $line['variant'] }}">Reason</label>
                                        <select id="rsn-{{ $product->id }}-{{ $line['variant'] }}" name="reason" class="form-input w-auto px-2 py-1.5 text-base sm:text-sm" required>
                                            @foreach ($reasonOptions as $key => $label)
                                                <option value="{{ $key }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <label class="sr-only" for="note-{{ $product->id }}-{{ $line['variant'] }}">Note</label>
                                        <input id="note-{{ $product->id }}-{{ $line['variant'] }}" type="text" name="note" maxlength="255" placeholder="Note (optional)" class="form-input min-w-0 flex-1 px-2 py-1.5 text-base sm:text-sm">
                                        <button type="submit" class="btn-secondary btn-sm px-3 py-1.5"><i data-lucide="check" class="h-4 w-4"></i> Apply</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        @include('admin.partials.empty', ['colspan' => 4, 'icon' => 'boxes', 'title' => 'No tracked products found'])
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $products->links('pagination::tailwind') }}</div>

    <section class="mt-10">
        <div class="mb-3 flex flex-wrap items-end justify-between gap-2">
            <h2 class="text-2xl">Stock movement log</h2>
            @if (request('product'))<a href="{{ route('admin.inventory.index') }}" class="text-sm text-burgundy-700 hover:underline">Show all products</a>@endif
        </div>
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead><tr><th>Date</th><th>Item</th><th class="text-right">Change</th><th class="text-right">Balance</th><th>Reason</th><th>Reference / note</th><th>By</th></tr></thead>
                    <tbody class="divide-y divide-beige/60">
                        @forelse ($movements as $m)
                            <tr>
                                <td class="whitespace-nowrap text-ink-soft">{{ $m->created_at->format('d M Y, h:i a') }}</td>
                                <td><a href="{{ route('admin.inventory.index', ['product' => $m->product_id]) }}" class="hover:text-burgundy-700">{{ $m->product?->name ?? 'Deleted product' }}</a>
                                    @if ($m->variant)<span class="block text-xs text-ink-muted">{{ $m->variant->name }}</span>@endif</td>
                                <td @class(['text-right font-medium whitespace-nowrap', 'text-leaf-700' => $m->change > 0, 'text-burgundy-700' => $m->change < 0])>{{ $m->change > 0 ? '+' : '' }}{{ $m->change }}</td>
                                <td class="text-right">{{ $m->balance_after }}</td>
                                <td class="whitespace-nowrap">{{ \App\Http\Controllers\Admin\InventoryController::ALL_REASONS[$m->reason] ?? \Illuminate\Support\Str::headline($m->reason) }}</td>
                                <td class="text-ink-soft">
                                    @if (in_array($m->reason, ['order', 'cancellation']) && $m->reference && auth()->user()->canAccess('orders'))
                                        <a href="{{ route('admin.orders.show', $m->reference) }}" class="text-burgundy-700 hover:underline">{{ $m->reference }}</a>
                                    @else
                                        {{ $m->reference ?? '—' }}
                                    @endif
                                </td>
                                <td class="whitespace-nowrap text-ink-soft">{{ $m->user?->name ?? ($m->reason === 'order' ? 'Customer' : 'System') }}</td>
                            </tr>
                        @empty
                            @include('admin.partials.empty', ['colspan' => 7, 'icon' => 'clipboard-list', 'title' => 'No stock movements yet'])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-5">{{ $movements->links('pagination::tailwind') }}</div>
    </section>
@endsection
