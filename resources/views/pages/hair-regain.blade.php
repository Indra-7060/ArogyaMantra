@extends('layouts.app')
@section('title', 'Hair Regain — Hair Wigs & Hair Patches in Pune')
@section('meta_description', "Hair Regain Clinic at Arogya Mantra, Hadapsar, Pune — men's and women's hair wigs, hair patches, toppers, extensions, hair bonding and wigs for chemotherapy and alopecia.")

@php
    // Solution card photographs are editable under Admin → Website content → Hair Regain.
    $solutions = [
        ['natural_wigs', 'Natural hair wigs', 'Wigs made from natural hair, in a range of textures and colours.', 'hair-wigs'],
        ['synthetic_wigs', 'Synthetic hair wigs', 'Lightweight wigs made from synthetic hair on a cotton or synthetic base.', 'hair-wigs'],
        ['mens_patches', "Men's hair patches", 'Non-surgical hair patches for thinning or balding areas.', 'hair-patches'],
        ['womens_toppers', "Women's hair toppers", 'Toppers that add volume where hair has thinned.', 'hair-patches'],
        ['extensions', 'Hair extensions', 'Extensions that add length and volume to your own hair.', 'hair-extensions'],
        ['replacement', 'Hair replacement systems', 'Non-surgical hair systems, fitted and styled to suit you.', 'hair-patches'],
        ['bonding', 'Hair bonding', 'A hair system fixed in place by bonding, for everyday wear.', 'hair-bonding'],
        ['clipping', 'Hair clipping systems', 'Clip-on hair systems that you can put on and take off yourself.', 'hair-bonding'],
        ['restoration', 'Hair restoration services', 'Assessment of hair and scalp, with treatment for hair loss.', 'hair-loss-treatments'],
        ['cancer_wigs', 'Wigs for cancer patients', 'Comfortable wigs for hair loss during or after chemotherapy.', 'hair-wigs'],
        ['alopecia', 'Alopecia solutions', 'Wigs and patches for alopecia areata and patchy hair loss.', 'hair-wigs'],
    ];
@endphp

@section('content')
<x-page-hero eyebrow="Hair Regain Clinic" title="Natural look. Carefree life." subtitle="Solutions for hair loss, balding in men and women, alopecia areata and dandruff — wigs, patches, toppers, bonding and extensions, with a natural look."
             :bg="content('hair_regain.hero_image')" :bg-demo="content_image_is_demo('hair_regain.hero_image')" :breadcrumbs="['Hair Regain' => null]">
    <a href="#wig-enquiry" class="btn-gold"><i data-lucide="send" class="h-4 w-4"></i> Book a wig consultation</a>
    <a href="#solutions" class="btn-outline-light">Explore solutions <i data-lucide="arrow-down" class="h-4 w-4"></i></a>
</x-page-hero>

{{-- Intro + why --}}
<section class="section bg-botanical">
    <div class="container-site grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-7" data-reveal>
            <p class="eyebrow mb-4">About Hair Regain</p>
            <h2 class="heading-lg">Hair solutions with care and counselling</h2>
            <div class="prose-am mt-6 text-lg">{{ content_html('hair_regain.intro') }}</div>
            @if (content('hair_regain.motto'))<p class="mt-2 font-serif text-2xl text-burgundy-700 italic">{{ content('hair_regain.motto') }}</p>@endif
        </div>
        <aside class="lg:col-span-5" data-reveal>
            <div class="rounded-[var(--radius-card)] bg-burgundy-glow p-8 text-burgundy-50 shadow-lift sm:p-10">
                <h2 class="font-serif text-3xl text-white">Why choose a wig at Hair Regain?</h2>
                <ul class="mt-6 space-y-3.5">
                    @foreach (array_filter(preg_split('/\R/', content('hair_regain.why'))) as $line)
                        <li class="flex items-start gap-3"><i data-lucide="check-circle-2" class="mt-1 h-5 w-5 shrink-0 text-gold-300"></i>{{ $line }}</li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</section>

{{-- Solutions — image cards --}}
<section id="solutions" class="section scroll-mt-28">
    <div class="container-site">
        <x-section-heading eyebrow="Our Solutions" title="Wigs, patches and hair systems" subtitle="Wigs are made of natural or synthetic hair on a cotton or synthetic base, in a range of textures and colours. Every option starts with counselling and a trial." />
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
            @foreach ($solutions as $i => [$key, $title, $desc, $page])
                @php $img = content("hair_regain.solution.$key"); @endphp
                <a href="{{ route('hair-regain.page', $page) }}" @class(['image-card min-h-[22rem] flex-col justify-end p-6', 'sm:col-span-2' => $i === 0]) data-reveal>
                    @if ($img)
                        <x-picture :src="$img" :alt="$title" sizes="{{ $i === 0 ? '(min-width:1024px) 640px, (min-width:640px) 92vw, 92vw' : '(min-width:1024px) 310px, (min-width:640px) 45vw, 92vw' }}" />
                    @else
                        <div class="image-card-media bg-gradient-to-br from-burgundy-700 to-burgundy-900"></div>
                    @endif
                    @if (content_image_is_demo("hair_regain.solution.$key"))<x-demo-chip class="!top-4 !right-4 !bottom-auto" />@endif
                    <h3 class="font-serif text-[1.65rem] leading-tight">{{ $title }}</h3>
                    <div class="image-card-more"><p class="overflow-hidden pt-2 text-base text-burgundy-50/85">{{ $desc }}</p></div>
                    <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-gold-300">Learn more <i data-lucide="arrow-right" class="h-4 w-4"></i></span>
                </a>
            @endforeach
            <a href="#wig-enquiry" class="flex flex-col items-start gap-5 rounded-[var(--radius-card)] border border-dashed border-gold-500/70 bg-cream p-7 transition duration-300 hover:-translate-y-1 hover:shadow-lift sm:col-span-2 sm:flex-row sm:items-center lg:col-span-4" data-reveal>
                <span class="rounded-2xl bg-burgundy-600 p-3.5 text-white"><i data-lucide="message-circle" class="h-7 w-7"></i></span>
                <div class="flex-1">
                    <h3 class="font-serif text-[1.65rem] leading-tight">Not sure what suits you?</h3>
                    <p class="mt-1 text-base text-ink-soft">Our hair experts will examine your hair and scalp and explain the options in a private consultation.</p>
                </div>
                <span class="btn-primary btn-sm shrink-0">Send an enquiry <i data-lucide="arrow-right" class="h-4 w-4"></i></span>
            </a>
        </div>
    </div>
</section>

{{-- Concerns --}}
@if ($concerns->isNotEmpty())
<section class="section bg-cream/70">
    <div class="container-site grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-4" data-reveal>
            <p class="eyebrow mb-4">Concerns</p>
            <h2 class="heading-lg">Hair concerns we help with</h2>
            <p class="mt-4 text-ink-soft">Every concern is assessed first. Where hair can be treated, treatment is discussed; where it cannot, we explain non-surgical options.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:col-span-8" data-reveal-stagger>
            @foreach ($concerns as $s)
                <a href="{{ route('services.show', $s) }}" class="card card-hover group flex items-start gap-4 p-5" data-reveal>
                    <span class="rounded-2xl bg-burgundy-50 p-3 text-burgundy-600 transition-colors duration-300 group-hover:bg-burgundy-600 group-hover:text-white"><i data-lucide="{{ $s->icon ?: 'circle-dot' }}" class="h-5 w-5"></i></span>
                    <span><span class="block font-serif text-xl leading-snug">{{ $s->name }}</span><span class="mt-1 block text-sm text-ink-soft">{{ $s->short_description }}</span></span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Process --}}
<section class="section">
    <div class="container-site">
        <x-section-heading eyebrow="How it works" title="From counselling to aftercare" />
        <ol class="relative grid gap-6 md:grid-cols-3" data-reveal-stagger>
            <span class="absolute top-10 right-[16%] left-[16%] hidden h-px bg-gradient-to-r from-gold-400/0 via-gold-400 to-gold-400/0 md:block" aria-hidden="true"></span>
            @foreach ([['users', 'Counselling', 'Our hair experts examine your hair and scalp and counsel you on the options.'], ['scissors', 'Trial & fitting', 'Try the options, and get a wig, patch or topper fitted for a natural look.'], ['shield-check', 'Aftercare', 'Guidance on maintenance so your hair system lasts longer.']] as $n => [$i, $t, $d])
                <li class="relative text-center" data-reveal>
                    <span class="relative mx-auto flex h-20 w-20 items-center justify-center rounded-full border border-gold-400/60 bg-ivory text-burgundy-600 shadow-soft"><i data-lucide="{{ $i }}" class="h-8 w-8"></i><span class="absolute -top-1 -right-1 flex h-7 w-7 items-center justify-center rounded-full bg-burgundy-600 text-xs font-semibold text-white">{{ $n + 1 }}</span></span>
                    <h3 class="mt-6 font-serif text-2xl">{{ $t }}</h3>
                    <p class="mx-auto mt-2 max-w-xs text-ink-soft">{{ $d }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- Catalogue --}}
@if ($products->isNotEmpty())
<section class="section bg-white">
    <div class="container-site">
        <div class="mb-12 flex flex-wrap items-end justify-between gap-6">
            <x-section-heading eyebrow="Catalogue" title="Wigs, patches and toppers" :center="false" class="!mb-0" />
            <a href="{{ route('shop.collection', 'wigs-patches') }}" class="btn-secondary" data-reveal>Full catalogue <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
            @foreach ($products as $product)<x-product-card :product="$product" />@endforeach
        </div>
    </div>
</section>
@endif

{{-- Services --}}
@if ($services->isNotEmpty())
<section class="section">
    <div class="container-site">
        <x-section-heading eyebrow="Services" title="Hair Regain services" />
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-reveal-stagger>
            @foreach ($services as $s)<x-service-card :service="$s" />@endforeach
        </div>
    </div>
</section>
@endif

{{-- Gallery --}}
<section class="section bg-burgundy-glow text-burgundy-50">
    <div class="container-site">
        <div class="mx-auto mb-12 max-w-3xl text-center" data-reveal>
            <p class="eyebrow mb-3 justify-center text-gold-300 before:bg-gold-300">Gallery</p>
            <h2 class="heading-lg text-white">Hair Regain gallery</h2>
            <p class="mt-4 text-burgundy-50/80">Before-and-after photographs will be shown only with written client consent.</p>
        </div>
        @if ($gallery->isNotEmpty())
            @php
                // Columns follow the photo count so a short gallery never leaves half a row empty.
                $galleryGrid = [1 => 'mx-auto max-w-md grid-cols-1', 2 => 'mx-auto max-w-3xl grid-cols-2', 3 => 'grid-cols-2 md:grid-cols-3'][$gallery->count()] ?? 'grid-cols-2 md:grid-cols-4';
            @endphp
            <div class="grid gap-4 {{ $galleryGrid }}" data-reveal-stagger>
                @foreach ($gallery as $g)
                    <figure class="photo-edge group aspect-[3/4] overflow-hidden rounded-[1.25rem]" data-reveal>
                        <x-picture :src="$g->image" :alt="$g->alt ?: $g->title" sizes="(min-width:768px) 25vw, 50vw" class="transition-transform duration-700 group-hover:scale-105" />
                        <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink/75 to-transparent p-4 pt-10 text-sm text-white">{{ $g->title }}</figcaption>
                        @if ($g->is_demo_image)<x-demo-chip class="!top-3 !right-3 !bottom-auto !px-2" label="Representative" />@endif
                    </figure>
                @endforeach
            </div>
        @else
            <p class="text-center text-burgundy-50/80" data-reveal>Photographs of our wigs and patches will be added soon.</p>
        @endif
    </div>
</section>

{{-- Enquiry --}}
<section id="wig-enquiry" class="section scroll-mt-28 bg-texture">
    <div class="container-site grid gap-10 lg:grid-cols-12">
        <div class="lg:sticky lg:top-28 lg:col-span-5 lg:self-start" data-reveal>
            <p class="eyebrow mb-4">Consultation</p>
            <h2 class="heading-lg">Wig enquiry</h2>
            <p class="mt-4 text-ink-soft">For booking your consultation, send us your details or call the clinic. Our team will contact you to arrange counselling and a trial.</p>
            <ul class="mt-8 space-y-3 text-ink-soft">
                <li class="flex items-center gap-3"><i data-lucide="lock" class="h-5 w-5 text-leaf-600"></i> Private, one-to-one counselling</li>
                <li class="flex items-center gap-3"><i data-lucide="users" class="h-5 w-5 text-leaf-600"></i> For men, women and children</li>
                <li class="flex items-center gap-3"><i data-lucide="calendar" class="h-5 w-5 text-leaf-600"></i> We call you to arrange a time</li>
            </ul>
            @if (setting('phone'))<a href="tel:{{ preg_replace('/[^\d+]/', '', setting('phone')) }}" class="btn-secondary mt-8"><i data-lucide="phone" class="h-4 w-4"></i> {{ setting('phone') }}</a>@endif
        </div>
        <div class="card p-6 sm:p-8 lg:col-span-7" data-reveal>@include('pages.partials.wig-form')</div>
    </div>
</section>

<x-faq-list :faqs="$faqs" title="Wig FAQs" />
@endsection
