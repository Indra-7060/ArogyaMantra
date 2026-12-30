@extends('layouts.app')
@section('title', 'Yoga Therapy in Pune — PCOD, Menopause, Face Yoga, Weight Loss')
@section('meta_description', 'Yoga therapy at Arogya Mantra, Hadapsar, Pune, with Dr. Vrushali Maisekar — special batches for PCOD, menopause, face yoga and weight loss.')

@section('content')
<x-page-hero eyebrow="Treatments" title="Yoga Therapy" subtitle="Treating body, mind and soul as a whole — Yoga teaches the balance of every aspect of life." bg-key="yoga.hero_image" :breadcrumbs="['Treatments' => null, 'Yoga Therapy' => null]">
    <a href="{{ route('appointment.create', ['department' => 'yoga']) }}" class="btn-primary">Enquire about a batch</a>
</x-page-hero>

<section class="section">
    <div class="container-site grid items-center gap-12 lg:grid-cols-2">
        <div class="prose-am text-lg" data-reveal>{{ content_html('yoga.intro') }}<div class="mt-6 rounded-2xl border border-beige bg-white p-6">{{ content_html('doctor.yoga') }}</div></div>
        <figure class="image-card min-h-[20rem] flex-col justify-end p-8 text-center lg:min-h-[24rem] lg:p-12" data-reveal>
            @if (content('yoga.image'))<x-picture :src="content('yoga.image')" alt="Yoga therapy session" sizes="(min-width:1024px) 600px, 92vw" />@else<div class="image-card-media bg-gradient-to-br from-burgundy-700 to-burgundy-900"></div>@endif
            <p class="font-serif text-4xl text-white italic sm:text-5xl">“Yoga Samatvam Uchyate”</p>
            <figcaption class="mt-6 text-burgundy-50/90">{{ content('yoga.philosophy') }}</figcaption>
        </figure>
    </div>
</section>

<x-page-guide prefix="yoga.guide" eyebrow="About yoga therapy" :icons="['flower', 'users', 'clipboard-list']" class="bg-texture" background="" />

@if (content('yoga.part.1.title'))
<section class="section bg-white">
    <div class="container-site">
        <x-section-heading eyebrow="In every session" title="What a yoga therapy session includes" />
        <div class="grid gap-6 md:grid-cols-3" data-reveal-stagger>
            @foreach ([1 => 'person-standing', 2 => 'wind', 3 => 'flower-2'] as $n => $icon)
                @continue(! content("yoga.part.{$n}.title"))
                <article class="card p-7 text-center" data-reveal>
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-leaf-50 text-leaf-600"><i data-lucide="{{ $icon }}" class="h-7 w-7"></i></span>
                    <h3 class="mt-5 font-serif text-2xl">{{ content("yoga.part.{$n}.title") }}</h3>
                    <p class="mt-2 text-ink-soft">{{ content("yoga.part.{$n}.text") }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section bg-texture">
    <div class="container-site">
        <x-section-heading eyebrow="Special Batches" title="Yoga sessions designed around your needs" />
        <div class="flex flex-wrap justify-center gap-6" data-reveal-stagger>
            @foreach ($batches as $batch)
                <article class="card card-hover group flex w-full flex-col overflow-hidden sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-4.5rem)/4)]" data-reveal>
                    @if ($batch->image)
                        <div class="relative -mx-px -mt-px aspect-[4/3] overflow-hidden rounded-t-[var(--radius-card)] bg-cream">
                            <x-picture :src="$batch->image" :alt="$batch->name" sizes="(min-width:1024px) 300px, (min-width:640px) 45vw, 92vw" class="transition-transform duration-700 group-hover:scale-105" />
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-7">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-leaf-50 text-leaf-600"><i data-lucide="{{ $batch->icon ?: 'flower' }}" class="h-6 w-6"></i></span>
                        <h3 class="mt-5 font-serif text-2xl">{{ $batch->name }}</h3>
                        <p class="mt-2 text-base text-ink-soft">{{ $batch->short_description }}</p>
                        <a href="{{ route('appointment.create', ['department' => 'yoga', 'treatment' => $batch->name]) }}" class="link-arrow mt-auto pt-5 text-sm">Enquire <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<x-visit-steps prefix="yoga" eyebrow="How it works" title="From enquiry to home practice" />

<section class="section">
    <div class="container-site grid gap-10 lg:grid-cols-12">
        <div class="lg:sticky lg:top-28 lg:col-span-5 lg:self-start" data-reveal>
            <p class="eyebrow mb-4">Session Enquiry</p>
            <h2 class="heading-lg">Join a yoga batch</h2>
            <p class="mt-4 text-ink-soft">Tell us which batch interests you. Our team will call you with timings and details. Submitting this form does not confirm a seat.</p>
            <x-consultation-info :steps="false" class="mt-8" />
        </div>
        <div class="card p-6 sm:p-8 lg:col-span-7" data-reveal>
            @include('pages.partials.appointment-form', ['fixedDepartment' => 'yoga', 'treatmentOptions' => $batches->pluck('name', 'name')->all()])
        </div>
    </div>
</section>

<x-treatment-products :products="$products" title="Products for your practice" />

<x-faq-list :faqs="$faqs" />
@endsection
