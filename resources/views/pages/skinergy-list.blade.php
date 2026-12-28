@extends('layouts.app')
@section('title', $title.' — Skinergy, Hadapsar, Pune')
@section('meta_description', $intro)

@section('content')
@php
    // Hero photo per page: the facilities page shows the clinic's own treatment room.
    $firstWithImage = $services->first(fn ($s) => $s->image);
    $heroKey = ['skin-treatments' => 'skinergy.hero_image', 'hair-treatments' => 'hair_regain.hero_image', 'facilities' => 'skinergy.image'][$page] ?? null;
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
            <p class="mb-8 max-w-3xl text-ink-soft" data-reveal>These are the procedures offered at Skinergy. Whether a procedure suits you is decided only after a consultation and skin or hair assessment.</p>
        @endif
        <div class="flex flex-wrap justify-center gap-6" data-reveal-stagger>
            @foreach ($services as $service)<div class="grid w-full sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-3rem)/3)]"><x-service-card :service="$service" /></div>@endforeach
        </div>
    </div>
</section>
@if (content('skinergy.step.1.title'))
<section class="section bg-white">
    <div class="container-site">
        <x-section-heading eyebrow="Our process" title="How Skinergy treatment works" subtitle="Every treatment starts with understanding your skin or hair — never with a procedure." />
        <ol class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
            @foreach (range(1, 4) as $n)
                @continue(! content("skinergy.step.{$n}.title"))
                <li class="card p-7" data-reveal>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-burgundy-600 font-serif text-lg text-white">{{ $n }}</span>
                    <h3 class="mt-5 font-serif text-2xl">{{ content("skinergy.step.{$n}.title") }}</h3>
                    <p class="mt-2 text-ink-soft">{{ content("skinergy.step.{$n}.text") }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endif

<x-treatment-products background="bg-texture" :products="$products" :title="'Products for '.strtolower($title)" subtitle="Ayurvedic skin and hair care from Arogya Mantra, linked to the treatments on this page." />

<x-faq-list :faqs="$faqs" />
<x-cta-band department="skinergy" />
@endsection
