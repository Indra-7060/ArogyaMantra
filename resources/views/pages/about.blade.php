@extends('layouts.app')
@section('title', 'About Us — Ayurvedic Clinic in Hadapsar, Pune')
@section('meta_description', "About Dr. Maisekar's Arogya Mantra Multispeciality Clinic in Hadapsar, Pune — our clinic, founders and approach to individualised Ayurvedic care.")

@section('content')
<x-page-hero eyebrow="About Us" :title="content('about.clinic.title')" subtitle="Individual care with attention to detail — blending ancient knowledge with modern science." image="images/optimized/abhyanga-tail.webp" bg-key="about.hero_image" :breadcrumbs="['About Us' => null]">
    <a href="{{ route('appointment.create') }}" class="btn-primary">Book an Appointment</a>
    <a href="{{ route('about.doctor') }}" class="btn-secondary">Meet Dr. Vrushali</a>
</x-page-hero>

<section id="clinic" class="scroll-mt-28 py-12 lg:py-16">
    <div class="container-site grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-4" data-reveal>
            <p class="eyebrow mb-4">Our Clinic</p>
            <h2 class="heading-lg">Arogya Mantra Multispeciality Clinic</h2>
        </div>
        <div class="prose-am text-lg lg:col-span-8" data-reveal>{{ content_html('about.clinic.body') }}</div>
    </div>
    @if (content('about.image'))
        <div class="container-site mt-14">
            <div class="photo-edge h-72 overflow-hidden rounded-[1.5rem] shadow-lift sm:h-96 lg:rounded-[2rem]" data-reveal="image">
                <x-picture :src="content('about.image')" alt="Ayurvedic herbal preparation" sizes="(min-width:1280px) 1200px, 94vw" data-parallax="0.05" class="scale-110" />
                @if (content_image_is_demo('about.image'))<x-demo-chip />@endif
            </div>
        </div>
    @endif
</section>

<section class="bg-white py-10 lg:py-14">
    <div class="container-site max-w-4xl text-center" data-reveal>
        <i data-lucide="quote" class="mx-auto h-10 w-10 text-gold-400"></i>
        <p class="mt-6 font-serif text-3xl leading-snug text-ink sm:text-4xl">{{ content('about.philosophy') }}</p>
        <p class="mt-6 text-sm tracking-[0.18em] text-gold-600 uppercase">Our Philosophy</p>
    </div>
</section>

<section id="approach" class="scroll-mt-28 py-12 lg:py-16">
    <div class="container-site grid items-start gap-12 lg:grid-cols-2">
        <div data-reveal>
            <p class="eyebrow mb-4">How we work</p>
            <h2 class="heading-lg">{{ content('about.approach.title') }}</h2>
            <div class="prose-am mt-6 text-lg">{{ content_html('about.approach.body') }}</div>
        </div>
        <div class="grid grid-cols-2 gap-4" data-reveal-stagger>
            @foreach ([['Prithvi', 'Earth'], ['Jal', 'Water'], ['Agni', 'Fire'], ['Vayu', 'Air'], ['Akash', 'Space']] as $i => [$s, $e])
                <div class="card p-6 {{ $i === 4 ? 'col-span-2' : '' }}" data-reveal>
                    <p class="font-serif text-3xl text-burgundy-600">{{ $s }}</p>
                    <p class="text-sm tracking-[0.14em] text-ink-muted uppercase">{{ $e }}</p>
                </div>
            @endforeach
            <p class="col-span-2 text-sm text-ink-muted" data-reveal>The five elements (Panchamahabhuta) form the basis of Panchabhoutik Chikitsa. <a class="text-burgundy-700 underline" href="{{ route('treatments.panchabhoutik') }}">Learn more</a></p>
        </div>
    </div>
</section>

<section id="founders" class="scroll-mt-28 bg-texture py-12 lg:py-16">
    <div class="container-site">
        <x-section-heading eyebrow="Know the Founders" title="Our Founders" :subtitle="content('about.founders.intro')" />
        <div class="grid gap-8 md:grid-cols-2" data-reveal-stagger>
            @foreach ([['Dr. Vrushali Maisekar', 'Founder & Primary Consultant', 'about.founders.vrushali', 'doctor.photo', 'stethoscope', route('about.doctor')], ['Kailash Maisekar', 'Co-founder', 'about.founders.kailash', null, 'users', null]] as [$name, $role, $key, $photo, $icon, $link])
                <article class="card flex flex-col gap-6 p-8 sm:flex-row" data-reveal>
                    <div class="aspect-square w-32 shrink-0 self-start overflow-hidden rounded-2xl">
                        @if ($photo && content($photo))<img src="{{ media_url(content($photo)) }}" alt="{{ $name }}" class="h-full w-full object-cover" loading="lazy">@else<x-image-placeholder :label="$name" variant="monogram" />@endif
                    </div>
                    <div>
                        <h3 class="font-serif text-2xl">{{ $name }}</h3>
                        <p class="text-sm text-gold-600">{{ $role }}</p>
                        <p class="mt-3 text-ink-soft">{{ content($key) }}</p>
                        @if ($link)<a href="{{ $link }}" class="link-arrow mt-4 text-sm">Full profile <i data-lucide="arrow-right" class="h-4 w-4"></i></a>@endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<x-cta-band />
@endsection
