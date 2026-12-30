@extends('layouts.app')

@section('meta_description', setting('meta_description'))

@php
    // Section photographs are editable under Admin → Website content.
    $photo = fn (string $key, string $fallback = '') => content($key) ?: $fallback;
    [$titleA, $titleB] = array_pad(explode('.', content('home.hero.title', 'Ancient Wisdom. Modern Wellness.'), 2), 2, '');

    // Hero slideshow. Every line of copy comes from the matching page of this website; photos are the same
    // ones those pages use (editable under Admin → Website content). Slide 1 is the original home hero.
    $heroSlides = [
        [
            'eyebrow' => content('home.hero.eyebrow'),
            'title' => [$titleA.'.', trim($titleB)],
            'text' => content('home.hero.subtitle'),
            'image' => $photo('home.hero.image', 'images/optimized/abhyanga-tail-wood.webp'),
            'primary' => ['Book an Appointment', route('appointment.create').'#appointment-form', 'calendar'],
            'secondary' => ['Explore our services', '#specialities'],
            'link' => '#specialities',
            'chips' => [['Panchakarma', route('treatments.panchakarma')], ['Yoga Therapy', route('treatments.yoga')], ['Skinergy', route('skinergy.index')], ['Hair Regain', route('hair-regain.index')]],
        ],
        [
            'eyebrow' => 'Treatments',
            'title' => [content('home.slide2.title_1', 'Ayurveda &'), content('home.slide2.title_2', 'Panchakarma.')],
            'text' => content('home.slide2.text', \Illuminate\Support\Str::of(content('panchakarma.intro'))->before('. ')->finish('.')->toString()),
            'image' => $photo('panchakarma.hero_image', 'images/optimized/abhyanga-tail-wood.webp'),
            'primary' => ['Explore Panchakarma', route('treatments.panchakarma'), 'leaf'],
            'secondary' => ['Book an Appointment', route('appointment.create').'#appointment-form'],
            'link' => route('treatments.panchakarma'),
            'chips' => [['Panchabhoutik Chikitsa', route('treatments.panchabhoutik')], ['Panchakarma', route('treatments.panchakarma')], ['Yoga Therapy', route('treatments.yoga')]],
        ],
        [
            'eyebrow' => 'Skinergy',
            'title' => [content('home.slide3.title_1', 'Skinergy.'), content('home.slide3.title_2', content('skinergy.tagline', 'The Soundarya Mantra').'.')],
            'text' => content('home.slide3.text', 'Skin and cosmetology care — pimples, pigmentation, dark circles, skin sagging, hair loss and dandruff.'),
            'image' => $photo('skinergy.hero_image', 'images/optimized/kumkumadi-cream.webp'),
            'primary' => ['Explore Skinergy', route('skinergy.index'), 'sparkles'],
            'secondary' => ['Book an Appointment', route('appointment.create').'#appointment-form'],
            'link' => route('skinergy.index'),
            'chips' => [['Skin Treatments', route('skinergy.page', 'skin-treatments')], ['Hair Treatments', route('skinergy.page', 'hair-treatments')], ['Advanced Facilities', route('skinergy.page', 'facilities')]],
        ],
        [
            'eyebrow' => 'Hair Regain Clinic',
            'title' => [content('home.slide4.title_1', 'Natural look.'), content('home.slide4.title_2', 'Carefree life.')],
            'text' => content('home.slide4.text', 'Solutions for hair loss, balding in men and women, alopecia areata and dandruff — wigs, patches, toppers, bonding and extensions, with a natural look.'),
            'image' => $photo('hair_regain.hero_image'),
            'primary' => ['Explore Hair Regain', route('hair-regain.index'), 'scissors'],
            'secondary' => ['Book an Appointment', route('appointment.create').'#appointment-form'],
            'link' => route('hair-regain.index'),
            'chips' => [['Hair Wigs', route('hair-regain.page', 'hair-wigs')], ['Hair Patches', route('hair-regain.page', 'hair-patches')], ['Hair Bonding', route('hair-regain.page', 'hair-bonding')], ['Hair Extensions', route('hair-regain.page', 'hair-extensions')]],
        ],
        [
            'eyebrow' => 'Our core approach',
            'title' => [content('home.slide_panchabhoutik.title_1', 'Panchabhoutik'), content('home.slide_panchabhoutik.title_2', 'Chikitsa.')],
            'text' => content('home.slide_panchabhoutik.text', 'Treatment based on the five elements — with the minimum dosage of medicine and attention to the root cause.'),
            'image' => $photo('panchabhoutik.hero_image', 'images/demo/herbal-preparation.webp'),
            'primary' => ['Explore Panchabhoutik', route('treatments.panchabhoutik'), 'sprout'],
            'secondary' => ['Book an Appointment', route('appointment.create').'#appointment-form'],
            'link' => route('treatments.panchabhoutik'),
            'chips' => [['Panchakarma', route('treatments.panchakarma')], ['Yoga Therapy', route('treatments.yoga')]],
        ],
        [
            'eyebrow' => 'Shop',
            'title' => [content('home.slide5.title_1', 'Ayurvedic Products.'), content('home.slide5.title_2', 'Prepared by Arogya Mantra.')],
            'text' => content('home.slide5.text', 'Ayurvedic oils, preparations, skin care and hair care — prepared by Arogya Mantra.'),
            'image' => $photo('home.slide5.image', 'images/optimized/gift-kit-products.webp'),
            'primary' => ['Shop all products', route('shop.index'), 'shopping-bag'],
            'secondary' => ['Book an Appointment', route('appointment.create').'#appointment-form'],
            'link' => route('shop.index'),
            'chips' => [['Ayurvedic Products', route('shop.collection', 'ayurvedic')], ['Hair Care', route('shop.collection', 'hair-care')], ['Skin Care', route('shop.collection', 'skin-care')], ['Hair Wigs & Patches', route('shop.collection', 'wigs-patches')]],
        ],
    ];
    $heroSlides = array_values(array_filter($heroSlides, fn (array $slide): bool => filled($slide['image'])));
@endphp

@section('content')
{{-- ================= 1. HERO (full-width slideshow) ================= --}}
<section class="hero-photo" x-data="heroCarousel({{ count($heroSlides) }})"
         @focusin="focused = $event.target.matches(':focus-visible')" @focusout="focused = false"
         role="region" aria-roledescription="carousel" aria-label="Arogya Mantra highlights">
    <div x-ref="track" class="hero-carousel-track" :style="{ transform: `translateX(-${index * 100}%)`, transition: jumping ? 'none' : '' }" @transitionend.self="loopBack()">
        @foreach ($heroSlides as $i => $slide)
            <div class="hero-carousel-slide" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count($heroSlides) }}"
                 @if ($i > 0) aria-hidden="true" inert @endif :aria-hidden="index !== {{ $i }}" :inert="index !== {{ $i }}">
                {{-- A click anywhere on the slide opens its page (keyboard users use the slide's own buttons). --}}
                <a href="{{ $slide['link'] }}" class="hero-carousel-link" tabindex="-1" aria-hidden="true"></a>
                <div class="hero-media" aria-hidden="true">
                    <x-picture :src="$slide['image']" alt="" sizes="100vw" :eager="$i === 0" />
                </div>
                <div class="hero-scrim" aria-hidden="true"></div>

                <div class="container-site relative flex items-center pt-12 pb-16 sm:pt-16 sm:pb-20 lg:min-h-[min(660px,calc(100svh-var(--header-h)))] lg:pt-14 lg:pb-14 xl:pt-9 xl:pb-12">
                    <div class="lg:w-7/12">
                        <p class="eyebrow text-gold-300 before:bg-gold-300 {{ $i === 0 ? 'animate-fade-in' : '' }}">{{ $slide['eyebrow'] }}</p>
                        <{{ $i === 0 ? 'h1' : 'h2' }} class="heading-2xl mt-6 {{ $i === 0 ? 'animate-fade-up' : '' }}" @if ($i === 0) style="animation-delay:120ms" @endif>
                            {{ $slide['title'][0] }}<br><em class="font-medium text-gold-300 italic">{{ $slide['title'][1] }}</em>
                        </{{ $i === 0 ? 'h1' : 'h2' }}>
                        <p class="mt-6 max-w-xl text-lg leading-relaxed text-burgundy-50/90 {{ $i === 0 ? 'animate-fade-up' : '' }}" @if ($i === 0) style="animation-delay:240ms" @endif>{{ $slide['text'] }}</p>
                        <div class="mt-10 flex flex-wrap gap-3 {{ $i === 0 ? 'animate-fade-up' : '' }}" @if ($i === 0) style="animation-delay:360ms" @endif>
                            <a href="{{ $slide['primary'][1] }}" class="btn-gold"><i data-lucide="{{ $slide['primary'][2] }}" class="h-4 w-4"></i> {{ $slide['primary'][0] }}</a>
                            <a href="{{ $slide['secondary'][1] }}" class="btn-outline-light">{{ $slide['secondary'][0] }} <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                        </div>
                        <ul class="mt-10 flex flex-wrap gap-2 {{ $i === 0 ? 'animate-fade-up' : '' }}" @if ($i === 0) style="animation-delay:480ms" @endif aria-label="{{ $slide['eyebrow'] }} links">
                            @foreach ($slide['chips'] as [$label, $url])
                                <li><a href="{{ $url }}" class="chip-dark transition hover:border-gold-300 hover:text-white">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if (count($heroSlides) > 1)
        <div class="hero-carousel-nav">
            <div class="container-site flex justify-end gap-3">
                <button type="button" @click="previous()" aria-label="Previous slide"><i data-lucide="arrow-left" class="h-5 w-5"></i></button>
                <button type="button" @click="next()" aria-label="Next slide"><i data-lucide="arrow-right" class="h-5 w-5"></i></button>
            </div>
        </div>
    @endif
</section>

{{-- ================= 3. SPECIALITIES ================= --}}
<section id="specialities" class="section scroll-mt-28">
    <div class="container-site">
        <x-section-heading eyebrow="Our Specialities" title="Care for body, mind, skin and hair" subtitle="Four specialities under one roof, each guided by Dr. Vrushali Maisekar." />
        @php
            $specialities = [
                ['Ayurveda & Panchakarma', 'Panchabhoutik Chikitsa, Agni-centred care and classical Panchakarma therapies.', route('treatments.panchakarma'), $photo('home.speciality.panchakarma.image', 'images/demo/panchakarma-abhyanga.webp')],
                ['Yoga Therapy', 'Special batches for PCOD, menopause, face yoga and weight loss.', route('treatments.yoga'), $photo('yoga.hero_image')],
                ['Skinergy', 'The Soundarya Mantra — skin and hair concerns with modern and Ayurvedic care.', route('skinergy.index'), 'images/optimized/kumkumadi-cream.webp'],
                ['Hair Regain', 'Hair loss solutions — wigs, patches, toppers, bonding and extensions.', route('hair-regain.index'), $photo('home.speciality.hair_regain.image', 'images/demo/hair-wig-styling-mannequin.webp')],
            ];
        @endphp
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
            @foreach ($specialities as $i => [$t, $d, $u, $img])
                <a href="{{ $u }}" class="image-card aspect-[3/4] min-h-[26rem] w-full flex-col justify-end p-6 sm:min-h-0" data-reveal>
                    @if ($img)
                        <x-picture :src="$img" :alt="$t" sizes="(min-width:1024px) 300px, (min-width:640px) 45vw, 92vw" />
                    @else
                        <div class="image-card-media bg-gradient-to-br from-burgundy-700 to-burgundy-900"></div>
                    @endif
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
                </div>
            </div>
        </div>
        <div class="lg:col-span-7" data-reveal>
            <p class="eyebrow mb-4">Our core approach</p>
            <h2 class="heading-lg">Panchabhoutik Chikitsa</h2>
            <p class="mt-6 text-lg text-ink-soft">{{ \Illuminate\Support\Str::of(content('panchabhoutik.intro'))->explode("\n")->filter()->first() }}</p>
            <ul class="mt-8 flex flex-wrap justify-center gap-2 text-center" aria-label="The five elements">
                @foreach ([['mountain', 'Prithvi', 'Earth'], ['droplet', 'Jal', 'Water'], ['flame', 'Agni', 'Fire'], ['wind', 'Vayu', 'Air'], ['orbit', 'Akash', 'Space']] as [$icon, $sk, $en])
                    <li class="group w-[calc((100%-1rem)/3)] rounded-2xl border border-beige bg-white px-1 py-4 transition min-[480px]:w-[calc((100%-2rem)/5)] duration-300 hover:-translate-y-1 hover:border-gold-400 hover:shadow-soft">
                        <i data-lucide="{{ $icon }}" class="mx-auto h-6 w-6 text-burgundy-600 transition-transform duration-300 group-hover:scale-110"></i>
                        <p class="mt-2 font-serif text-base leading-tight sm:text-lg">{{ $sk }}</p>
                        <p class="text-base tracking-wider text-ink-muted uppercase">{{ $en }}</p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-8 flex flex-wrap gap-3">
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
                @foreach ([['graduation-cap', 'BAMS — Ayurvedic Medicine & Surgery'], ['book-open', 'Trained under the late A. V. Datar Shastri'], ['stethoscope', 'KEM Hospital, Pune — skin department'], ['award', 'Lectures at national & international forums']] as [$i, $t])
                    <li class="flex items-start gap-3 rounded-2xl border border-beige/80 bg-white/70 p-4"><span class="rounded-full bg-burgundy-50 p-2 text-burgundy-600"><i data-lucide="{{ $i }}" class="h-4 w-4"></i></span><span class="pt-1 text-base">{{ $t }}</span></li>
                @endforeach
            </ul>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('about.doctor') }}" class="btn-primary">Read full profile <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                <a href="{{ route('appointment.create').'#appointment-form' }}" class="btn-secondary"><i data-lucide="calendar" class="h-4 w-4"></i> Book a consultation</a>
            </div>
        </div>
    </div>
</section>

{{-- ================= 7. PANCHAKARMA & YOGA HIGHLIGHTS ================= --}}
<section class="section">
    <div class="container-site">
        <x-section-heading eyebrow="Therapies & Programs" title="Panchakarma and Yoga Therapy" subtitle="Classical Ayurvedic therapies and therapeutic yoga, planned for you after a consultation with the doctor." />
        <div class="grid gap-6 lg:grid-cols-2" data-reveal-stagger>
            @foreach ([
                ['Panchakarma', $counts['panchakarma'].' classical therapies', 'home.panchakarma.image', $featuredTreatments, route('treatments.panchakarma'), 'All Panchakarma therapies'],
                ['Yoga Therapy', 'Special batches for specific needs', 'home.yoga.image', $yogaBatches, route('treatments.yoga'), 'Explore Yoga Therapy'],
            ] as [$title, $sub, $key, $items, $url, $cta])
                <article class="image-card min-h-[24rem] flex-col justify-end p-7 sm:min-h-[28rem] sm:p-9" data-reveal>
                    @if (content($key))<x-picture :src="content($key)" :alt="$title" sizes="(min-width:1024px) 620px, 94vw" />@else<div class="image-card-media bg-gradient-to-br from-leaf-700 to-burgundy-900"></div>@endif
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

{{-- ================= PROGRAMS ================= --}}
<section id="programs" class="section scroll-mt-28 bg-white">
    <div class="container-site">
        <x-section-heading eyebrow="Programs" title="Complete care, planned as one program" subtitle="For your wedding, for women's health and for weight loss — each begins with a consultation." />
        <div class="grid gap-6 lg:grid-cols-3" data-reveal-stagger>
            @foreach ($programs as $program)<x-program-card :program="$program" />@endforeach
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
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('skinergy.index') }}" class="btn-primary">Discover Skinergy <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                <a href="{{ route('skinergy.page', 'facilities') }}" class="btn-secondary">Advanced facilities</a>
            </div>
        </div>
        <div class="relative mb-8 lg:col-span-6" data-reveal>
            <div class="photo-edge ml-auto aspect-[5/4] w-[88%] overflow-hidden rounded-[1.5rem] shadow-lift lg:rounded-[2rem]" data-reveal="image">
                <x-picture :src="$photo('home.skinergy.image', 'images/optimized/kumkumadi-cream.webp')" alt="Skinergy Clinic treatment room" sizes="(min-width:1024px) 540px, 85vw" />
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
            </div>
            <div class="col-span-2 flex flex-col gap-4 pt-12">
                <div class="photo-edge aspect-[3/4] overflow-hidden rounded-[1.5rem] shadow-lift">
                    <x-picture :src="$photo('home.hair_regain.image_2')" alt="Hair Regain Clinic styling station" sizes="(min-width:1024px) 220px, 36vw" />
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
            <div class="mt-8 flex flex-wrap gap-3">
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
        {{-- Five cards fit on desktop; the row glides left at a constant speed and loops endlessly. --}}
        <div x-data="productSlider({{ $featuredProducts->count() }})" class="product-slider" data-reveal
             @focusin="focused = $event.target.matches(':focus-visible')" @focusout="focused = false"
             role="region" aria-roledescription="carousel" aria-label="Featured products">
            <div x-ref="track" class="product-slider-track">
                @foreach ($featuredProducts as $product)
                    <div class="product-slider-item"><x-product-card :product="$product" /></div>
                @endforeach
                @if ($featuredProducts->count() > 1)
                    {{-- Same cards again, so the row can keep moving forward into the first card. --}}
                    @foreach ($featuredProducts as $product)
                        <div class="product-slider-item" aria-hidden="true" data-slider-copy><x-product-card :product="$product" /></div>
                    @endforeach
                @endif
            </div>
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

{{-- ================= 13. TESTIMONIALS (genuine approved only; otherwise demo reviews if enabled) ================= --}}
<section class="section bg-white">
    <div class="container-site">
        @php
            $isSampleSet = $testimonials->isEmpty() && $sampleTestimonials->isNotEmpty();
            $shown = $isSampleSet ? $sampleTestimonials : $testimonials;
        @endphp
        <x-section-heading eyebrow="Feedback from clients" title="In their words" />
        @if ($shown->isNotEmpty())
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-reveal-stagger>
                @foreach ($shown as $t)
                    <figure class="card card-hover relative flex flex-col p-8 {{ $isSampleSet ? 'border-dashed' : '' }}" data-reveal>
                        <i data-lucide="quote" class="h-8 w-8 text-gold-400"></i>
                        {{-- Fixed-height text: a long review shows "Read more", which lets it scroll inside the card (the card never grows). --}}
                        <div class="mt-4 flex-1" x-data="{ expanded: false, long: false }"
                             x-init="$nextTick(() => long = $refs.text.scrollHeight > $refs.text.clientHeight + 2)">
                            <blockquote x-ref="text" class="review-text" :class="{ 'is-expanded': expanded, 'is-clamped': long && ! expanded }" tabindex="-1">{{ $t->content }}</blockquote>
                            <button type="button" x-cloak x-show="long" class="review-toggle"
                                    @click="expanded = ! expanded; if (! expanded) $refs.text.scrollTop = 0; else $refs.text.focus({ preventScroll: true })"
                                    :aria-expanded="expanded" x-text="expanded ? 'Show less' : 'Read more'">Read more</button>
                        </div>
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
<section class="section">
    <div class="container-site">
        <div class="grid items-stretch overflow-hidden rounded-[2rem] bg-cream lg:grid-cols-2" data-reveal>
            <div class="img-zoom relative aspect-[4/3] lg:aspect-auto lg:min-h-[24rem]">
                <x-picture :src="$promo->image" :alt="$promo->title" sizes="(min-width:1024px) 50vw, 100vw" class="absolute inset-0" />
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
@endsection
