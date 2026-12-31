@extends('layouts.app')
@section('title', 'Panchabhoutik Chikitsa — Ayurvedic Treatment in Hadapsar, Pune')
@section('meta_description', 'Panchabhoutik Chikitsa at Arogya Mantra, Hadapsar — Ayurvedic treatment based on the five elements, Agni (digestion), Prakriti Parikshan, Naadi Pariksha and root-cause care.')

@section('content')
<x-page-hero eyebrow="Our core approach" title="Panchabhoutik Chikitsa" subtitle="Treatment based on the five elements — with the minimum dosage of medicine and attention to the root cause." image="images/optimized/chyawanprash.webp" bg-key="panchabhoutik.hero_image" :breadcrumbs="['Panchabhoutik Chikitsa' => null]">
    <a href="{{ route('appointment.create', ['department' => 'ayurveda']) }}" class="btn-primary">Book a consultation</a>
</x-page-hero>

<section class="section">
    <div class="container-site">
        <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
            <div @class(['prose-am text-lg', 'lg:col-span-7' => content('panchabhoutik.glance'), 'lg:col-span-12 max-w-4xl' => ! content('panchabhoutik.glance')]) data-reveal>{{ content_html('panchabhoutik.intro') }}</div>
            @if (content('panchabhoutik.glance'))
                <aside class="card bg-cream/60 p-7 lg:col-span-5 lg:p-8" data-reveal>
                    <p class="eyebrow mb-4">At a glance</p>
                    <ul class="space-y-3.5">
                        @foreach (preg_split('/\R/', content('panchabhoutik.glance')) as $point)
                            @continue(trim(ltrim($point, '- ')) === '')
                            <li class="flex gap-3 text-ink-soft"><i data-lucide="check" class="mt-1 h-4 w-4 shrink-0 text-gold-500"></i><span>{{ trim(ltrim($point, '- ')) }}</span></li>
                        @endforeach
                    </ul>
                </aside>
            @endif
        </div>
        <div class="mt-12" data-reveal>
            <p class="eyebrow mb-4">The Five Elements</p>
            <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5 lg:gap-4">
                @foreach ([['mountain', 'Prithvi', 'Earth'], ['droplet', 'Jal', 'Water'], ['flame', 'Agni', 'Fire'], ['wind', 'Vayu', 'Air'], ['orbit', 'Akash', 'Space']] as [$i, $s, $e])
                    <li class="card flex flex-col gap-3 px-5 py-5">
                        <span class="flex items-center gap-3"><i data-lucide="{{ $i }}" class="h-5 w-5 shrink-0 text-gold-500"></i><span><span class="block font-serif text-2xl leading-tight text-burgundy-700">{{ $s }}</span><span class="text-xs tracking-[0.14em] text-ink-muted uppercase">{{ $e }}</span></span></span>
                        @if (content('panchabhoutik.element.'.strtolower($s)))<span class="text-sm leading-relaxed text-ink-soft">{{ content('panchabhoutik.element.'.strtolower($s)) }}</span>@endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

{{-- The founder and his tribute video (Admin → Website content → "Panchabhoutik — founder …"). The video loads only when played. --}}
@if (content('panchabhoutik.founder.name'))
<section class="section bg-white">
    <div class="container-site grid items-center gap-8 lg:grid-cols-12 lg:gap-14">
        <div @class(['lg:col-span-5' => content('panchabhoutik.founder.video'), 'lg:col-span-12' => ! content('panchabhoutik.founder.video')]) data-reveal>
            <p class="eyebrow mb-4">The founder</p>
            <h2 class="heading-md">{{ content('panchabhoutik.founder.name') }}</h2>
            <div class="prose-am mt-4 text-lg">{{ content_html('panchabhoutik.founder.text') }}</div>
        </div>
        @if (content('panchabhoutik.founder.video'))
            <div class="relative aspect-video overflow-hidden rounded-[var(--radius-card)] bg-ink shadow-soft lg:col-span-7" x-data="{ started: false }" data-reveal>
                <video x-ref="video" class="h-full w-full object-contain" controls :controls="started" playsinline preload="none" @play="started = true"
                       poster="{{ media_url(content('panchabhoutik.founder.image')) }}" aria-label="Tribute video: {{ content('panchabhoutik.founder.name') }}">
                    <source src="{{ media_url(content('panchabhoutik.founder.video')) }}" type="video/mp4">
                </video>
                <button type="button" x-show="! started" x-cloak @click="$refs.video.play()" class="group absolute inset-0 flex items-end p-3 sm:p-5">
                    <span class="inline-flex items-center gap-2 rounded-full bg-burgundy-600 px-4 py-2 text-sm font-medium text-white shadow-lift transition group-hover:bg-burgundy-700 sm:px-5 sm:py-2.5"><i data-lucide="play" class="h-4 w-4 fill-current"></i> Watch the video</span>
                </button>
            </div>
        @endif
    </div>
</section>
@endif

<section class="section bg-texture">
    <div class="container-site grid gap-6 lg:grid-cols-12">
        @if (content('panchabhoutik.image'))
            <div class="photo-edge min-h-72 overflow-hidden rounded-[var(--radius-card)] shadow-soft lg:col-span-4" data-reveal="image">
                <x-picture :src="content('panchabhoutik.image')" alt="Herbs and Ayurvedic ingredients" sizes="(min-width:1024px) 400px, 92vw" class="absolute inset-0" />
            </div>
        @endif
        <div class="grid gap-6 {{ content('panchabhoutik.image') ? 'lg:col-span-8' : 'lg:col-span-12 md:grid-cols-2' }}" data-reveal-stagger>
            <article class="card p-8 lg:p-10" data-reveal>
                <span class="inline-flex rounded-2xl bg-gold-300/30 p-3 text-gold-600"><i data-lucide="flame" class="h-6 w-6"></i></span>
                <h2 class="mt-5 font-serif text-3xl">Agni &amp; Digestion</h2>
                <div class="prose-am mt-4">{{ content_html('panchabhoutik.agni') }}</div>
            </article>
            <article class="card p-8 lg:p-10" data-reveal>
                <span class="inline-flex rounded-2xl bg-leaf-50 p-3 text-leaf-600"><i data-lucide="hand" class="h-6 w-6"></i></span>
                <h2 class="mt-5 font-serif text-3xl">Prakriti Parikshan &amp; Naadi Pariksha</h2>
                <div class="prose-am mt-4">{{ content_html('panchabhoutik.assessment') }}</div>
            </article>
        </div>
    </div>
</section>

@if (content('panchabhoutik.step.1.title'))
<section class="section">
    <div class="container-site">
        <x-section-heading eyebrow="Your consultation" title="How treatment begins" />
        @php $steps = array_filter(range(1, 5), fn (int $n): bool => (bool) content("panchabhoutik.step.{$n}.title")); @endphp
        {{-- Flex-wrap so a short last row is centred; five steps share one row on wide screens. --}}
        <ol class="flex flex-wrap justify-center gap-6" data-reveal-stagger>
            @foreach ($steps as $n)
                <li class="card w-full p-7 sm:w-[calc((100%-1.5rem)/2)] {{ count($steps) === 5 ? 'lg:w-[calc((100%-3rem)/3)] xl:w-[calc((100%-6rem)/5)] xl:p-6' : 'lg:w-[calc((100%-4.5rem)/4)]' }}" data-reveal>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-burgundy-600 font-serif text-lg text-white">{{ $loop->iteration }}</span>
                    <h3 class="mt-5 font-serif text-2xl">{{ content("panchabhoutik.step.{$n}.title") }}</h3>
                    <p class="mt-2 text-ink-soft">{{ content("panchabhoutik.step.{$n}.text") }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endif

<section class="section bg-white">
    <div class="container-site">
        <x-section-heading eyebrow="Conditions" title="Conditions treated at Arogya Mantra" subtitle="These and many other conditions are treated after a detailed consultation." />
        <div class="grid gap-6 md:grid-cols-3" data-reveal-stagger>
            @foreach ($conditions as $service)
                <x-service-card :service="$service" :link="false" />
            @endforeach
            @foreach ($programs as [$program, $icon])
                {{-- A condition card may already show the program's photo; the menopause yoga photo stands in then. --}}
                <x-program-points-card :program="$program" :icon="$icon" :image="$conditions->contains('image', $program['image']) ? 'images/demo/yoga-menopause.webp' : null" />
            @endforeach
        </div>
    </div>
</section>

<x-treatment-products :products="$products" title="Ayurvedic products from our shop" subtitle="Preparations from Arogya Mantra related to the conditions above." />

<x-faq-list :faqs="$faqs" />
<x-cta-band department="ayurveda" />
@endsection
