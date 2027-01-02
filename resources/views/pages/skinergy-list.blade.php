@extends('layouts.app')
@section('title', $title.' — Skinergy, Hadapsar, Pune')
@section('meta_description', $intro)

@section('content')
@php
    // Hero photo per page: the facilities page shows the clinic's own treatment room.
    $firstWithImage = $services->first(fn ($s) => $s->image);
    $heroKey = ['skin-treatments' => 'skinergy.hero_image', 'hair-treatments' => filled(content('skinergy.hair_treatments.hero_image')) ? 'skinergy.hair_treatments.hero_image' : 'hair_regain.hero_image', 'facilities' => 'skinergy.image'][$page] ?? null;
    $heroBg = $heroKey && content($heroKey) ? content($heroKey) : $firstWithImage?->image;
@endphp
<x-page-hero eyebrow="Skinergy" :title="$title" :subtitle="$intro" :bg="$heroBg" :breadcrumbs="['Skinergy' => route('skinergy.index'), $title => null]">
    <a href="{{ route('appointment.create', ['department' => 'skinergy']) }}" class="btn-gold"><i data-lucide="calendar" class="h-4 w-4"></i> Book a consultation</a>
    <a href="{{ route('skinergy.index') }}" class="btn-outline-light">About Skinergy</a>
</x-page-hero>
<section class="section">
    <div class="container-site">
        <div class="mb-10 flex flex-wrap gap-2">
            @foreach (['skin-treatments' => 'Skin Treatments', 'hair-treatments' => 'Hair Treatments', 'facilities' => 'Advanced Facilities'] as $p => $l)
                <a href="{{ route('skinergy.page', $p) }}" class="rounded-full px-5 py-2 text-sm transition {{ $page === $p ? 'bg-burgundy-600 text-white shadow-soft' : 'border border-sand bg-white hover:border-burgundy-400 hover:text-burgundy-700' }}">{{ $l }}</a>
            @endforeach
        </div>
        @if ($page === 'facilities')
            <p class="mb-8 max-w-3xl text-ink-soft" data-reveal>These are the facilities available at Skinergy. A detailed history, skin analysis and diagnosis are done first. The treatment is then planned and explained to you.</p>
        @endif
        <div class="flex flex-wrap justify-center gap-6" data-reveal-stagger>
            @foreach ($services as $service)<div class="grid w-full sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-3rem)/3)]"><x-service-card :service="$service" /></div>@endforeach
        </div>
    </div>
</section>
<x-visit-steps :prefix="$page === 'hair-treatments' ? 'skinergy_hair' : 'skinergy'" eyebrow="Our process" title="How Skinergy treatment works" />

<x-page-guide :prefix="'skinergy.'.str_replace('-', '_', $page).'.guide'" background="" />

<x-treatment-products background="bg-texture" :products="$products" :title="'Products for '.strtolower($title)" subtitle="Ayurvedic skin and hair care from Arogya Mantra, linked to the treatments on this page." />

<x-faq-list :faqs="$faqs" />
<x-cta-band department="skinergy" />
@endsection
