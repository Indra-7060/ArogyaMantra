@extends('admin.layouts.app')

@section('title', 'Product categories')
@section('subtitle', 'Categories appear under the SHOP menu, grouped by collection. Lower sort numbers appear first.')
@section('actions')
    <a href="{{ route('admin.categories.create') }}" class="btn-primary btn-sm"><i data-lucide="plus" class="h-4 w-4"></i> Add category</a>
@endsection

@section('content')
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3 border-b border-beige">
        <div class="flex gap-2">
            <a href="{{ route('admin.categories.index') }}" @class(['-mb-px border-b-2 px-4 py-2 text-sm font-medium', 'border-burgundy-600 text-burgundy-700' => ! $archived, 'border-transparent text-ink-muted hover:text-ink' => $archived])>Active</a>
            <a href="{{ route('admin.categories.index', ['view' => 'archived']) }}" @class(['-mb-px border-b-2 px-4 py-2 text-sm font-medium', 'border-burgundy-600 text-burgundy-700' => $archived, 'border-transparent text-ink-muted hover:text-ink' => ! $archived])>Archived <span class="text-ink-muted">({{ $archivedCount }})</span></a>
        </div>
        <form method="GET" class="mb-2 flex w-full flex-wrap items-center gap-2 sm:w-auto">
            @if ($archived)<input type="hidden" name="view" value="archived">@endif
            <label for="collection" class="sr-only">Collection</label>
            <select id="collection" name="collection" class="form-input w-full py-1.5 text-base sm:text-sm sm:w-auto" onchange="this.form.submit()">
                <option value="">All collections</option>
                @foreach (\App\Models\ProductCategory::COLLECTIONS as $key => $label)
                    <option value="{{ $key }}" @selected(request('collection') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <label for="image-filter" class="sr-only">Image</label>
            <select id="image-filter" name="image" class="form-input w-full py-1.5 text-base sm:text-sm sm:w-auto" onchange="this.form.submit()">
                <option value="">Any image</option>
                @foreach (\App\Http\Controllers\Admin\AdminController::IMAGE_FILTERS as $key => $label)
                    <option value="{{ $key }}" @selected(request('image') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <noscript><button type="submit" class="btn-secondary btn-sm">Filter</button></noscript>
        </form>
    </div>

    @if ($archived)
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead><tr><th>Category</th><th>Collection</th><th class="text-right">Products</th><th>Archived</th><th class="text-right">Actions</th></tr></thead>
                    <tbody class="divide-y divide-beige/60">
                        @forelse ($categories as $category)
                            <tr>
                                <td class="font-medium">{{ $category->name }}<span class="block text-xs text-ink-muted">/{{ $category->slug }}</span></td>
                                <td class="text-ink-soft">{{ \App\Models\ProductCategory::COLLECTIONS[$category->collection] ?? $category->collection }}</td>
                                <td class="text-right">{{ $category->products_count }}</td>
                                <td class="text-ink-soft">{{ $category->deleted_at?->format('d M Y') }}</td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('admin.categories.restore', $category) }}" class="inline">
                                        @csrf
                                        <button class="btn-ghost btn-sm"><i data-lucide="rotate-ccw" class="h-4 w-4"></i> Restore</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            @include('admin.partials.empty', ['colspan' => 5, 'icon' => 'archive', 'title' => 'No archived categories'])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('admin.categories.reorder') }}" class="card overflow-hidden">
            @csrf
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead><tr><th class="w-28">Order</th><th>Category</th><th>Collection</th><th class="text-right">Products</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                    <tbody class="divide-y divide-beige/60">
                        @forelse ($categories as $category)
                            <tr>
                                <td>
                                    <label class="sr-only" for="order-{{ $category->id }}">Sort order for {{ $category->name }}</label>
                                    <input id="order-{{ $category->id }}" type="number" min="0" name="order[{{ $category->id }}]" value="{{ $category->sort_order }}" class="form-input w-20 px-2 py-1.5 text-base sm:text-sm">
                                </td>
                                <td>
                                    <div class="flex min-w-[14rem] items-center gap-3">
                                        <div class="aspect-square w-12 shrink-0 overflow-hidden rounded-lg border border-beige bg-cream">
                                            @if ($category->image_url)
                                                <img src="{{ $category->image_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                                            @else
                                                <span class="flex h-full w-full items-center justify-center text-ink-muted"><i data-lucide="image" class="h-5 w-5"></i></span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.categories.edit', $category) }}" class="font-medium text-ink hover:text-burgundy-700">{{ $category->name }}</a>
                                            <span class="block text-xs text-ink-muted">/{{ $category->slug }}</span>
                                            <span class="mt-1 block">@include('admin.partials.image-status', ['demo' => $category->is_demo_image, 'none' => ! $category->image])</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-ink-soft">{{ \App\Models\ProductCategory::COLLECTIONS[$category->collection] ?? $category->collection }}</td>
                                <td class="text-right whitespace-nowrap">
                                    <a href="{{ route('admin.products.index', ['category' => $category->id]) }}" class="hover:text-burgundy-700">{{ $category->products_count }}</a>
                                    <span class="block text-xs text-ink-muted">{{ $category->published_products_count }} published</span>
                                </td>
                                <td>@include('admin.partials.badge', ['status' => $category->is_active ? 'active' : 'inactive', 'label' => $category->is_active ? 'Active' : 'Hidden'])</td>
                                <td class="text-right whitespace-nowrap">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn-ghost btn-sm"><i data-lucide="pencil" class="h-4 w-4"></i> Edit</a>
                                    <button type="submit" form="archive-category-{{ $category->id }}" class="btn-ghost btn-sm text-ink-muted" title="Archive"><i data-lucide="archive" class="h-4 w-4"></i><span class="sr-only">Archive</span></button>
                                </td>
                            </tr>
                        @empty
                            @include('admin.partials.empty', ['colspan' => 6, 'icon' => 'tag', 'title' => 'No categories yet'])
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($categories->isNotEmpty())
                <div class="flex justify-end border-t border-beige/70 bg-ivory px-4 py-3">
                    <button type="submit" class="btn-secondary btn-sm"><i data-lucide="check" class="h-4 w-4"></i> Save order</button>
                </div>
            @endif
        </form>
        @foreach ($categories as $category)
            <form id="archive-category-{{ $category->id }}" method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Archive this category? It will disappear from the shop menu. You can restore it later.')">
                @csrf @method('DELETE')
            </form>
        @endforeach
    @endif
@endsection
