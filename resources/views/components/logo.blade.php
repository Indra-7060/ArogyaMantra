@props(['variant' => 'auto', 'class' => 'h-14'])
{{--
    Official Arogya Mantra logo (client-supplied transparent PNGs, used unmodified; the 480 px files are
    proportional down-scaled copies of the originals in public/images/logo/).

      variant="burgundy" — light backgrounds (white, ivory, cream, beige)
      variant="white"    — dark backgrounds (burgundy, dark photographs)
      variant="auto"     — both are rendered in the same box; CSS shows the one that matches the surface
                           (.logo-auto inside .surface-dark / .site-header states). No layout shift: the
                           two files have the same proportions (1378 × 1141/1142).
--}}
@php $alt = "Dr. Maisekar's Arogya Mantra logo"; @endphp
@if ($variant === 'auto')
    <span {{ $attributes->merge(['class' => 'logo-auto relative inline-block shrink-0']) }}>
        <img src="{{ asset('images/logo/arogya-mantra-logo-burgundy-480.png') }}" alt="{{ $alt }}" width="480" height="397" class="logo-burgundy block w-auto {{ $class }}">
        <img src="{{ asset('images/logo/arogya-mantra-logo-white-480.png') }}" alt="" aria-hidden="true" width="480" height="398" class="logo-white absolute inset-0 block w-auto {{ $class }}">
    </span>
@else
    <img src="{{ asset('images/logo/arogya-mantra-logo-'.$variant.'-480.png') }}" alt="{{ $alt }}" width="480" height="{{ $variant === 'white' ? 398 : 397 }}" {{ $attributes->merge(['class' => 'block w-auto shrink-0 '.$class]) }}>
@endif
