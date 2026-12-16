@extends('layouts.app')
@section('title', $product->meta_title ? \Illuminate\Support\Str::before($product->meta_title, ' |') : $product->name)
@section('meta_description', $product->meta_description ?: $product->short_description)
@section('og_type', 'product')
@if ($product->primary_image_url)@section('og_image', $product->primary_image_url)@endif

@php
    $variants = $product->activeVariants;
    $variantData = $variants->map(fn ($v) => ['id' => $v->id, 'name' => $v->name, 'price' => money($v->effective_price), 'regular' => $v->effective_price < $v->regular_price ? money($v->regular_price) : null, 'stock' => $product->manage_stock ? $v->stock_quantity : 999])->values();
    $images = $product->images;
@endphp

@push('head')
<script type="application/ld+json">{!! json_encode(array_filter([
    '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $product->name, 'sku' => $product->sku,
    'description' => strip_tags($product->short_description ?? ''), 'image' => $images->map(fn ($i) => $i->url)->values()->all() ?: null,
    'brand' => ['@type' => 'Brand', 'name' => 'Arogya Mantra'], 'category' => $product->category?->name,
    'offers' => ['@type' => 'Offer', 'priceCurrency' => 'INR', 'price' => number_format($product->effective_price, 2, '.', ''), 'url' => route('shop.product', $product),
        'availability' => $product->is_in_stock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'],
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
<section class="py-10 lg:py-14">
    <div class="container-site">
        <nav aria-label="Breadcrumb" class="mb-8 text-sm text-ink-muted">
            <ol class="flex flex-wrap items-center gap-1.5">
                <li><a href="{{ route('home') }}" class="hover:text-burgundy-600">Home</a></li><li><i data-lucide="chevron-right" class="h-3.5 w-3.5"></i></li>
                <li><a href="{{ route('shop.index') }}" class="hover:text-burgundy-600">Shop</a></li><li><i data-lucide="chevron-right" class="h-3.5 w-3.5"></i></li>
                <li><a href="{{ route('shop.category', $product->category) }}" class="hover:text-burgundy-600">{{ $product->category->name }}</a></li><li><i data-lucide="chevron-right" class="h-3.5 w-3.5"></i></li>
                <li class="text-ink-soft" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="grid gap-10 md:grid-cols-2 md:gap-8 lg:gap-16">
            {{-- Gallery --}}
            <div x-data="{ active: 0, zoom: false }" class="animate-fade-in">
                <div class="photo-edge aspect-[4/5] overflow-hidden rounded-[var(--radius-card)] bg-cream" @mouseenter="zoom = true" @mouseleave="zoom = false">
                    @forelse ($images as $i => $img)
                        <img x-show="active === {{ $i }}" @if ($i > 0) x-cloak @endif src="{{ $img->url }}" @if (media_srcset($img->path)) srcset="{{ media_srcset($img->path) }}" sizes="(min-width:1024px) 600px, (min-width:768px) 48vw, 95vw" @endif
                             alt="{{ $img->alt ?: $product->name }}" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-out" :class="zoom && 'scale-105'" @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                    @empty
                        <x-image-placeholder :label="$product->name" />
                    @endforelse
                    @if ($product->is_on_sale)<span class="badge absolute top-4 left-4 bg-burgundy-600 text-white">Sale</span>@endif
                    @foreach ($images as $i => $img)
                        @if ($img->is_demo_image)<span x-show="active === {{ $i }}" @if ($i > 0) x-cloak @endif class="pointer-events-none absolute right-4 bottom-4 rounded-full bg-ink/55 px-3 py-1 text-base font-medium tracking-[0.14em] text-white uppercase backdrop-blur-sm">Demo image — not the actual product</span>@endif
                    @endforeach
                    @if ($images->count() > 1)
                        <button type="button" @click="active = (active - 1 + {{ $images->count() }}) % {{ $images->count() }}" class="absolute top-1/2 left-3 -translate-y-1/2 rounded-full bg-white/85 p-2 text-ink shadow-soft backdrop-blur transition hover:bg-white" aria-label="Previous image"><i data-lucide="chevron-left" class="h-5 w-5"></i></button>
                        <button type="button" @click="active = (active + 1) % {{ $images->count() }}" class="absolute top-1/2 right-3 -translate-y-1/2 rounded-full bg-white/85 p-2 text-ink shadow-soft backdrop-blur transition hover:bg-white" aria-label="Next image"><i data-lucide="chevron-right" class="h-5 w-5"></i></button>
                    @endif
                </div>
                @if ($images->count() > 1)
                    <div class="mt-4 grid grid-cols-5 gap-3">
                        @foreach ($images as $i => $img)
                            <button type="button" @click="active = {{ $i }}" class="photo-edge aspect-square overflow-hidden rounded-xl transition" :class="active === {{ $i }} ? 'ring-2 ring-burgundy-600 ring-offset-2 ring-offset-ivory' : 'opacity-70 hover:opacity-100'" aria-label="Show image {{ $i + 1 }}">
                                <img src="{{ media_url(str_replace('.webp', '-sm.webp', $img->path)) }}" onerror="this.src='{{ $img->url }}'" alt="" class="h-full w-full object-cover" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Details --}}
            <div class="animate-fade-up" x-data="{
                    qty: 1, variant: {{ $variants->isNotEmpty() ? 'null' : 'null' }}, variants: @js($variantData), busy: false, added: false,
                    get selected() { return this.variants.find(v => v.id === this.variant) },
                    get max() { return this.selected ? this.selected.stock : {{ $product->manage_stock ? (int) $product->stock_quantity : 999 }} },
                    async add() {
                        if (this.variants.length && !this.variant) { $store.cart.notify('Please choose an option.', 'error'); return; }
                        this.busy = true; this.added = await $store.cart.add({{ $product->id }}, this.qty, this.variant); this.busy = false;
                        if (this.added) setTimeout(() => this.added = false, 1800);
                    }
                }">
                <p class="text-sm font-medium tracking-[0.16em] text-gold-600 uppercase">{{ $product->category->name }}</p>
                <h1 class="mt-2 text-4xl sm:text-5xl">{{ $product->name }}</h1>
                <div class="mt-5 flex flex-wrap items-baseline gap-3">
                    <span class="text-3xl font-semibold text-burgundy-700" x-text="selected ? selected.price : @js(money($product->effective_price))">{{ money($product->effective_price) }}</span>
                    @if ($product->is_on_sale)<span class="text-lg text-ink-muted line-through">{{ money($product->price) }}</span>@endif
                    <span class="text-sm text-ink-muted">incl. of all taxes</span>
                    @if ($product->is_sample)<span class="badge-sample" title="Prices and details are placeholders until confirmed by the clinic">Sample price — to be confirmed</span>@endif
                </div>
                <p class="mt-4 flex items-center gap-2 text-sm font-medium">
                    @if ($product->availability === 'on_request')
                        <span class="h-2 w-2 rounded-full bg-leaf-500"></span><span class="text-leaf-700">Available on request</span>
                    @elseif ($product->is_in_stock)
                        <span class="h-2 w-2 rounded-full bg-leaf-500"></span><span class="text-leaf-700">In stock</span>
                    @else
                        <span class="h-2 w-2 rounded-full bg-burgundy-500"></span><span class="text-burgundy-700">Out of stock</span>
                    @endif
                </p>
                <p class="mt-5 text-lg text-ink-soft">{{ $product->short_description }}</p>

                @if ($variants->isNotEmpty())
                    <fieldset class="mt-8">
                        <legend class="form-label">Choose option</legend>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="v in variants" :key="v.id">
                                <button type="button" @click="variant = v.id; qty = 1" :disabled="v.stock < 1"
                                        class="rounded-full border px-5 py-2.5 text-sm transition disabled:cursor-not-allowed disabled:line-through disabled:opacity-40"
                                        :class="variant === v.id ? 'border-burgundy-600 bg-burgundy-600 text-white' : 'border-sand bg-white hover:border-burgundy-400'" x-text="v.name"></button>
                            </template>
                        </div>
                    </fieldset>
                @endif

                @if ($product->availability === 'on_request')
                    <div class="mt-8 rounded-2xl border border-leaf-200 bg-leaf-50 p-5 text-leaf-800">
                        <p class="font-medium">Available on request</p>
                        <p class="mt-1 text-sm">This item is chosen and fitted after a consultation with our hair experts.</p>
                    </div>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('hair-regain.index') }}#wig-enquiry" class="btn-primary"><i data-lucide="send" class="h-4 w-4"></i> Send an enquiry</a>
                        @if (whatsapp_link())<a href="{{ whatsapp_link('Hello, I am interested in '.$product->name) }}" target="_blank" rel="noopener" class="btn-secondary"><i data-lucide="message-circle" class="h-4 w-4"></i> WhatsApp</a>@endif
                    </div>
                @elseif (! $product->is_in_stock)
                    <p class="mt-8 rounded-2xl bg-cream p-5 font-medium text-ink-soft">Currently out of stock.</p>
                @else
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <div class="flex items-center rounded-full border border-sand bg-white">
                            <button type="button" class="p-3.5 hover:text-burgundy-600" @click="qty = Math.max(1, qty - 1)" aria-label="Decrease quantity"><i data-lucide="minus" class="h-4 w-4"></i></button>
                            <input type="number" x-model.number="qty" min="1" :max="max" class="w-12 border-0 bg-transparent text-center focus:ring-0" aria-label="Quantity">
                            <button type="button" class="p-3.5 hover:text-burgundy-600" @click="qty = Math.min(max, qty + 1)" aria-label="Increase quantity"><i data-lucide="plus" class="h-4 w-4"></i></button>
                        </div>
                        <button type="button" class="btn-primary flex-1 whitespace-nowrap sm:flex-none" @click="add()" :disabled="busy">
                            <span x-show="!added" class="flex items-center gap-2"><i data-lucide="shopping-bag" class="h-4 w-4"></i> <span x-text="busy ? 'Adding…' : 'Add to cart'">Add to cart</span></span>
                            <span x-cloak x-show="added" class="flex items-center gap-2"><i data-lucide="check" class="h-4 w-4"></i> Added to cart</span>
                        </button>
                        <form method="POST" action="{{ route('cart.buy-now') }}" class="flex-1 sm:flex-none" @submit="if (variants.length && !variant) { $event.preventDefault(); $store.cart.notify('Please choose an option.', 'error'); }">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" :value="qty">
                            <input type="hidden" name="variant_id" :value="variant">
                            <button class="btn-green w-full whitespace-nowrap">Buy now</button>
                        </form>
                        @auth
                            <button type="button" class="group rounded-full border border-sand bg-white p-3.5 transition hover:border-burgundy-400" data-active="{{ $inWishlist ? '1' : '0' }}" onclick="wishlistToggle(this, @js($product->slug))" aria-label="Toggle wishlist">
                                <i data-lucide="heart" class="h-5 w-5 text-burgundy-600 group-data-[active=1]:fill-burgundy-600"></i>
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full border border-sand bg-white p-3.5 hover:border-burgundy-400" aria-label="Sign in to save to wishlist"><i data-lucide="heart" class="h-5 w-5 text-burgundy-600"></i></a>
                        @endauth
                    </div>
                    @if ($product->manage_stock)<p class="mt-3 text-sm text-ink-muted" x-show="max < 10 && max > 0" x-cloak>Only <span x-text="max"></span> left in stock.</p>@endif
                    @error('quantity')<p class="form-error">{{ $message }}</p>@enderror
                    @error('variant')<p class="form-error">{{ $message }}</p>@enderror
                @endif

                <ul class="mt-8 grid gap-3 border-y border-beige py-6 text-sm text-ink-soft sm:grid-cols-3">
                    @if ($product->category?->collection === 'wigs-patches')
                        <li class="flex items-center gap-2"><i data-lucide="users" class="h-4 w-4 text-leaf-600"></i> Fitted after consultation</li>
                    @else
                        <li class="flex items-center gap-2"><i data-lucide="leaf" class="h-4 w-4 text-leaf-600"></i> Prepared by Arogya Mantra</li>
                    @endif
                    <li class="flex items-center gap-2"><i data-lucide="truck" class="h-4 w-4 text-leaf-600"></i> Cash on Delivery</li>
                    <li class="flex items-center gap-2"><i data-lucide="shield-check" class="h-4 w-4 text-leaf-600"></i> Secure checkout</li>
                </ul>

                <div class="mt-6 divide-y divide-beige" x-data="{ tab: 'desc' }">
                    @foreach (array_filter(['desc' => ['Description', $product->description], 'ing' => ['Ingredients', $product->ingredients]], fn ($t) => filled($t[1])) as $key => [$label, $body])
                        <div>
                            <button type="button" @click="tab = tab === '{{ $key }}' ? null : '{{ $key }}'" class="flex w-full items-center justify-between py-4 text-left font-medium" :aria-expanded="tab === '{{ $key }}'">{{ $label }} <i data-lucide="chevron-down" class="h-4 w-4 transition-transform" :class="tab === '{{ $key }}' && 'rotate-180'"></i></button>
                            <div x-show="tab === '{{ $key }}'" x-collapse><div class="prose-am pb-5">{{ rich_text($body) }}</div></div>
                        </div>
                    @endforeach
                    @if ($product->specifications)
                        <div class="py-4"><p class="font-medium">Specifications</p><dl class="mt-3 grid grid-cols-2 gap-2 text-sm">@foreach ($product->specifications as $k => $v)<dt class="text-ink-muted">{{ $k }}</dt><dd>{{ $v }}</dd>@endforeach</dl></div>
                    @endif
                    <p class="pt-4 text-xs text-ink-muted">SKU: {{ $product->sku }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($related->isNotEmpty())
<section class="bg-white py-10 lg:py-14">
    <div class="container-site">
        <x-section-heading eyebrow="You may also like" title="Related products" />
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>@foreach ($related as $r){{-- An odd last card would sit alone in the 2-column tablet row, so it is hidden there only. --}}<div class="grid {{ $loop->last && $loop->count % 2 === 1 && $loop->count > 1 ? 'sm:max-lg:hidden' : '' }}"><x-product-card :product="$r" /></div>@endforeach</div>
    </div>
</section>
@endif
@endsection
