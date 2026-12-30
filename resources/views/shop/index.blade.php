@extends('layouts.app')
@section('title', $category?->meta_title ?: $title.' — Ayurvedic Products Online')
@section('meta_description', $category?->meta_description ?: ($category?->description ?: "Shop Arogya Mantra Ayurvedic products online — oils, preparations, skin care and hair care from Dr. Maisekar's clinic in Pune."))
@if (request()->hasAny(['q', 'sort', 'min', 'max', 'page']))@section('canonical', url()->current())@endif

@if ($products->isEmpty())@section('noindex', '1')@endif

@section('content')
<x-page-hero eyebrow="Shop" :title="$title" :subtitle="$category?->description ?? 'Ayurvedic oils, preparations, skin care and hair care — prepared by Arogya Mantra.'"
    :breadcrumbs="array_filter(['Shop' => ($collection || $category) ? route('shop.index') : null, ($collection ? \App\Models\ProductCategory::COLLECTIONS[$collection] : null) => ($category ? route('shop.collection', $collection) : null), ($category?->name) => null], fn ($v, $k) => $k !== '', ARRAY_FILTER_USE_BOTH)" />

<section class="section" x-data="{ filters: false }">
    <div class="container-site">
        {{-- Collection tiles (landing view only) --}}
        @if (! $collection && ! $category && ! request()->hasAny(['q', 'min', 'max', 'sort', 'page']))
            @php
                $wigCat = \App\Models\ProductCategory::active()->where('collection', 'wigs-patches')->where('image', '!=', '')->whereNotNull('image')->first();
                $tiles = [
                    ['ayurvedic', 'images/optimized/abhyanga-oil-classic.webp'],
                    ['hair-care', 'images/optimized/hair-oil-batch.webp'],
                    ['skin-care', 'images/demo/skin-natural-care.webp'],
                    ['wigs-patches', $wigCat?->image],
                ];
            @endphp
            <div class="mb-12 grid grid-cols-2 gap-4 {{ count($collections) === 3 ? 'sm:grid-cols-3' : 'lg:grid-cols-4' }}" data-reveal-stagger>
                @foreach (array_filter($tiles, fn (array $tile): bool => isset($collections[$tile[0]])) as [$slug, $img])
                    <a href="{{ route('shop.collection', $slug) }}" class="image-card aspect-[4/3] flex-col justify-end p-4 sm:p-5 {{ $loop->last && $loop->odd ? 'max-sm:col-span-2 max-sm:aspect-[8/3]' : '' }}" data-reveal>
                        @if ($img)<x-picture :src="$img" :alt="\App\Models\ProductCategory::COLLECTIONS[$slug]" sizes="(min-width:1024px) 300px, 46vw" />@else<div class="image-card-media bg-gradient-to-br from-burgundy-700 to-burgundy-900"></div>@endif
                        <h2 class="font-serif text-xl text-white sm:text-2xl">{{ \App\Models\ProductCategory::COLLECTIONS[$slug] }}</h2>
                        <span class="mt-1 inline-flex items-center gap-1 text-xs font-medium tracking-wide text-gold-300 uppercase">Shop now <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i></span>
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Collections --}}
        <div class="mb-8 flex gap-2 overflow-x-auto pb-2">
            <a href="{{ route('shop.index') }}" class="shrink-0 rounded-full px-5 py-2 text-sm transition {{ ! $collection ? 'bg-burgundy-600 text-white' : 'border border-sand bg-white hover:border-burgundy-400' }}">All Products</a>
            @foreach ($collections as $slug => $label)
                <a href="{{ route('shop.collection', $slug) }}" class="shrink-0 rounded-full px-5 py-2 text-sm transition {{ $collection === $slug ? 'bg-burgundy-600 text-white' : 'border border-sand bg-white hover:border-burgundy-400' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="grid gap-10 lg:grid-cols-12">
            {{-- Filters --}}
            <aside class="lg:sticky lg:top-24 lg:col-span-3 lg:max-h-[calc(100vh-7rem)] lg:self-start lg:overflow-y-auto lg:pr-2 [scrollbar-width:thin]">
                <button type="button" class="btn-secondary btn-sm mb-4 w-full lg:hidden" @click="filters = !filters"><i data-lucide="sliders-horizontal" class="h-4 w-4"></i> Filters &amp; categories</button>
                <div class="space-y-8 lg:block" :class="filters ? 'block' : 'hidden'">
                    <form method="GET" action="{{ url()->current() }}" class="space-y-6">
                        <div>
                            <label for="shop-search" class="form-label">Search products</label>
                            <div class="relative">
                                <input id="shop-search" type="search" name="q" value="{{ request('q') }}" placeholder="e.g. hair oil" class="form-input pr-10" @if (request('focus') === 'search') autofocus @endif>
                                <i data-lucide="search" class="pointer-events-none absolute top-1/2 right-3.5 h-4 w-4 -translate-y-1/2 text-ink-muted"></i>
                            </div>
                        </div>
                        <fieldset>
                            <legend class="form-label">Price (₹)</legend>
                            <div class="flex items-center gap-2">
                                <input type="number" name="min" min="0" value="{{ request('min') }}" placeholder="Min" class="form-input" aria-label="Minimum price">
                                <span class="text-ink-muted">–</span>
                                <input type="number" name="max" min="0" value="{{ request('max') }}" placeholder="Max" class="form-input" aria-label="Maximum price">
                            </div>
                        </fieldset>
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        <div class="flex gap-2"><button class="btn-primary btn-sm flex-1">Apply</button>@if (request()->hasAny(['q', 'min', 'max']))<a href="{{ url()->current() }}" class="btn-ghost btn-sm">Clear</a>@endif</div>
                    </form>
                    <div>
                        <h2 class="form-label">Categories</h2>
                        <ul class="space-y-1">
                            @foreach ($categories as $c)
                                <li><a href="{{ route('shop.category', $c) }}" class="flex items-center justify-between rounded-lg px-3 py-2 text-base transition {{ $category?->id === $c->id ? 'bg-burgundy-50 font-medium text-burgundy-700' : 'text-ink-soft hover:bg-cream' }}">{{ $c->name }} <span class="text-xs text-ink-muted">{{ $c->published_count }}</span></a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </aside>

            {{-- Grid --}}
            <div class="lg:col-span-9">
                @if ($banner)
                    <div class="mb-8 grid items-center overflow-hidden rounded-[var(--radius-card)] bg-cream sm:grid-cols-5" data-reveal>
                        <div class="p-6 sm:col-span-3 sm:p-8"><h2 class="font-serif text-2xl">{{ $banner->title }}</h2><p class="mt-2 text-ink-soft">{{ $banner->subtitle }}</p>@if ($banner->button_link)<a href="{{ $banner->button_link }}" class="link-arrow mt-4 text-sm">{{ $banner->button_text }} <i data-lucide="arrow-right" class="h-4 w-4"></i></a>@endif</div>
                        @if ($banner->image_url)<img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="hidden h-full w-full object-cover sm:col-span-2 sm:block" loading="lazy">@endif
                    </div>
                @endif
                <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                    <p class="text-sm text-ink-muted">{{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}@if (request('q')) for “{{ request('q') }}”@endif</p>
                    <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-2">
                        @foreach (request()->only('q', 'min', 'max') as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
                        <label for="sort" class="text-sm text-ink-muted">Sort</label>
                        <select id="sort" name="sort" class="form-input !w-auto !py-2" onchange="this.form.submit()">
                            @foreach (['featured' => 'Featured', 'newest' => 'Newest', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'name' => 'Name'] as $k => $v)
                                <option value="{{ $k }}" @selected(request('sort', 'featured') === $k)>{{ $v }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                @if ($products->isEmpty())
                    <div class="card p-12 text-center"><i data-lucide="search" class="mx-auto h-8 w-8 text-gold-500"></i><p class="mt-4 font-serif text-2xl">No products found</p><p class="mt-2 text-ink-muted">Try a different search or browse all products.</p><a href="{{ route('shop.index') }}" class="btn-primary mt-6">View all products</a></div>
                @else
                    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3" data-reveal-stagger>
                        @foreach ($products as $product)<x-product-card :product="$product" />@endforeach
                    </div>
                    {{ $products->links() }}
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
