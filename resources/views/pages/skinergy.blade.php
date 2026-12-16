@extends('layouts.app')
@section('title', 'Skinergy — Skin & Hair Clinic in Hadapsar, Pune')
@section('meta_description', 'Skinergy, the Soundarya Mantra at Arogya Mantra, Hadapsar — skin rejuvenation, acne, scars, pigmentation, hair fall, alopecia and advanced facilities, with Ayurvedic and modern care.')

@section('content')
<x-page-hero :eyebrow="content('skinergy.tagline')" title="Skinergy" subtitle="Skin and cosmetology care — pimples, pigmentation, dark circles, skin sagging, hair loss and dandruff." image="images/optimized/kumkumadi-cream.webp" bg-key="skinergy.hero_image" :breadcrumbs="['Skinergy' => null]">
    <a href="{{ route('appointment.create', ['department' => 'skinergy']) }}" class="btn-primary">Book a skin consultation</a>
    <a href="#facilities" class="btn-secondary">Advanced facilities</a>
</x-page-hero>

<section class="py-12 lg:py-16">
    <div class="container-site grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-4" data-reveal>
            <p class="eyebrow mb-4">Our process</p><h2 class="heading-lg">History, analysis, diagnosis — then treatment</h2>
            @if (content('skinergy.image'))
                <div class="photo-edge mt-8 aspect-[4/3] overflow-hidden rounded-[1.5rem] shadow-soft" data-reveal="image">
                    <x-picture :src="content('skinergy.image')" alt="Skin care treatment" sizes="(min-width:1024px) 380px, 92vw" />
                    @if (content_image_is_demo('skinergy.image'))<x-demo-chip />@endif
                </div>
            @endif
        </div>
        <div class="prose-am text-lg lg:col-span-8" data-reveal>{{ content_html('skinergy.intro') }}<p class="text-base">{{ content('skinergy.products') }}</p></div>
    </div>
</section>

@foreach ([['Skin Treatments', $skin, 'skin-treatments', 'bg-white'], ['Hair Treatments', $hair, 'hair-treatments', 'bg-texture']] as [$title, $list, $page, $bg])
<section class="{{ $bg }} py-12 lg:py-16">
    <div class="container-site">
        <div class="mb-12 flex flex-wrap items-end justify-between gap-6">
            <x-section-heading eyebrow="Skinergy" :title="$title" :center="false" class="!mb-0" />
            <a href="{{ route('skinergy.page', $page) }}" class="link-arrow" data-reveal>View all <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-reveal-stagger>
            @foreach ($list as $service)<x-service-card :service="$service" />@endforeach
        </div>
    </div>
</section>
@endforeach

<section id="facilities" class="scroll-mt-28 py-12 lg:py-16">
    <div class="container-site">
        <x-section-heading eyebrow="Equipment & Procedures" title="Advanced facilities" subtitle="Classical Ayurvedic procedures alongside modern skin and hair care equipment." />
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
            @foreach ($facilities as $f)
                <a href="{{ route('services.show', $f) }}" class="card card-hover flex items-center gap-4 p-5" data-reveal>
                    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-burgundy-50 text-burgundy-600"><i data-lucide="{{ $f->icon ?: 'sparkles' }}" class="h-5 w-5"></i></span>
                    <span class="font-medium leading-snug">{{ $f->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

@if ($products->isNotEmpty())
<section class="bg-white py-12 lg:py-16">
    <div class="container-site">
        <x-section-heading eyebrow="Arogya Mantra Products" title="Ayurvedic skin & hair care" />
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
            @foreach ($products as $product)<x-product-card :product="$product" />@endforeach
        </div>
    </div>
</section>
@endif

<section class="py-12 lg:py-16">
    <div class="container-site">
        <x-section-heading eyebrow="Gallery" title="Skinergy gallery" />
        @if ($gallery->isNotEmpty())
            @php
                // Columns follow the photo count so a short gallery never leaves half a row empty.
                $galleryGrid = [1 => 'mx-auto max-w-md grid-cols-1', 2 => 'mx-auto max-w-3xl grid-cols-2', 3 => 'grid-cols-2 md:grid-cols-3'][$gallery->count()] ?? 'grid-cols-2 md:grid-cols-4';
            @endphp
            <div class="grid gap-4 {{ $galleryGrid }}" data-reveal-stagger>
                @foreach ($gallery as $g)
                    <figure class="photo-edge group {{ $gallery->count() <= 2 ? 'aspect-[4/3] rounded-[1.25rem]' : 'aspect-square rounded-2xl' }} overflow-hidden" data-reveal>
                        <x-picture :src="$g->image" :alt="$g->alt ?: $g->title" sizes="(min-width:768px) {{ $gallery->count() <= 2 ? '45vw' : '25vw' }}, 50vw" class="transition-transform duration-700 group-hover:scale-105" />
                        @if ($g->is_demo_image)<x-demo-chip class="!right-2 !bottom-2 !px-2" label="Representative" />@endif
                    </figure>
                @endforeach
            </div>
        @else
            <p class="text-center text-ink-muted" data-reveal>Clinic and facility photographs will be added soon.</p>
        @endif
    </div>
</section>

<section class="bg-texture py-12 lg:py-16">
    <div class="container-site grid gap-10 lg:grid-cols-12">
        <div class="lg:sticky lg:top-28 lg:col-span-5 lg:self-start" data-reveal><p class="eyebrow mb-4">Consultation</p><h2 class="heading-lg">Book a Skinergy consultation</h2><p class="mt-4 text-ink-soft">Share your concern and our team will call you to schedule a consultation.</p></div>
        <div class="card p-6 sm:p-8 lg:col-span-7" data-reveal>@include('pages.partials.appointment-form', ['fixedDepartment' => 'skinergy'])</div>
    </div>
</section>

<x-faq-list :faqs="$faqs" />
@endsection
