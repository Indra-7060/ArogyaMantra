@props(['product', 'saveButton' => true])
@php $hasVariants = $product->relationLoaded('activeVariants') ? $product->activeVariants->isNotEmpty() : $product->activeVariants()->exists(); @endphp
<article class="card group flex flex-col overflow-hidden transition duration-500 ease-out hover:-translate-y-1 hover:shadow-lift" data-reveal>
    @php
        $primary = $product->images->first();
        $second = $product->images->skip(1)->first();
    @endphp
    <div class="relative">
        <a href="{{ route('shop.product', $product) }}" class="relative -mx-px -mt-px block aspect-[4/5] overflow-hidden rounded-t-[var(--radius-card)] bg-cream" tabindex="-1" aria-hidden="true">
            @if ($primary)
                <x-picture :src="$primary->path" :alt="$product->primary_image_alt" sizes="(min-width:1024px) 300px, (min-width:640px) 45vw, 90vw" class="transition duration-700 ease-out group-hover:scale-105 {{ $second ? 'group-hover:opacity-0' : '' }}" />
                @if ($second)
                    <x-picture :src="$second->path" alt="" sizes="(min-width:1024px) 300px, (min-width:640px) 45vw, 90vw" class="absolute inset-0 opacity-0 transition duration-700 ease-out group-hover:scale-105 group-hover:opacity-100" />
                @endif
                @if ($primary->is_demo_image)<x-demo-chip label="Demo image" class="!right-2 !bottom-2 !px-2" />@endif
            @else
                <x-image-placeholder :label="$product->name" />
            @endif
        </a>
        <div class="pointer-events-none absolute top-3 left-3 flex flex-col gap-1.5">
            @if ($product->is_on_sale)<span class="badge bg-burgundy-600 text-white">Sale</span>@endif
            @if (! $product->is_in_stock)<span class="badge bg-ink/80 text-white">Out of stock</span>@endif
            @if ($product->availability === 'on_request')<span class="badge bg-leaf-600 text-white">On request</span>@endif
        </div>
        @if ($saveButton)
        <button type="button" onclick="wishlistToggle(this, @js($product->slug))" class="absolute top-3 right-3 rounded-full bg-white/90 p-2 text-ink-soft shadow-soft backdrop-blur transition hover:scale-110 hover:text-burgundy-600 data-[active=1]:text-burgundy-600 sm:opacity-0 sm:group-hover:opacity-100 sm:focus:opacity-100" aria-label="Save {{ $product->name }} to wishlist">
            <i data-lucide="heart" class="h-4 w-4"></i>
        </button>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs font-medium tracking-[0.14em] text-gold-600 uppercase">{{ $product->category?->name }}</p>
        <h3 class="mt-1.5 line-clamp-2 min-h-[3.45rem] font-serif text-xl leading-snug" title="{{ $product->name }}"><a href="{{ route('shop.product', $product) }}" class="hover:text-burgundy-700">{{ $product->name }}</a></h3>
        <div class="mt-3 flex items-baseline gap-2">
            <span class="text-lg font-semibold text-burgundy-700">{{ money($product->effective_price) }}</span>
            @if ($product->is_on_sale)<span class="text-sm text-ink-muted line-through">{{ money($product->price) }}</span>@endif
            @if ($product->is_sample)<span class="badge-sample ml-auto" title="Temporary demonstration price">Sample price</span>@endif
        </div>
        <div class="mt-auto pt-5">
            @if ($product->availability === 'on_request')
                <a href="{{ route('shop.product', $product) }}" class="btn-secondary btn-sm w-full">Enquire</a>
            @elseif ($hasVariants)
                <a href="{{ route('shop.product', $product) }}" class="btn-secondary btn-sm w-full">Choose options</a>
            @elseif ($product->is_in_stock)
                <button type="button" class="btn-primary btn-sm w-full" x-data="{ busy: false, done: false }" :disabled="busy"
                        @click="busy = true; done = await $store.cart.add({{ $product->id }}, 1); busy = false; if (done) setTimeout(() => done = false, 1500)">
                    <span x-show="!done" class="flex items-center gap-2"><i data-lucide="shopping-bag" class="h-4 w-4"></i> <span x-text="busy ? 'Adding…' : 'Add to cart'">Add to cart</span></span>
                    <span x-cloak x-show="done" class="flex items-center gap-2"><i data-lucide="check" class="h-4 w-4"></i> Added</span>
                </button>
            @else
                <button type="button" disabled class="btn-secondary btn-sm w-full">Out of stock</button>
            @endif
        </div>
    </div>
</article>
