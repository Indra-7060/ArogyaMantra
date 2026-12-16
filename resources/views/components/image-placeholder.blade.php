@props(['label' => '', 'icon' => 'leaf', 'variant' => 'default'])
{{-- Neutral placeholder shown until the client supplies a real photograph. Not a substitute photo. --}}
@if (in_array($variant, ['portrait', 'monogram'], true))
    @php
        $initials = \Illuminate\Support\Str::of($label)->replaceMatches('/^(Dr\.?|Mr\.?|Mrs\.?|Ms\.?)\s+/i', '')->explode(' ')
            ->filter()->map(fn ($w) => mb_substr($w, 0, 1))->take(3)->implode('');
        $initials = mb_strlen($initials) > 2 ? mb_substr($initials, 0, 1).mb_substr($initials, -1) : $initials;
    @endphp
    @if ($variant === 'monogram')
        <div {{ $attributes->merge(['class' => 'portrait-placeholder !p-2']) }} role="img" aria-label="{{ $label }} — photograph coming soon">
            <span class="font-serif text-4xl tracking-wide text-gold-300">{{ $initials }}</span>
        </div>
    @else
    <div {{ $attributes->merge(['class' => 'portrait-placeholder']) }} role="img" aria-label="{{ $label }} — photograph coming soon">
        <span class="portrait-placeholder-ring"><span class="font-serif text-5xl tracking-wide text-gold-300 sm:text-6xl">{{ $initials }}</span></span>
        <span class="mt-7 font-serif text-2xl leading-snug text-white">{{ $label }}</span>
        <span class="mt-2 flex items-center gap-3 text-base tracking-[0.22em] text-gold-300/90 uppercase"><span class="h-px w-6 bg-gold-400/60"></span> Photograph coming soon <span class="h-px w-6 bg-gold-400/60"></span></span>
    </div>
    @endif
@else
    <div {{ $attributes->merge(['class' => 'flex h-full w-full flex-col items-center justify-center gap-3 bg-gradient-to-br from-cream to-beige/70 p-6 text-center']) }} role="img" aria-label="{{ $label }} — photograph coming soon">
        <span class="rounded-full border border-gold-400/50 p-4 text-gold-500"><i data-lucide="{{ $icon }}" class="h-7 w-7"></i></span>
        <span class="font-serif text-lg leading-snug text-ink-soft">{{ $label }}</span>
        <span class="text-base tracking-[0.18em] text-ink-muted uppercase">Photograph coming soon</span>
    </div>
@endif
