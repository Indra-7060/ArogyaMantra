@extends('layouts.app')
@section('title', 'Dr. Vrushali Maisekar — Ayurvedic Doctor in Hadapsar, Pune')
@section('meta_description', 'Dr. Vrushali Kailash Maisekar — Ayurvedic consultant and Yoga therapist at Arogya Mantra, Hadapsar, Pune. Education, mentors, experience, teaching and awards.')

@section('content')
<section class="page-hero bg-texture border-b border-beige/70">
    <div class="container-site grid items-center gap-10 py-10 lg:grid-cols-12 lg:gap-12 lg:py-16">
        <div class="{{ content('doctor.photo') ? '' : 'order-2 lg:order-1' }} lg:col-span-5">
            <div class="photo-frame mx-auto animate-fade-in {{ content('doctor.photo') ? 'max-w-sm' : 'max-w-[15rem] sm:max-w-xs lg:max-w-sm' }}">
                <div class="photo-frame-inner aspect-[4/5]">
                    @if (content('doctor.photo'))
                        <img src="{{ media_url(content('doctor.photo')) }}" alt="{{ content('doctor.name') }}" class="h-full w-full object-cover">
                    @else
                        <x-image-placeholder label="Dr. Vrushali Maisekar" variant="portrait" />
                    @endif
                </div>
            </div>
        </div>
        <div class="{{ content('doctor.photo') ? '' : 'order-1 lg:order-2' }} lg:col-span-7 animate-fade-up">
            <nav aria-label="Breadcrumb" class="mb-5 text-sm text-ink-muted"><a href="{{ route('home') }}" class="hover:text-burgundy-600">Home</a> / <a href="{{ route('about') }}" class="hover:text-burgundy-600">About Us</a> / <span class="text-ink-soft">Dr. Vrushali Maisekar</span></nav>
            <p class="eyebrow mb-4">Primary Consultant &amp; Founder</p>
            <h1 class="heading-xl">{{ content('doctor.name') }}</h1>
            <p class="mt-3 text-lg text-gold-600">{{ content('doctor.title') }}</p>
            <p class="mt-6 max-w-2xl text-lg text-ink-soft">{{ content('doctor.intro') }}</p>
            @if (content('doctor.registration'))<p class="mt-4 text-sm text-ink-muted">Registration: {{ content('doctor.registration') }}</p>@endif
            <a href="{{ route('appointment.create').'#appointment-form' }}" class="btn-primary mt-8"><i data-lucide="calendar" class="h-4 w-4"></i> Book a consultation</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-site grid gap-6 md:grid-cols-2" data-reveal-stagger>
        @foreach ([
            ['graduation-cap', 'Educational Background', 'doctor.education'],
            ['book-open', 'Mentors', 'doctor.mentors'],
            ['stethoscope', 'Professional Experience & KEM Hospital, Pune', 'doctor.experience'],
            ['flower-2', 'Yoga Expertise', 'doctor.yoga'],
            ['users', 'Teaching & Lectures', 'doctor.teaching'],
            ['award', 'Awards & Achievements', 'doctor.awards'],
        ] as [$icon, $title, $key])
            <article class="card p-8" data-reveal>
                <div class="flex items-center gap-4">
                    <span class="rounded-2xl bg-burgundy-50 p-3 text-burgundy-600"><i data-lucide="{{ $icon }}" class="h-6 w-6"></i></span>
                    <h2 class="font-serif text-2xl">{{ $title }}</h2>
                </div>
                <div class="prose-am mt-5">{{ rich_text(without_client_notes(content($key))) }}</div>
            </article>
        @endforeach
    </div>
</section>

<section class="bg-white py-12 lg:py-14">
    <div class="container-site max-w-4xl text-center" data-reveal>
        <p class="font-serif text-3xl leading-snug sm:text-4xl">{{ content('about.philosophy') }}</p>
        <a href="{{ route('about') }}#approach" class="link-arrow mt-8">Our approach to care <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
    </div>
</section>

<x-cta-band />
@endsection
