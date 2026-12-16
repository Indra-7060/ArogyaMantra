@extends('layouts.app')
@section('title', $title.' — Skinergy, Hadapsar, Pune')
@section('meta_description', $intro)

@section('content')
@php
    // Hero photo: a representative photo per page. The facilities page deliberately avoids equipment photos.
    $firstWithImage = $services->first(fn ($s) => $s->image);
    $heroKey = ['skin-treatments' => 'skinergy.image', 'facilities' => 'skinergy.hero_image'][$page] ?? null;
    $heroBg = $heroKey && content($heroKey) ? content($heroKey) : $firstWithImage?->image;
    $heroDemo = $heroKey && content($heroKey) ? content_image_is_demo($heroKey) : (bool) $firstWithImage?->is_demo_image;
@endphp
<x-page-hero eyebrow="Skinergy" :title="$title" :subtitle="$intro" :bg="$heroBg" :bg-demo="$heroDemo" :breadcrumbs="['Skinergy' => route('skinergy.index'), $title => null]">
    <a href="{{ route('appointment.create', ['department' => 'skinergy']) }}" class="btn-gold"><i data-lucide="calendar" class="h-4 w-4"></i> Book a consultation</a>
    <a href="{{ route('skinergy.index') }}" class="btn-outline-light">About Skinergy</a>
</x-page-hero>
<section class="py-12 lg:py-16">
    <div class="container-site">
        <div class="mb-10 flex flex-wrap gap-2">
            @foreach (['skin-treatments' => 'Skin Treatments', 'hair-treatments' => 'Hair Treatments', 'facilities' => 'Advanced Facilities'] as $p => $l)
                <a href="{{ route('skinergy.page', $p) }}" class="rounded-full px-5 py-2 text-sm transition {{ $page === $p ? 'bg-burgundy-600 text-white shadow-soft' : 'border border-sand bg-white hover:border-burgundy-400 hover:text-burgundy-700' }}">{{ $l }}</a>
            @endforeach
        </div>
        @if ($page === 'facilities')
            <p class="mb-8 max-w-3xl text-ink-soft" data-reveal>These are the procedures offered at Skinergy. Whether a procedure suits you is decided only after a consultation and skin or hair assessment.</p>
        @endif
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-reveal-stagger>
            @foreach ($services as $service)<x-service-card :service="$service" />@endforeach
        </div>
    </div>
</section>
<x-faq-list :faqs="$faqs" />
<x-cta-band department="skinergy" />
@endsection
