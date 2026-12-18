@props(['products', 'title', 'eyebrow' => 'From our shop', 'subtitle' => null, 'shopUrl' => null, 'background' => 'bg-white'])
{{-- Shop products linked to the treatment(s) on this page (Admin → Products → "Show on treatment pages"). Renders nothing when none are linked. --}}
@if ($products->isNotEmpty())
<section {{ $attributes->merge(['class' => "section {$background}"]) }}>
    <div class="container-site">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-6 lg:mb-10">
            <x-section-heading :eyebrow="$eyebrow" :title="$title" :subtitle="$subtitle" :center="false" class="!mb-0" />
            <a href="{{ $shopUrl ?: route('shop.index') }}" class="btn-secondary" data-reveal>Visit the shop <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
        </div>
        {{-- Flex-wrap so a short last row is centred rather than left alone on one side. --}}
        <div class="flex flex-wrap justify-center gap-6" data-reveal-stagger>
            @foreach ($products as $product)<div class="grid w-full sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-4.5rem)/4)]"><x-product-card :product="$product" /></div>@endforeach
        </div>
    </div>
</section>
@endif
