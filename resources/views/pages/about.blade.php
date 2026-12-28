@extends('layouts.app')
@section('title', 'About Us — Ayurvedic Clinic in Hadapsar, Pune')
@section('meta_description', "About Dr. Maisekar's Arogya Mantra Multispeciality Clinic in Hadapsar, Pune — our clinic, founders and approach to individualised Ayurvedic care.")

@section('content')
<x-page-hero eyebrow="About Us" :title="content('about.clinic.title')" subtitle="Individual care with attention to detail — blending ancient knowledge with modern science." image="images/optimized/abhyanga-tail.webp" bg-key="about.hero_image" :breadcrumbs="['About Us' => null]">
    <a href="{{ route('appointment.create').'#appointment-form' }}" class="btn-primary">Book an Appointment</a>
    <a href="{{ route('about.doctor') }}" class="btn-secondary">Meet Dr. Vrushali</a>
</x-page-hero>

<section id="clinic" class="section scroll-mt-28">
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
                <x-picture :src="content('about.image')" alt="Ayurvedic preparations by Arogya Mantra" sizes="(min-width:1280px) 1200px, 94vw" data-parallax="0.05" class="scale-110" />
            </div>
        </div>
    @endif
</section>

{{-- Real photographs of the clinic, supplied by the client. Tap a photo to see it larger. --}}
@php
    // Editable under Admin → Website content → About ("Inside the clinic — photo N"). Empty photos and the photo already used in the page header are skipped.
    $clinicPhotos = collect(\Database\Seeders\EditableSlidesAndPhotosSeeder::CLINIC_PHOTOS)
        ->map(fn (array $default, int $i): array => [
            content('about.inside.'.($i + 1).'.image', "images/optimized/{$default[0]}.webp"),
            content('about.inside.'.($i + 1).'.caption', $default[1]),
        ])
        ->filter(fn (array $photo): bool => filled(media_url($photo[0])) && $photo[0] !== content('about.hero_image'));
@endphp
<section id="inside" class="section scroll-mt-28 bg-texture" x-data="{ lightbox: null }">
    <div class="container-site">
        <x-section-heading eyebrow="Inside the clinic" title="A look around Arogya Mantra" subtitle="Our clinic in Hadapsar, Pune, home to Arogya Mantra, Skinergy and Hair Regain under one roof." />
        {{-- Flex-wrap so a short last row is centred. --}}
        <div class="flex flex-wrap justify-center gap-3 sm:gap-4 lg:gap-5" data-reveal-stagger>
            @foreach ($clinicPhotos as [$image, $caption])
                @php
                    $full = media_url($image);
                @endphp
                <figure class="group w-[calc((100%-0.75rem)/2)] sm:w-[calc((100%-1rem)/2)] lg:w-[calc((100%-3.75rem)/4)]" data-reveal>
                    <button type="button" class="block w-full overflow-hidden rounded-2xl shadow-soft focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:outline-none"
                            @click="lightbox = { src: '{{ $full }}', alt: @js($caption) }" aria-label="View larger: {{ $caption }}">
                        <x-picture :src="$image" :alt="$caption.' at Dr. Maisekar\'s Arogya Mantra, Hadapsar'" sizes="(min-width:1280px) 320px, (min-width:1024px) 23vw, 46vw"
                                   width="765" height="1020" class="aspect-[3/4] h-auto w-full object-cover transition duration-500 group-hover:scale-[1.03]" />
                    </button>
                    <figcaption class="mt-2.5 text-center text-sm text-ink-soft">{{ $caption }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>

    <div x-cloak x-show="lightbox" x-transition.opacity class="fixed inset-0 z-[70] flex items-center justify-center bg-ink/85 p-4" @click="lightbox = null" @keydown.escape.window="lightbox = null" role="dialog" aria-modal="true" aria-label="Clinic photo">
        <figure class="relative" @click.stop>
            <template x-if="lightbox"><img :src="lightbox.src" :alt="lightbox.alt" class="max-h-[85vh] max-w-full rounded-2xl shadow-lift"></template>
            <figcaption class="mt-3 text-center text-sm text-white/85"><span x-text="lightbox?.alt"></span></figcaption>
        </figure>
        <button type="button" @click="lightbox = null" class="absolute top-5 right-5 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" aria-label="Close"><i data-lucide="x" class="h-6 w-6"></i></button>
    </div>
</section>

<section class="section bg-white">
    <div class="container-site max-w-4xl text-center" data-reveal>
        <i data-lucide="quote" class="mx-auto h-10 w-10 text-gold-400"></i>
        <p class="mt-6 font-serif text-3xl leading-snug text-ink sm:text-4xl">{{ content('about.philosophy') }}</p>
        <p class="mt-6 text-sm tracking-[0.18em] text-gold-600 uppercase">Our Philosophy</p>
    </div>
</section>

<section id="approach" class="section scroll-mt-28">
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
                    @if (content('panchabhoutik.element.'.strtolower($s)))<p class="mt-3 text-sm text-ink-soft">{{ content('panchabhoutik.element.'.strtolower($s)) }}</p>@endif
                </div>
            @endforeach
            <p class="col-span-2 text-sm text-ink-muted" data-reveal>The five elements (Panchamahabhuta) form the basis of Panchabhoutik Chikitsa. <a class="text-burgundy-700 underline" href="{{ route('treatments.panchabhoutik') }}">Learn more</a></p>
        </div>
    </div>
</section>

<section id="founders" class="section scroll-mt-28 bg-texture">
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
                        @php
                            $bio = without_client_notes(content($key));
                            // Until the client sends a profile, describe the co-founder from the founders introduction.
                            if ($key === 'about.founders.kailash' && $bio === 'Co-founder of Arogya Mantra.') {
                                $bio = 'Co-founder of Arogya Mantra, the doctor-founded clinic in Hadapsar, Pune, that he built together with Dr. Vrushali Maisekar.';
                            }
                        @endphp
                        <p class="mt-3 text-ink-soft">{{ $bio }}</p>
                        @if ($link)<a href="{{ $link }}" class="link-arrow mt-4 text-sm">Full profile <i data-lucide="arrow-right" class="h-4 w-4"></i></a>@endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<x-cta-band />
@endsection
