@extends('layouts.app')
@section('title', 'Panchabhoutik Chikitsa — Ayurvedic Treatment in Hadapsar, Pune')
@section('meta_description', 'Panchabhoutik Chikitsa at Arogya Mantra, Hadapsar — Ayurvedic treatment based on the five elements, Agni (digestion), Prakriti Parikshan, Naadi Pariksha and root-cause care.')

@section('content')
<x-page-hero eyebrow="Treatments" title="Panchabhoutik Chikitsa" subtitle="Treatment based on the five elements — with a minimum dosage of medicines and attention to the root cause." image="images/optimized/chyawanprash.webp" bg-key="panchabhoutik.hero_image" :breadcrumbs="['Treatments' => null, 'Panchabhoutik Chikitsa' => null]">
    <a href="{{ route('appointment.create', ['department' => 'ayurveda']) }}" class="btn-primary">Book a consultation</a>
</x-page-hero>

<section class="section">
    <div class="container-site">
        <div class="prose-am max-w-4xl text-lg" data-reveal>{{ content_html('panchabhoutik.intro') }}</div>
        <div class="mt-8" data-reveal>
            <p class="eyebrow mb-4">The Five Elements</p>
            <ul class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5 lg:gap-4">
                @foreach ([['mountain', 'Prithvi', 'Earth'], ['droplet', 'Jal', 'Water'], ['flame', 'Agni', 'Fire'], ['wind', 'Vayu', 'Air'], ['orbit', 'Akash', 'Space']] as [$i, $s, $e])
                    <li class="card flex items-center gap-3 px-5 py-4"><i data-lucide="{{ $i }}" class="h-5 w-5 shrink-0 text-gold-500"></i><span><span class="block font-serif text-2xl leading-tight text-burgundy-700">{{ $s }}</span><span class="text-xs tracking-[0.14em] text-ink-muted uppercase">{{ $e }}</span></span></li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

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

<section class="section">
    <div class="container-site">
        <x-section-heading eyebrow="Conditions" title="Conditions treated at Arogya Mantra" subtitle="These and many such conditions are treated after a detailed consultation." />
        <div class="grid gap-6 md:grid-cols-3" data-reveal-stagger>
            @foreach ($conditions as $service)
                <x-service-card :service="$service" :link="false" />
            @endforeach
        </div>
    </div>
</section>

<x-treatment-products :products="$products" title="Ayurvedic products from our shop" subtitle="Preparations from Arogya Mantra related to the conditions above." />

<x-faq-list :faqs="$faqs" />
<x-cta-band department="ayurveda" />
@endsection
