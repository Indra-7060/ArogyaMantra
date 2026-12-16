@props(['src' => null, 'alt' => '', 'sizes' => '100vw', 'eager' => false])
{{-- Responsive image from the public disk (uses the -sm.webp variant when present). Renders nothing without a source. --}}
@php
    $url = media_url($src);
    $set = media_srcset($src);
@endphp
@if ($url)
    <img src="{{ $url }}" @if ($set) srcset="{{ $set }}" sizes="{{ $sizes }}" @endif alt="{{ $alt }}"
         @if ($eager) fetchpriority="high" @else loading="lazy" decoding="async" @endif
         {{ $attributes->merge(['class' => 'h-full w-full object-cover']) }}>
@endif
