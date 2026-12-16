@extends('admin.layouts.app')

@section('title', 'Products')
@section('subtitle', 'Manage the shop catalogue. Archived products are hidden from the shop but kept for order history.')
@section('actions')
    <a href="{{ route('admin.products.create') }}" class="btn-primary btn-sm"><i data-lucide="plus" class="h-4 w-4"></i> Add product</a>
@endsection

@section('content')
    <div class="mb-4 flex flex-wrap gap-2 border-b border-beige">
        <a href="{{ route('admin.products.index') }}" @class(['-mb-px border-b-2 px-4 py-2 text-sm font-medium', 'border-burgundy-600 text-burgundy-700' => ! $archived, 'border-transparent text-ink-muted hover:text-ink' => $archived])>Active</a>
        <a href="{{ route('admin.products.index', ['view' => 'archived']) }}" @class(['-mb-px border-b-2 px-4 py-2 text-sm font-medium', 'border-burgundy-600 text-burgundy-700' => $archived, 'border-transparent text-ink-muted hover:text-ink' => ! $archived])>Archived <span class="text-ink-muted">({{ $archivedCount }})</span></a>
    </div>

    <form method="GET" class="card mb-5 grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end xl:grid-cols-7">
        @if ($archived)<input type="hidden" name="view" value="archived">@endif
        @include('admin.partials.field', ['name' => 'q', 'label' => 'Search', 'value' => request('q'), 'placeholder' => 'Name or SKU', 'class' => 'lg:col-span-2'])
        @include('admin.partials.field', ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'value' => request('category'), 'placeholder' => 'All categories', 'options' => $categories->mapWithKeys(fn ($c) => [$c->id => $c->name.($c->deleted_at ? ' (archived)' : '')])])
        @unless ($archived)
            @include('admin.partials.field', ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'value' => request('status'), 'placeholder' => 'Any status', 'options' => ['draft' => 'Draft', 'published' => 'Published']])
        @endunless
        @include('admin.partials.field', ['name' => 'stock', 'label' => 'Stock', 'type' => 'select', 'value' => request('stock'), 'placeholder' => 'Any stock', 'options' => ['low' => 'Low (≤ '.$low.')', 'out' => 'Out of stock']])
        @include('admin.partials.field', ['name' => 'sample', 'label' => 'Data', 'type' => 'select', 'value' => request('sample'), 'placeholder' => 'All', 'options' => ['1' => 'Sample only', '0' => 'Real only']])
        @include('admin.partials.field', ['name' => 'image', 'label' => 'Image', 'type' => 'select', 'value' => request('image'), 'placeholder' => 'Any image', 'options' => ['demo' => 'Has demo images', 'client' => 'Client photos only', 'none' => 'No photos']])
        <div class="sm:col-span-2 lg:col-span-4 xl:col-span-7">@include('admin.partials.filter-bar', ['reset' => route('admin.products.index', $archived ? ['view' => 'archived'] : [])])</div>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr><th>Product</th><th>Category</th><th class="text-right">Price</th><th class="text-right">Stock</th><th>Status</th><th class="text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-beige/60">
                    @forelse ($products as $product)
                        @php
                            $hasVariants = $product->variants->isNotEmpty();
                            $stock = $hasVariants ? $product->variants->sum('stock_quantity') : $product->stock_quantity;
                            $isLow = $product->manage_stock && ($hasVariants ? $product->variants->contains(fn ($v) => $v->is_active && $v->stock_quantity <= $low) : $stock <= $low);
                            $primary = $product->images->first();
                            $demoCount = $product->images->where('is_demo_image', true)->count();
                        @endphp
                        <tr>
                            <td class="min-w-[16rem]">
                                <div class="flex items-start gap-3">
                                    <div class="aspect-square w-16 shrink-0 overflow-hidden rounded-xl border border-beige bg-cream">
                                        @if ($primary)
                                            <img src="{{ media_url($primary->path) }}" alt="" class="h-full w-full object-cover" loading="lazy">
                                        @else
                                            <span class="flex h-full w-full items-center justify-center text-ink-muted" title="No photos yet"><i data-lucide="image" class="h-6 w-6"></i></span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        @if ($archived)
                                            <span class="font-medium text-ink">{{ $product->name }}</span>
                                        @else
                                            <a href="{{ route('admin.products.edit', $product) }}" class="font-medium text-ink hover:text-burgundy-700">{{ $product->name }}</a>
                                        @endif
                                        <span class="block text-xs text-ink-muted">SKU {{ $product->sku }}@if ($hasVariants) · {{ $product->variants->count() }} variants @endif</span>
                                        <div class="mt-1 flex flex-wrap gap-1">
                                            @include('admin.partials.image-status', ['demo' => $primary?->is_demo_image, 'none' => ! $primary])
                                            @if ($primary && ! $primary->is_demo_image && $demoCount)
                                                <span class="badge bg-amber-50 text-amber-800" title="Other photos of this product are demo images">+{{ $demoCount }} demo</span>
                                            @endif
                                            @if ($product->is_featured)<span class="badge bg-gold-300/40 text-gold-600"><i data-lucide="star" class="h-3 w-3"></i> Featured</span>@endif
                                            @if ($product->is_sample)<span class="badge-sample">Sample</span>@endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-ink-soft">{{ $product->category?->name ?? '—' }}</td>
                            <td class="text-right whitespace-nowrap">
                                @if ($product->is_on_sale)
                                    <span class="font-medium">{{ money($product->sale_price) }}</span>
                                    <span class="block text-xs text-ink-muted line-through">{{ money($product->price) }}</span>
                                @else
                                    <span class="font-medium">{{ money($product->price) }}</span>
                                @endif
                            </td>
                            <td class="text-right whitespace-nowrap">
                                @if (! $product->manage_stock)
                                    <span class="text-ink-muted">Not tracked</span>
                                @else
                                    <span @class(['font-medium', 'text-burgundy-700' => $isLow])>{{ $stock }}</span>
                                    @if ($isLow)<span class="block text-xs text-burgundy-600">Low stock</span>@endif
                                @endif
                                @if ($product->availability !== 'in_stock')
                                    <span class="block text-xs text-ink-muted">{{ \App\Models\Product::AVAILABILITY[$product->availability] ?? $product->availability }}</span>
                                @endif
                            </td>
                            <td>@include('admin.partials.badge', ['status' => $product->status, 'label' => \App\Models\Product::STATUSES[$product->status] ?? $product->status])</td>
                            <td class="text-right whitespace-nowrap">
                                @if ($archived)
                                    <form method="POST" action="{{ route('admin.products.restore', $product) }}" class="inline">
                                        @csrf
                                        <button class="btn-ghost btn-sm"><i data-lucide="rotate-ccw" class="h-4 w-4"></i> Restore</button>
                                    </form>
                                @else
                                    @if ($product->status === 'published')
                                        <a href="{{ route('shop.product', $product) }}" target="_blank" rel="noopener" class="btn-ghost btn-sm" title="View in shop"><i data-lucide="eye" class="h-4 w-4"></i><span class="sr-only">View</span></a>
                                    @endif
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-ghost btn-sm"><i data-lucide="pencil" class="h-4 w-4"></i> Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Archive this product? It will be hidden from the shop. You can restore it later.')">
                                        @csrf @method('DELETE')
                                        <button class="btn-ghost btn-sm text-ink-muted" title="Archive"><i data-lucide="archive" class="h-4 w-4"></i><span class="sr-only">Archive</span></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        @include('admin.partials.empty', ['colspan' => 6, 'icon' => 'package', 'title' => $archived ? 'No archived products' : 'No products found', 'text' => request()->hasAny(['q', 'category', 'status', 'stock', 'sample', 'image']) ? 'Try clearing the filters.' : null])
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $products->links('pagination::tailwind') }}</div>
@endsection
