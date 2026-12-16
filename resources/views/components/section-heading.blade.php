@props(['eyebrow' => null, 'title', 'subtitle' => null, 'center' => true])
<div {{ $attributes->merge(['class' => ($center ? 'mx-auto text-center ' : '').'max-w-3xl mb-8 lg:mb-10']) }} data-reveal>
    @if ($eyebrow)<p class="eyebrow mb-3 {{ $center ? 'justify-center' : '' }}">{{ $eyebrow }}</p>@endif
    <h2 class="heading-lg">{{ $title }}</h2>
    @if ($subtitle)<p class="mt-4 text-lg text-ink-soft">{{ $subtitle }}</p>@endif
</div>
