@extends('layouts.app')
@section('title', 'Contact Us — Arogya Mantra, Hadapsar, Pune')
@section('meta_description', "Contact Dr. Maisekar's Arogya Mantra clinic in Hadapsar, Pune — phone, address, map and enquiry form.")

@section('content')
<x-page-hero eyebrow="Contact" title="We'd love to hear from you" subtitle="Questions about treatments, products or orders — send us a message and our team will get back to you."  bg-key="contact.image" :breadcrumbs="['Contact' => null]" />

<section class="section">
    <div class="container-site grid gap-10 lg:grid-cols-12">
        <aside class="space-y-5 lg:col-span-5" data-reveal-stagger>
            <div class="card flex gap-4 p-6" data-reveal><span class="h-fit rounded-full bg-burgundy-50 p-3 text-burgundy-600"><i data-lucide="map-pin" class="h-5 w-5"></i></span><div><h2 class="font-sans text-base font-semibold">Clinic address</h2><p class="mt-1 whitespace-pre-line text-ink-soft">{{ setting('address_line') }}</p>@if (setting('google_maps_url'))<a href="{{ setting('google_maps_url') }}" target="_blank" rel="noopener" class="link-arrow mt-2 text-sm">Get directions <i data-lucide="external-link" class="h-4 w-4"></i></a>@endif</div></div>
            @if (clinic_phones())<div class="card flex gap-4 p-6" data-reveal><span class="h-fit rounded-full bg-burgundy-50 p-3 text-burgundy-600"><i data-lucide="phone" class="h-5 w-5"></i></span><div><h2 class="font-sans text-base font-semibold">Phone</h2>@foreach (clinic_phones() as $phone)<a href="{{ $phone['href'] }}" class="mt-1 block text-ink-soft hover:text-burgundy-700">{{ $phone['label'] }}</a>@endforeach @if (whatsapp_link())<a href="{{ whatsapp_link('Hello Arogya Mantra') }}" target="_blank" rel="noopener" class="link-arrow mt-2 text-sm">Message on WhatsApp <i data-lucide="message-circle" class="h-4 w-4"></i></a>@endif</div></div>@endif
            @if (setting('email'))<div class="card flex gap-4 p-6" data-reveal><span class="h-fit rounded-full bg-burgundy-50 p-3 text-burgundy-600"><i data-lucide="mail" class="h-5 w-5"></i></span><div><h2 class="font-sans text-base font-semibold">Email</h2><a href="mailto:{{ setting('email') }}" class="mt-1 block text-ink-soft hover:text-burgundy-700">{{ setting('email') }}</a></div></div>@endif
            <div class="card flex gap-4 p-6" data-reveal><span class="h-fit rounded-full bg-burgundy-50 p-3 text-burgundy-600"><i data-lucide="clock" class="h-5 w-5"></i></span><div><h2 class="font-sans text-base font-semibold">Hours &amp; appointments</h2><p class="mt-1 whitespace-pre-line text-ink-soft">{{ setting('opening_hours') ?: 'Opening hours will be updated soon.' }}</p><p class="mt-2 text-sm text-ink-muted">{{ setting('appointment_note') }}</p></div></div>
        </aside>
        <div class="card p-6 sm:p-8 lg:col-span-7" data-reveal>
            <h2 class="heading-md mb-6">Send us a message</h2>
            <form method="POST" action="{{ route('contact.store') }}" class="grid gap-5 sm:grid-cols-2" novalidate x-data="{ sending: false }" @submit="sending = true">
                @csrf
                <x-honeypot />
                <x-field name="name" label="Name" required autocomplete="name" :value="auth()->user()?->name" />
                <x-field name="email" label="Email" type="email" required autocomplete="email" :value="auth()->user()?->email" />
                <x-field name="phone" label="Phone" type="tel" autocomplete="tel" :value="auth()->user()?->phone" />
                <x-field name="subject" label="Subject" :value="request('subject')" />
                <x-field name="message" label="Message" type="textarea" rows="5" required class="sm:col-span-2" />
                <div class="sm:col-span-2"><button type="submit" class="btn-primary" :disabled="sending"><i data-lucide="send" class="h-4 w-4"></i> <span x-text="sending ? 'Sending…' : 'Send message'">Send message</span></button></div>
            </form>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-site">
        @if (setting('google_maps_embed') && str_starts_with(setting('google_maps_embed'), 'https://www.google.com/maps/embed'))
            <iframe src="{{ setting('google_maps_embed') }}" class="h-96 w-full rounded-[var(--radius-card)] border border-beige" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map to Arogya Mantra clinic"></iframe>
        @else
            <div class="flex h-40 items-center justify-center rounded-[var(--radius-card)] border border-dashed border-sand bg-cream text-center text-ink-muted"><p><i data-lucide="map-pin" class="mx-auto mb-2 h-6 w-6"></i>Map will appear here once the clinic location is confirmed.</p></div>
        @endif
    </div>
</section>

<x-faq-list :faqs="$faqs" />
@endsection
