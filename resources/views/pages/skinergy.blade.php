@extends('layouts.app')
@section('title', 'Skinergy — Skin & Hair Clinic in Hadapsar, Pune')
@section('meta_description', 'Skinergy, the Soundarya Mantra at Arogya Mantra, Hadapsar — skin rejuvenation, acne, scars, pigmentation, hair fall, alopecia and advanced facilities, with Ayurvedic and modern care.')

@section('content')
<x-page-hero :eyebrow="content('skinergy.tagline')" title="Skinergy" subtitle="Skin and cosmetology care — pimples, pigmentation, dark circles, skin sagging, hair loss and dandruff." image="images/optimized/kumkumadi-cream.webp" bg-key="skinergy.hero_image" :breadcrumbs="['Skinergy' => null]">
    <a href="{{ route('appointment.create', ['department' => 'skinergy']) }}" class="btn-primary">Book a skin consultation</a>
    <a href="#facilities" class="btn-secondary">Advanced facilities</a>
</x-page-hero>

<section class="section">
    {{-- Heading and text read together on the left; the photograph sits beside them, centred on the text. --}}
    <div class="container-site grid items-center gap-10 lg:grid-cols-12 lg:gap-16">
        <div @class(['lg:col-span-7' => content('skinergy.image'), 'lg:col-span-12' => ! content('skinergy.image')]) data-reveal>
            <p class="eyebrow mb-4">Our process</p>
            <h2 class="heading-lg">History, analysis, diagnosis — then treatment</h2>
            <div class="prose-am mt-6 text-lg">{{ content_html('skinergy.intro') }}<p>{{ content('skinergy.products') }}</p></div>
        </div>
        @if (content('skinergy.image'))
            <div class="lg:col-span-5">
                <div class="photo-edge aspect-[4/3] overflow-hidden rounded-[1.5rem] shadow-soft lg:aspect-[4/5]" data-reveal="image">
                    <x-picture :src="content('skinergy.image')" alt="Skinergy Clinic treatment room" sizes="(min-width:1024px) 480px, 92vw" />
                </div>
            </div>
        @endif
    </div>
</section>

@foreach ([['Skin Treatments', $skin, 'skin-treatments', 'bg-white'], ['Hair Treatments', $hair, 'hair-treatments', 'bg-texture']] as [$title, $list, $page, $bg])
<section class="section {{ $bg }}">
    <div class="container-site">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-6 lg:mb-10">
            <x-section-heading eyebrow="Skinergy" :title="$title" :center="false" class="!mb-0" />
            <a href="{{ route('skinergy.page', $page) }}" class="link-arrow" data-reveal>View all <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
        </div>
        <div class="flex flex-wrap justify-center gap-6" data-reveal-stagger>
            @foreach ($list as $service)<div class="grid w-full sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-3rem)/3)]"><x-service-card :service="$service" /></div>@endforeach
        </div>
    </div>
</section>
@if ($page === 'skin-treatments')<x-before-after prefix="skinergy.before_after" eyebrow="Skin treatment" />@endif
@endforeach

<section id="facilities" class="section scroll-mt-28">
    <div class="container-site">
        <x-section-heading eyebrow="Equipment & Procedures" title="Advanced facilities" subtitle="Classical Ayurvedic procedures alongside modern skin and hair care equipment." />
        <div class="flex flex-wrap justify-center gap-4" data-reveal-stagger>
            @foreach ($facilities as $f)
                <a href="{{ route('services.show', $f) }}" class="card card-hover flex w-full items-center gap-4 p-5 sm:w-[calc((100%-1rem)/2)] lg:w-[calc((100%-3rem)/4)]" data-reveal>
                    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-burgundy-50 text-burgundy-600"><i data-lucide="{{ $f->icon ?: 'sparkles' }}" class="h-5 w-5"></i></span>
                    <span class="font-medium leading-snug">{{ $f->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

@if ($products->isNotEmpty())
<section class="section bg-white">
    <div class="container-site">
        <x-section-heading eyebrow="Arogya Mantra Products" title="Ayurvedic skin & hair care" />
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
            @foreach ($products as $product)<x-product-card :product="$product" />@endforeach
        </div>
    </div>
</section>
@endif

<section class="section">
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
                        <x-picture :src="$g->image" :alt="$g->public_alt" sizes="(min-width:768px) {{ $gallery->count() <= 2 ? '45vw' : '25vw' }}, 50vw" class="transition-transform duration-700 group-hover:scale-105" />
                    </figure>
                @endforeach
            </div>
        @else
            <p class="text-center text-ink-muted" data-reveal>Clinic and facility photographs will be added soon.</p>
        @endif
    </div>
</section>

<section class="section bg-texture">
    <div class="container-site grid gap-10 lg:grid-cols-12">
        <div class="lg:sticky lg:top-28 lg:col-span-5 lg:self-start" data-reveal><p class="eyebrow mb-4">Consultation</p><h2 class="heading-lg">Book a Skinergy consultation</h2><p class="mt-4 text-ink-soft">Share your concern and our team will call you to schedule a consultation.</p><x-consultation-info class="mt-8" /></div>
        <div class="card p-6 sm:p-8 lg:col-span-7" data-reveal>@include('pages.partials.appointment-form', ['fixedDepartment' => 'skinergy'])</div>
    </div>
</section>

<x-faq-list :faqs="$faqs" />
@endsection
