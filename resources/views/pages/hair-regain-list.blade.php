@extends('layouts.app')
@section('title', $title.' in Pune — Hair Regain Clinic')
@section('meta_description', $intro)

@php
    $heroKey = 'hair_regain.solution.'.(['hair-wigs' => 'natural_wigs', 'hair-patches' => 'mens_patches', 'hair-bonding' => 'replacement', 'hair-extensions' => 'extensions', 'hair-loss-treatments' => 'restoration'][$page] ?? 'natural_wigs');
@endphp
@section('content')
<x-page-hero eyebrow="Hair Regain" :title="$title" :subtitle="$intro" :bg="content($heroKey) ?: content('hair_regain.hero_image')" :breadcrumbs="['Hair Regain' => route('hair-regain.index'), $title => null]">
    <a href="#wig-enquiry" class="btn-gold"><i data-lucide="send" class="h-4 w-4"></i> Send an enquiry</a>
    <a href="{{ route('hair-regain.index') }}#solutions" class="btn-outline-light">All solutions</a>
</x-page-hero>
<section class="section">
    <div class="container-site">
        <div class="mb-10 flex flex-wrap gap-2">
            @foreach (['hair-loss-treatments' => 'Hair Loss', 'hair-wigs' => 'Hair Wigs', 'hair-patches' => 'Hair Patches', 'hair-bonding' => 'Bonding & Clipping', 'hair-extensions' => 'Extensions'] as $p => $l)
                <a href="{{ route('hair-regain.page', $p) }}" class="rounded-full px-5 py-2 text-sm transition {{ $page === $p ? 'bg-burgundy-600 text-white shadow-soft' : 'border border-sand bg-white hover:border-burgundy-400 hover:text-burgundy-700' }}">{{ $l }}</a>
            @endforeach
        </div>
        @if ($services->isNotEmpty())
            <div class="mb-8 flex items-end justify-between gap-4" data-reveal>
                <div><p class="eyebrow mb-2">{{ $page === 'hair-loss-treatments' ? 'Concerns' : 'Our service' }}</p><h2 class="heading-md">{{ $page === 'hair-loss-treatments' ? 'Hair concerns we help with' : $title.' at Hair Regain' }}</h2></div>
            </div>
            <div class="flex flex-wrap justify-center gap-6" data-reveal-stagger>@foreach ($services as $s)<div class="grid w-full sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-3rem)/3)]"><x-service-card :service="$s" /></div>@endforeach</div>
        @endif
        @if ($products->isNotEmpty())
            @php $hasHairSystems = $products->contains(fn ($product) => $product->category->collection === 'wigs-patches'); @endphp
            <div class="{{ $services->isNotEmpty() ? 'mt-12 lg:mt-14' : '' }} mb-8 flex flex-wrap items-end justify-between gap-4" data-reveal>
                <div><p class="eyebrow mb-2">{{ $hasHairSystems ? 'Catalogue' : 'From our shop' }}</p><h2 class="heading-md">{{ $hasHairSystems ? 'Styles we can show you' : 'Hair care products' }}</h2></div>
                @if ($hasHairSystems)<p class="max-w-md text-sm text-ink-muted">Photos are representative. Every wig, patch or extension is chosen and fitted after a consultation; prices are samples until confirmed.</p>@endif
            </div>
            <div class="flex flex-wrap justify-center gap-6" data-reveal-stagger>@foreach ($products as $product)<div class="grid w-full sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-4.5rem)/4)]"><x-product-card :product="$product" /></div>@endforeach</div>
        @endif
    </div>
</section>
<x-page-guide :prefix="'hair_regain.'.(['hair-loss-treatments' => 'hair_loss', 'hair-patches' => 'patches', 'hair-bonding' => 'bonding', 'hair-extensions' => 'extensions'][$page] ?? 'wigs').'.guide'" />
<x-visit-steps prefix="hair_regain" background="" />
<section id="wig-enquiry" class="section scroll-mt-28 bg-texture">
    <div class="container-site grid gap-10 lg:grid-cols-12">
        <div class="lg:sticky lg:top-28 lg:col-span-5 lg:self-start" data-reveal><p class="eyebrow mb-4">Consultation</p><h2 class="heading-lg">Talk to our hair experts</h2><p class="mt-4 text-ink-soft">Tell us what you're looking for and we'll call you back.</p><x-consultation-info :steps="false" class="mt-8" /></div>
        <div class="card p-6 sm:p-8 lg:col-span-7" data-reveal>@include('pages.partials.wig-form', ['interest' => ['hair-wigs' => 'hair-wig', 'hair-patches' => 'hair-patch', 'hair-bonding' => 'hair-bonding', 'hair-extensions' => 'hair-extension'][$page] ?? null])</div>
    </div>
</section>
<x-faq-list :faqs="$faqs" :title="$page === 'hair-wigs' ? 'Wig FAQs' : 'Questions about '.strtolower($title)" />
@endsection
