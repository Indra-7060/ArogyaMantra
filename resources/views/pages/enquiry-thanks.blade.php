@extends('layouts.app')
@section('title', 'Thank you')
@section('noindex', true)
@section('content')
<section class="bg-texture py-10 lg:py-14">
    <div class="container-site max-w-2xl text-center animate-fade-up">
        <span class="mx-auto inline-flex rounded-full bg-leaf-50 p-5 text-leaf-600"><i data-lucide="check-circle-2" class="h-10 w-10"></i></span>
        <h1 class="heading-lg mt-6">
            @switch($type)
                @case('appointment') Appointment request received @break
                @case('wig') Wig enquiry received @break
                @default Message received
            @endswitch
        </h1>
        <p class="mt-4 text-lg text-ink-soft">Thank you. Your reference number is</p>
        <p class="mt-3 inline-block rounded-2xl border border-gold-400 bg-white px-6 py-3 font-mono text-2xl tracking-wider text-burgundy-700">{{ $reference }}</p>
        <p class="mx-auto mt-6 max-w-lg text-ink-soft">
            @if ($type === 'appointment')
                This is a request, not a confirmed appointment. Our team will call you to confirm the date and time.
            @else
                Our team will get back to you shortly.
            @endif
            Please keep this reference for any follow-up.
        </p>
        <div class="mt-10 flex flex-wrap justify-center gap-3"><a href="{{ route('home') }}" class="btn-secondary">Back to home</a><a href="{{ route('shop.index') }}" class="btn-primary">Visit the shop</a></div>
    </div>
</section>
@endsection
