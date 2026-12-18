@extends('layouts.app')
@section('title', 'Book an Appointment')
@section('meta_description', 'Request an appointment at Arogya Mantra, Hadapsar, Pune — Ayurveda, Panchakarma, Yoga therapy, Skinergy, Hair Regain and wig consultation.')
@section('content')
<x-page-hero eyebrow="Appointments" title="Book an Appointment" subtitle="Send a request and our team will call you to confirm a suitable date and time."  bg-key="contact.image" :breadcrumbs="['Book Appointment' => null]" />
<section class="section">
    <div id="appointment-form" class="container-site grid scroll-mt-[calc(var(--header-h)+1.5rem)] gap-10 lg:grid-cols-12">
        <div class="card p-6 sm:p-8 lg:col-span-8" data-reveal>@include('pages.partials.appointment-form')</div>
        <aside class="space-y-5 lg:sticky lg:top-28 lg:col-span-4 lg:self-start" data-reveal>
            <div class="card bg-cream p-6">
                <h2 class="font-serif text-2xl">How it works</h2>
                <ol class="mt-4 space-y-4 text-base text-ink-soft">
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-burgundy-600 text-sm text-white">1</span> Send your request with a preferred date and time.</li>
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-burgundy-600 text-sm text-white">2</span> You'll receive an enquiry reference number.</li>
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-burgundy-600 text-sm text-white">3</span> Our team calls you to confirm the appointment.</li>
                </ol>
            </div>
            @if (setting('phone'))
                <div class="card p-6"><p class="text-sm text-ink-muted">Prefer to call?</p><a href="tel:{{ preg_replace('/[^\d+]/', '', setting('phone')) }}" class="mt-1 block font-serif text-2xl text-burgundy-700">{{ setting('phone') }}</a></div>
            @endif
        </aside>
    </div>
</section>
@endsection
