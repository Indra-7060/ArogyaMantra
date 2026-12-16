@extends('layouts.app')

@section('meta_description', setting('meta_description'))

@php
    // Section photographs are editable under Admin → Website content. Demo (stock) photographs carry a "Representative image" label.
    $photo = fn (string $key, string $fallback = '') => content($key) ?: $fallback;
    $isDemo = fn (string $key) => content_image_is_demo($key);
    $heroImage = $photo('home.hero.image', 'images/optimized/abhyanga-tail-wood.webp');
    [$titleA, $titleB] = array_pad(explode('.', content('home.hero.title', 'Ancient Wisdom. Modern Wellness.'), 2), 2, '');
@endphp

@section('content')
{{-- ================= 1. HERO ================= --}}
<section class="hero-photo">
    <div class="hero-media animate-hero-zoom" aria-hidden="true">
        <x-picture :src="$heroImage" alt="" sizes="100vw" :eager="true" data-parallax="0.08" />
    </div>
    <div class="hero-scrim" aria-hidden="true"></div>
    @if ($isDemo('home.hero.image'))<x-demo-chip class="!bottom-24 lg:!bottom-28" />@endif

    <div class="container-site relative grid items-center gap-10 pt-12 pb-32 sm:pt-16 lg:min-h-[min(660px,calc(100svh-var(--header-h)))] lg:grid-cols-12 lg:pt-14 lg:pb-36">
        <div class="lg:col-span-7">
            <p class="eyebrow animate-fade-in text-gold-300 before:bg-gold-300">{{ content('home.hero.eyebrow') }}</p>
            <h1 class="heading-2xl mt-6 animate-fade-up" style="animation-delay:120ms">
                {{ $titleA }}.<br><em class="font-medium text-gold-300 italic">{{ trim($titleB) }}</em>
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-burgundy-50/90 animate-fade-up" style="animation-delay:240ms">{{ content('home.hero.subtitle') }}</p>
            <div class="mt-10 flex flex-wrap gap-3 animate-fade-up" style="animation-delay:360ms">
                <a href="{{ route('appointment.create') }}" class="btn-gold"><i data-lucide="calendar" class="h-4 w-4"></i> Book an Appointment</a>
                <a href="#specialities" class="btn-outline-light">Explore our services <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
            </div>
            <ul class="mt-10 flex flex-wrap gap-2 animate-fade-up" style="animation-delay:480ms" aria-label="Specialities">
                @foreach ([['Panchakarma', route('treatments.panchakarma')], ['Yoga Therapy', route('treatments.yoga')], ['Skinergy', route('skinergy.index')], ['Hair Regain', route('hair-regain.index')]] as [$label, $url])
                    <li><a href="{{ $url }}" class="chip-dark transition hover:border-gold-300 hover:text-white">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

{{-- ================= 2. FACTS (counts of services listed on this website) ================= --}}
<section class="relative z-10 -mt-20 lg:-mt-24">
    <div class="container-site">
        <dl class="grid grid-cols-2 overflow-hidden rounded-[1.75rem] border border-beige/70 bg-white shadow-lift lg:grid-cols-4" data-reveal>
            @foreach ([[$counts['panchakarma'], 'Panchakarma therapies', 'leaf'], [$counts['yoga'], 'Yoga therapy programmes', 'flower-2'], [$counts['skin'], 'Skin & hair treatments', 'sparkles'], [$counts['hair'], 'Hair Regain solutions', 'scissors']] as $i => [$n, $label, $icon])
                <div class="flex items-center gap-4 p-5 sm:p-7 {{ $i % 2 ? '' : 'border-r' }} {{ $i < 2 ? 'border-b lg:border-b-0' : '' }} {{ $i === 1 ? 'lg:border-r' : '' }} border-beige/70">
                    <span class="hidden rounded-2xl bg-burgundy-50 p-3 text-burgundy-600 sm:inline-flex"><i data-lucide="{{ $icon }}" class="h-6 w-6"></i></span>
                    <div>
                        <dd class="font-serif text-4xl leading-none font-semibold text-burgundy-700 tabular-nums" data-count="{{ $n }}">{{ $n }}</dd>
                        <dt class="mt-1.5 text-sm text-ink-soft">{{ $label }}</dt>
                    </div>
                </div>
            @endforeach
        </dl>
    </div>
</section>

{{-- ================= 3. SPECIALITIES ================= --}}
<section id="specialities" class="section scroll-mt-28">
    <div class="container-site">
        <x-section-heading eyebrow="Our Specialities" title="Care for body, mind, skin and hair" subtitle="Four specialities under one roof, each guided by Dr. Vrushali Maisekar." />
        @php
            $specialities = [
                ['Ayurveda & Panchakarma', 'Panchabhoutik Chikitsa, Agni-centred care and classical Panchakarma therapies.', route('treatments.panchakarma'), $photo('panchakarma.hero_image'), $isDemo('panchakarma.hero_image')],
                ['Yoga Therapy', 'Special batches for PCOD, menopause, face yoga and weight loss.', route('treatments.yoga'), $photo('yoga.hero_image'), $isDemo('yoga.hero_image')],
                ['Skinergy', 'The Soundarya Mantra — skin and hair concerns with modern and Ayurvedic care.', route('skinergy.index'), 'images/optimized/kumkumadi-cream.webp', false],
                ['Hair Regain', 'Hair loss solutions — wigs, patches, toppers, bonding and extensions.', route('hair-regain.index'), $photo('hair_regain.hero_image'), $isDemo('hair_regain.hero_image')],
            ];
        @endphp
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
            @foreach ($specialities as $i => [$t, $d, $u, $img, $demo])
                <a href="{{ $u }}" class="image-card aspect-[3/4] min-h-[26rem] w-full flex-col justify-end p-6 sm:min-h-0" data-reveal>
                    @if ($img)
                        <x-picture :src="$img" :alt="$t" sizes="(min-width:1024px) 300px, (min-width:640px) 45vw, 92vw" />
                    @else
                        <div class="image-card-media bg-gradient-to-br from-burgundy-700 to-burgundy-900"></div>
                    @endif
                    @if ($demo)<x-demo-chip class="!top-4 !right-4 !bottom-auto" />@endif
                    <span class="font-serif text-lg text-gold-300">0{{ $i + 1 }}</span>
                    <h3 class="mt-1 font-serif text-[1.75rem] leading-tight">{{ $t }}</h3>
                    <div class="image-card-more"><p class="overflow-hidden pt-2 text-base text-burgundy-50/85">{{ $d }}</p></div>
                    <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-gold-300">Explore <i data-lucide="arrow-right" class="h-4 w-4"></i></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 4. WELCOME ================= --}}
<section class="bg-botanical section border-y border-beige/60">
    <div class="container-site grid items-center gap-12 lg:grid-cols-12">
        <div class="lg:col-span-6" data-reveal="left">
            <p class="eyebrow mb-4">Welcome to Arogya Mantra</p>
            <h2 class="heading-lg">{{ content('home.intro.title') }}</h2>
            <div class="prose-am mt-6 text-lg">{{ content_html('home.intro.body') }}</div>
            <a href="{{ route('about') }}" class="link-arrow">More about our clinic <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
        </div>
        @if (content('about.philosophy'))
            <figure class="relative lg:col-span-5 lg:col-start-8" data-reveal="right">
                <div class="rounded-[2rem] border border-gold-400/40 bg-white/80 p-8 shadow-soft backdrop-blur sm:p-10">
                    <i data-lucide="quote" class="h-9 w-9 text-gold-500"></i>
                    <blockquote class="mt-4 font-serif text-2xl leading-snug text-ink sm:text-[1.7rem]">{{ content('about.philosophy') }}</blockquote>
                    <figcaption class="mt-6 flex items-center gap-3 text-sm text-ink-muted"><span class="h-px w-10 bg-gold-500"></span> Our philosophy</figcaption>
                </div>
            </figure>
        @endif
    </div>
</section>

{{-- ================= 5. PANCHABHOUTIK CHIKITSA ================= --}}
<section class="section overflow-hidden">
    <div class="container-site grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
        <div class="lg:col-span-5" data-reveal="left">
            <div class="photo-frame mx-auto max-w-md lg:max-w-none">
                <div class="photo-frame-inner aspect-[4/5] lg:aspect-square" data-reveal="image">
                    <x-picture :src="$photo('home.panchabhoutik.image', 'images/optimized/chyawanprash.webp')" alt="Natural elements — earth, water and plants" sizes="(min-width:1024px) 420px, 90vw" />
                    @if ($isDemo('home.panchabhoutik.image'))<x-demo-chip />@endif
                </div>
            </div>
        </div>
        <div class="lg:col-span-7" data-reveal>
            <p class="eyebrow mb-4">Our core approach</p>
            <h2 class="heading-lg">Panchabhoutik Chikitsa</h2>
            <p class="mt-6 text-lg text-ink-soft">{{ \Illuminate\Support\Str::of(content('panchabhoutik.intro'))->explode("\n")->filter()->first() }}</p>
            <ul class="mt-8 grid grid-cols-3 gap-2 text-center min-[480px]:grid-cols-5" aria-label="The five elements">
                @foreach ([['mountain', 'Prithvi', 'Earth'], ['droplet', 'Jal', 'Water'], ['flame', 'Agni', 'Fire'], ['wind', 'Vayu', 'Air'], ['orbit', 'Akash', 'Space']] as [$icon, $sk, $en])
                    <li class="group rounded-2xl border border-beige bg-white px-1 py-4 transition duration-300 hover:-translate-y-1 hover:border-gold-400 hover:shadow-soft">
                        <i data-lucide="{{ $icon }}" class="mx-auto h-6 w-6 text-burgundy-600 transition-transform duration-300 group-hover:scale-110"></i>
                        <p class="mt-2 font-serif text-base leading-tight sm:text-lg">{{ $sk }}</p>
                        <p class="text-base tracking-wider text-ink-muted uppercase">{{ $en }}</p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('treatments.panchabhoutik') }}" class="btn-primary">Discover Panchabhoutik Chikitsa <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- ================= 6. DOCTOR ================= --}}
<section class="section bg-cream/70">
    <div class="container-site grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
        {{-- Until a real photograph exists, phones show the text first and a smaller placeholder card. --}}
        <div class="{{ content('doctor.photo') ? '' : 'order-2' }} lg:order-2 lg:col-span-5 lg:col-start-8 lg:self-center" data-reveal="right">
            <div class="photo-frame mx-auto lg:ml-0 {{ content('doctor.photo') ? 'max-w-sm lg:max-w-md' : 'max-w-[15rem] sm:max-w-xs lg:max-w-md' }}">
                <div class="photo-frame-inner aspect-[4/5]">
                    @if (content('doctor.photo'))
                        <x-picture :src="content('doctor.photo')" alt="Dr. Vrushali Maisekar" sizes="(min-width:1024px) 380px, 90vw" />
                    @else
                        <x-image-placeholder label="Dr. Vrushali Maisekar" variant="portrait" />
                    @endif
                </div>
            </div>
        </div>
        <div class="order-1 lg:col-span-7" data-reveal>
            <p class="eyebrow mb-4">Meet the Doctor</p>
            <h2 class="heading-lg">{{ content('doctor.name') }}</h2>
            <p class="mt-2 text-lg text-gold-600">{{ content('doctor.title') }}</p>
            <p class="mt-6 text-lg text-ink-soft">{{ content('home.doctor.summary') }}</p>
            <ul class="mt-8 grid gap-3 sm:grid-cols-2">
                @foreach ([['graduation-cap', 'BAMS — Ayurvedic Medicine & Surgery'], ['book-open', 'Trained under Late A. V. Datar Shastri'], ['stethoscope', 'KEM Hospital Pune — skin department'], ['award', 'Lectures at national & international forums']] as [$i, $t])
                    <li class="flex items-start gap-3 rounded-2xl border border-beige/80 bg-white/70 p-4"><span class="rounded-full bg-burgundy-50 p-2 text-burgundy-600"><i data-lucide="{{ $i }}" class="h-4 w-4"></i></span><span class="pt-1 text-base">{{ $t }}</span></li>
                @endforeach
            </ul>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('about.doctor') }}" class="btn-primary">Read full profile <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                <a href="{{ route('appointment.create') }}" class="btn-secondary"><i data-lucide="calendar" class="h-4 w-4"></i> Book a consultation</a>
            </div>
        </div>
    </div>
</section>

{{-- ================= 7. PANCHAKARMA & YOGA HIGHLIGHTS ================= --}}
<section class="section">
    <div class="container-site">
        <x-section-heading eyebrow="Therapies & Programmes" title="Panchakarma and Yoga Therapy" subtitle="Classical Ayurvedic therapies and therapeutic yoga, planned for you after a consultation with the doctor." />
        <div class="grid gap-6 lg:grid-cols-2" data-reveal-stagger>
            @foreach ([
                ['Panchakarma', $counts['panchakarma'].' classical therapies', 'home.panchakarma.image', $featuredTreatments, route('treatments.panchakarma'), 'All Panchakarma therapies'],
                ['Yoga Therapy', 'Special batches for specific needs', 'home.yoga.image', $yogaBatches, route('treatments.yoga'), 'Explore Yoga Therapy'],
            ] as [$title, $sub, $key, $items, $url, $cta])
                <article class="image-card min-h-[24rem] flex-col justify-end p-7 sm:min-h-[28rem] sm:p-9" data-reveal>
                    @if (content($key))<x-picture :src="content($key)" :alt="$title" sizes="(min-width:1024px) 620px, 94vw" />@else<div class="image-card-media bg-gradient-to-br from-leaf-700 to-burgundy-900"></div>@endif
                    @if ($isDemo($key))<x-demo-chip class="!top-4 !right-4 !bottom-auto" />@endif
                    <p class="eyebrow mb-3 text-gold-300 before:bg-gold-300">{{ $sub }}</p>
                    <h3 class="font-serif text-4xl sm:text-5xl">{{ $title }}</h3>
                    <ul class="mt-6 flex flex-wrap gap-2">
                        @foreach ($items->take(6) as $s)
                            <li><a href="{{ route('services.show', $s) }}" class="relative z-10 chip-dark transition hover:border-gold-300 hover:text-white">{{ $s->name }}</a></li>
                        @endforeach
                    </ul>
                    <a href="{{ $url }}" class="btn-light mt-8 self-start">{{ $cta }} <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 8. SKINERGY ================= --}}
<section class="section bg-botanical border-y border-beige/60 overflow-hidden">
    <div class="container-site grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
        <div class="lg:col-span-6" data-reveal>
            <p class="eyebrow mb-4">{{ content('skinergy.tagline', 'The Soundarya Mantra') }}</p>
            <h2 class="heading-lg">Skinergy — skin &amp; hair care</h2>
            <p class="mt-6 text-lg text-ink-soft">{{ \Illuminate\Support\Str::of(content('skinergy.intro'))->explode("\n")->filter()->first() }}</p>
            @if ($skinConcerns->isNotEmpty())
                <ul class="mt-8 flex flex-wrap gap-2">
                    @foreach ($skinConcerns as $s)
                        <li><a href="{{ route('services.show', $s) }}" class="chip transition hover:border-burgundy-300 hover:text-burgundy-700">{{ $s->name }}</a></li>
                    @endforeach
                </ul>
            @endif
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('skinergy.index') }}" class="btn-primary">Discover Skinergy <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                <a href="{{ route('skinergy.page', 'facilities') }}" class="btn-secondary">Advanced facilities</a>
            </div>
        </div>
        <div class="relative lg:col-span-6" data-reveal>
            <div class="photo-edge ml-auto aspect-[5/4] w-[88%] overflow-hidden rounded-[1.5rem] shadow-lift lg:rounded-[2rem]" data-reveal="image">
                <x-picture :src="$photo('home.skinergy.image', 'images/optimized/kumkumadi-cream.webp')" alt="Professional facial skincare" sizes="(min-width:1024px) 540px, 85vw" />
                @if ($isDemo('home.skinergy.image'))<x-demo-chip />@endif
            </div>
            <div class="photo-edge !absolute -bottom-8 left-0 w-[42%] overflow-hidden rounded-[1.5rem] shadow-lift ring-4 ring-ivory">
                <div class="aspect-square"><x-picture src="images/optimized/chandan-facepack.webp" alt="Chandan Facepack — Ayurvedic cream" sizes="220px" /></div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 9. HAIR REGAIN ================= --}}
<section class="bg-burgundy-glow section overflow-hidden text-burgundy-50">
    <div class="container-site grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
        <div class="grid grid-cols-5 gap-4 lg:col-span-6" data-reveal>
            <div class="photo-edge col-span-3 aspect-[3/4] overflow-hidden rounded-[1.5rem] shadow-lift lg:rounded-[2rem]" data-reveal="image">
                <x-picture :src="$photo('home.hair_regain.image')" alt="Natural-look hair wig" sizes="(min-width:1024px) 330px, 55vw" />
                @if ($isDemo('home.hair_regain.image'))<x-demo-chip />@endif
            </div>
            <div class="col-span-2 flex flex-col gap-4 pt-12">
                <div class="photo-edge aspect-[3/4] overflow-hidden rounded-[1.5rem] shadow-lift">
                    <x-picture :src="$photo('home.hair_regain.image_2')" alt="Hair styling and fitting" sizes="(min-width:1024px) 220px, 36vw" />
                    @if ($isDemo('home.hair_regain.image_2'))<x-demo-chip class="!right-2 !bottom-2 !px-2" label="Representative" />@endif
                </div>
                <div class="rounded-[1.5rem] border border-white/15 bg-white/5 p-4 text-center">
                    <p class="font-serif text-xl text-white">Natural look.</p>
                    <p class="font-serif text-xl text-gold-300 italic">Carefree life.</p>
                </div>
            </div>
        </div>
        <div class="lg:col-span-6" data-reveal>
            <p class="eyebrow mb-4 text-gold-300 before:bg-gold-300">Hair Regain Clinic</p>
            <h2 class="heading-lg text-white">Wigs, patches &amp; hair solutions</h2>
            <p class="mt-6 text-lg text-burgundy-50/85">{{ \Illuminate\Support\Str::of(content('hair_regain.intro'))->explode("\n")->filter()->first() }}</p>
            <ul class="mt-8 grid gap-2 sm:grid-cols-2">
                @foreach ([["Men's hair patches", 'hair-patches'], ["Women's hair toppers", 'hair-patches'], ['Natural & synthetic wigs', 'hair-wigs'], ['Wigs for chemotherapy', 'hair-wigs'], ['Alopecia solutions', 'hair-wigs'], ['Hair bonding', 'hair-bonding'], ['Hair extensions', 'hair-extensions'], ['Hair loss treatments', 'hair-loss-treatments']] as [$label, $page])
                    <li><a href="{{ route('hair-regain.page', $page) }}" class="group flex items-center justify-between rounded-xl border border-white/10 bg-white/5 px-4 py-3 transition hover:border-gold-300/60 hover:bg-white/10">{{ $label }} <i data-lucide="arrow-right" class="h-4 w-4 text-gold-300 transition-transform group-hover:translate-x-1"></i></a></li>
                @endforeach
            </ul>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('hair-regain.index') }}" class="btn-gold">Visit Hair Regain <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                <a href="{{ route('hair-regain.index') }}#wig-enquiry" class="btn-outline-light"><i data-lucide="send" class="h-4 w-4"></i> Wig enquiry</a>
            </div>
        </div>
    </div>
</section>

{{-- ================= 10. FEATURED PRODUCTS ================= --}}
@if ($featuredProducts->isNotEmpty())
<section class="section">
    <div class="container-site">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-6 lg:mb-10">
            <x-section-heading eyebrow="Arogya Mantra Products" title="Featured Ayurvedic products" subtitle="Prepared under the guidance of Dr. Vrushali Maisekar." :center="false" class="!mb-0" />
            <a href="{{ route('shop.index') }}" class="btn-secondary" data-reveal>View all products <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
        </div>
        {{-- Four cards fit on desktop; the rest are reached by scrolling sideways (touch, trackpad or the scrollbar). --}}
        <div class="product-rail" data-reveal-stagger role="region" aria-label="Featured products, scroll sideways for more" tabindex="0">
            @foreach ($featuredProducts as $product)
                <div class="product-rail-item"><x-product-card :product="$product" /></div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= 11. WHY CHOOSE ================= --}}
<section class="section bg-cream/70">
    <div class="container-site">
        <x-section-heading eyebrow="Our Strengths" title="Why choose Arogya Mantra?" />
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
            @foreach ([['stethoscope', 1], ['users', 2], ['sprout', 3], ['shield-check', 4]] as [$icon, $n])
                <div class="card card-hover group relative overflow-hidden p-7 lg:p-8" data-reveal>
                    <span class="absolute top-6 right-7 font-serif text-6xl leading-none text-gold-400/45 transition-colors duration-500 group-hover:text-gold-500/70" aria-hidden="true">0{{ $n }}</span>
                    <span class="relative inline-flex rounded-2xl bg-burgundy-600 p-3 text-white shadow-soft transition-transform duration-300 group-hover:-rotate-6"><i data-lucide="{{ $icon }}" class="h-6 w-6"></i></span>
                    <h3 class="relative mt-6 font-serif text-2xl">{{ content("why.$n.title") }}</h3>
                    <p class="relative mt-3 text-base text-ink-soft">{{ content("why.$n.body") }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 12. GALLERY ================= --}}
@if ($gallery->isNotEmpty())
<section class="section">
    <div class="container-site">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-6 lg:mb-10">
            <x-section-heading eyebrow="Gallery" title="A glimpse of Arogya Mantra" :center="false" class="!mb-0" />
            <a href="{{ route('gallery') }}" class="link-arrow" data-reveal>View the gallery <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
        </div>
        {{-- 7 tiles fill the 4×3 bento exactly: tile 1 is 2×2 (cols 1-2), tile 3 is 1×2 (col 4), the last tile is 2×1 (cols 3-4 of row 3). Dense flow backfills any gap if the count changes. --}}
        <div class="grid auto-rows-[10rem] grid-cols-2 gap-3 sm:auto-rows-[12rem] sm:gap-4 md:grid-flow-row-dense md:grid-cols-4" data-reveal-stagger>
            @foreach ($gallery as $i => $g)
                <a href="{{ route('gallery') }}" class="photo-edge group overflow-hidden rounded-[1.25rem] bg-cream {{ $i === 0 ? 'col-span-2 row-span-2' : '' }} {{ $i === 2 ? 'md:row-span-2' : '' }} {{ $loop->last && $loop->count === 7 ? 'md:col-span-2' : '' }}" data-reveal>
                    <x-picture :src="$g->image" :alt="$g->alt ?: $g->title" sizes="{{ $i === 0 ? '(min-width:768px) 50vw, 100vw' : '(min-width:768px) 25vw, 50vw' }}" class="transition-transform duration-700 group-hover:scale-105" />
                    <span class="absolute inset-0 flex items-end bg-gradient-to-t from-ink/70 via-transparent to-transparent p-4 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                        <span class="text-sm font-medium text-white">{{ $g->title }}</span>
                    </span>
                    @if ($g->is_demo_image)<x-demo-chip class="!right-2 !bottom-2 !px-2" label="Representative" />@endif
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= 13. TESTIMONIALS (genuine approved only; otherwise clearly labelled samples if enabled) ================= --}}
<section class="section bg-white">
    <div class="container-site">
        <x-section-heading eyebrow="Feedback from clients" title="In their words" />
        @php $shown = $testimonials->isNotEmpty() ? $testimonials : $sampleTestimonials; $isSampleSet = $testimonials->isEmpty(); @endphp
        @if ($shown->isNotEmpty())
            @if ($isSampleSet)
                <p class="mx-auto -mt-6 mb-10 flex max-w-2xl items-center justify-center gap-2 rounded-full border border-dashed border-gold-500 bg-gold-300/15 px-4 py-2 text-center text-sm text-gold-600" data-reveal>
                    <i data-lucide="info" class="h-4 w-4 shrink-0"></i> Sample placeholders for the website demonstration — not real patient reviews.
                </p>
            @endif
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-reveal-stagger>
                @foreach ($shown as $t)
                    <figure class="card card-hover relative flex flex-col p-8 {{ $isSampleSet ? 'border-dashed' : '' }}" data-reveal>
                        @if ($isSampleSet)<span class="badge-sample absolute top-5 right-5">Sample</span>@endif
                        <i data-lucide="quote" class="h-8 w-8 text-gold-400"></i>
                        <blockquote class="mt-4 flex-1 text-ink-soft">{{ $t->content }}</blockquote>
                        <figcaption class="mt-6 flex items-center gap-3 border-t border-beige pt-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-burgundy-50 font-serif text-lg text-burgundy-700">{{ mb_substr($t->name, 0, 1) }}</span>
                            <span><span class="block font-medium">{{ $t->name }}</span><span class="block text-sm text-ink-muted">{{ collect([$t->service, $t->location])->filter()->implode(' · ') }}</span></span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @else
            <p class="mx-auto max-w-xl text-center text-ink-muted" data-reveal>Patient and client stories will be shared here, with their consent.</p>
        @endif
    </div>
</section>

{{-- ================= PROMO (admin banner) ================= --}}
@if ($promo)
<section class="pt-12 lg:pt-16">
    <div class="container-site">
        <div class="grid items-stretch overflow-hidden rounded-[2rem] bg-cream lg:grid-cols-2" data-reveal>
            <div class="img-zoom relative aspect-[4/3] lg:aspect-auto lg:min-h-[24rem]">
                <x-picture :src="$promo->image" :alt="$promo->title" sizes="(min-width:1024px) 50vw, 100vw" class="absolute inset-0" />
                @if ($promo->is_demo_image)<x-demo-chip />@endif
            </div>
            <div class="flex flex-col justify-center p-8 lg:p-14">
                <p class="eyebrow mb-3">Gifting</p>
                <h2 class="heading-md">{{ $promo->title }}</h2>
                <p class="mt-4 text-ink-soft">{{ $promo->subtitle }}</p>
                @if ($promo->button_link)<a href="{{ $promo->button_link }}" class="btn-primary mt-8 self-start">{{ $promo->button_text ?: 'Learn more' }}</a>@endif
            </div>
        </div>
    </div>
</section>
@endif

{{-- ================= 14. BLOG ================= --}}
@if ($posts->isNotEmpty())
<section class="section">
    <div class="container-site">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-6 lg:mb-10">
            <x-section-heading eyebrow="Wellness insights" title="From our blog" :center="false" class="!mb-0" />
            <a href="{{ route('blog.index') }}" class="link-arrow" data-reveal>All articles <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
        </div>
        <div class="grid gap-8 md:grid-cols-3" data-reveal-stagger>
            @foreach ($posts as $post)
                @include('blog.partials.card', ['post' => $post])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= 15. APPOINTMENT CTA ================= --}}
<x-cta-band />

{{-- ================= 16. CONTACT ================= --}}
<section class="pb-12 lg:pb-16">
    <div class="container-site">
        <div class="grid overflow-hidden rounded-[1.5rem] bg-white shadow-soft ring-1 ring-beige/70 ring-inset lg:grid-cols-12 lg:rounded-[2rem]" data-reveal>
            <div class="relative min-h-60 lg:col-span-5">
                <x-picture :src="$photo('home.contact.image', 'images/optimized/gift-hamper-table.webp')" alt="Consultation desk" sizes="(min-width:1024px) 40vw, 100vw" class="absolute inset-0" />
                @if ($isDemo('home.contact.image'))<x-demo-chip />@endif
            </div>
            <div class="grid gap-6 p-8 sm:grid-cols-2 lg:col-span-7 lg:p-12">
                <div class="sm:col-span-2">
                    <p class="eyebrow mb-3">Visit the clinic</p>
                    <h2 class="heading-md">We are here to help</h2>
                </div>
                <div class="flex items-start gap-4"><span class="rounded-full bg-burgundy-50 p-3 text-burgundy-600"><i data-lucide="map-pin" class="h-5 w-5"></i></span><div><p class="font-medium">Visit</p><p class="text-ink-soft whitespace-pre-line">{{ setting('address_line') }}</p></div></div>
                <div class="flex items-start gap-4"><span class="rounded-full bg-burgundy-50 p-3 text-burgundy-600"><i data-lucide="phone" class="h-5 w-5"></i></span><div><p class="font-medium">Call</p>@if (setting('phone'))<a class="text-ink-soft hover:text-burgundy-700" href="tel:{{ preg_replace('/[^\d+]/', '', setting('phone')) }}">{{ setting('phone') }}</a>@else<p class="text-ink-soft">See contact page</p>@endif</div></div>
                <div class="flex items-start gap-4 sm:col-span-2"><span class="rounded-full bg-burgundy-50 p-3 text-burgundy-600"><i data-lucide="clock" class="h-5 w-5"></i></span><div><p class="font-medium">Consultations</p><p class="text-ink-soft">{{ setting('opening_hours') ?: setting('appointment_note') }}</p></div></div>
                <div class="flex flex-wrap gap-3 sm:col-span-2">
                    <a href="{{ route('contact') }}" class="btn-primary btn-sm">Contact us</a>
                    @if (whatsapp_link())<a href="{{ whatsapp_link('Hello Arogya Mantra, I would like to know more.') }}" target="_blank" rel="noopener" class="btn-secondary btn-sm"><i data-lucide="message-circle" class="h-4 w-4"></i> WhatsApp</a>@endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
