@props(['products', 'title', 'eyebrow' => 'From our shop', 'subtitle' => null, 'shopUrl' => null, 'background' => 'bg-white'])
{{-- Shop products linked to the treatment(s) on this page (Admin → Products → "Show on treatment pages"). Renders nothing when none are linked. --}}
@if ($products->isNotEmpty())
<section {{ $attributes->merge(['class' => "section {$background}"]) }}>
    <div class="container-site">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-6 lg:mb-10">
            <x-section-heading :eyebrow="$eyebrow" :title="$title" :subtitle="$subtitle" :center="false" class="!mb-0" />
            <a href="{{ $shopUrl ?: route('shop.index') }}" class="btn-secondary" data-reveal>Visit the shop <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
            @foreach ($products as $product)<x-product-card :product="$product" />@endforeach
        </div>
    </div>
</section>
@endif
