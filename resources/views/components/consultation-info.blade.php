@props(['steps' => true, 'visit' => true])
{{-- Sits beside enquiry forms: what happens after sending the form, and how to reach the clinic (from Admin → Settings). --}}
@php
    $address = setting('address_line');
    $phones = clinic_phones();
    $email = setting('email');
@endphp
<div {{ $attributes->merge(['class' => 'space-y-5']) }}>
    @if ($steps)
        <div class="card bg-white/80 p-6">
            <h3 class="font-serif text-2xl">What happens next</h3>
            <ol class="mt-4 space-y-4 text-base text-ink-soft">
                @foreach (['Send your details using the form.', 'Our team calls you to fix a convenient date and time.', 'Meet the doctor for a detailed consultation and treatment plan.'] as $i => $step)
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-burgundy-600 text-sm text-white">{{ $i + 1 }}</span><span class="pt-0.5">{{ $step }}</span></li>
                @endforeach
            </ol>
        </div>
    @endif
    @if ($visit && ($address || $phones || $email))
        <div class="card bg-white/80 p-6">
            <h3 class="font-serif text-2xl">Visit the clinic</h3>
            <ul class="mt-4 space-y-3 text-base text-ink-soft">
                @if ($address)
                    <li class="flex gap-3"><i data-lucide="map-pin" class="mt-1 h-4 w-4 shrink-0 text-gold-500"></i><span>{{ $address }}<a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}" target="_blank" rel="noopener" class="mt-1 block text-sm font-bold text-burgundy-700 hover:underline">Get directions</a></span></li>
                @endif
                @foreach ($phones as $phone)
                    <li class="flex gap-3"><i data-lucide="phone" class="mt-1 h-4 w-4 shrink-0 text-gold-500"></i><a href="{{ $phone['href'] }}" class="hover:text-burgundy-700">{{ $phone['label'] }}</a></li>
                @endforeach
                @if ($email)
                    <li class="flex gap-3"><i data-lucide="mail" class="mt-1 h-4 w-4 shrink-0 text-gold-500"></i><a href="mailto:{{ $email }}" class="break-all hover:text-burgundy-700">{{ $email }}</a></li>
                @endif
            </ul>
        </div>
    @endif
</div>
