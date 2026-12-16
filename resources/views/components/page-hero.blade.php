@props(['eyebrow' => null, 'title', 'subtitle' => null, 'image' => null, 'bg' => null, 'bgDemo' => false, 'bgKey' => null, 'breadcrumbs' => []])
{{-- Page header. `bg` = full-bleed background photograph (with scrim); `image` = framed photograph beside the text. --}}
@php
    // bgKey = an image content block (Admin → Website content); its demo flag adds the "Representative image" label.
    if (! $bg && $bgKey && content($bgKey)) {
        $bg = content($bgKey);
        $bgDemo = content_image_is_demo($bgKey);
    }
    $dark = (bool) $bg;
    $image = $dark ? null : $image;
@endphp
<section @class(['page-hero relative overflow-hidden', 'hero-photo' => $dark, 'bg-texture border-b border-beige/70' => ! $dark])>
    @if ($dark)
        <div class="hero-media animate-hero-zoom" aria-hidden="true"><x-picture :src="$bg" alt="" sizes="100vw" :eager="true" data-parallax="0.06" /></div>
        <div class="hero-scrim" aria-hidden="true"></div>
        @if ($bgDemo)<x-demo-chip />@endif
    @endif
    <div @class(['container-site grid items-center gap-10 lg:grid-cols-12', 'py-8 lg:py-12' => ! $dark, 'py-12 sm:py-14 lg:min-h-[18rem] lg:py-16' => $dark])>
        <div class="{{ $image ? 'lg:col-span-7' : 'lg:col-span-9' }} animate-fade-up">
            @if ($breadcrumbs)
                <nav aria-label="Breadcrumb" @class(['mb-5 text-sm', 'text-ink-muted' => ! $dark, 'text-burgundy-50/75' => $dark])>
                    <ol class="flex flex-wrap items-center gap-1.5">
                        <li><a href="{{ route('home') }}" class="{{ $dark ? 'hover:text-white' : 'hover:text-burgundy-600' }}">Home</a></li>
                        @foreach ($breadcrumbs as $label => $url)
                            <li class="flex items-center gap-1.5"><i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                                @if ($url)<a href="{{ $url }}" class="{{ $dark ? 'hover:text-white' : 'hover:text-burgundy-600' }}">{{ $label }}</a>@else<span class="{{ $dark ? 'text-white' : 'text-ink-soft' }}" aria-current="page">{{ $label }}</span>@endif
                            </li>
                        @endforeach
                    </ol>
                </nav>
            @endif
            @if ($eyebrow)<p @class(['eyebrow mb-4', 'text-gold-300 before:bg-gold-300' => $dark])>{{ $eyebrow }}</p>@endif
            <h1 class="heading-xl">{{ $title }}</h1>
            @if ($subtitle)<p @class(['mt-5 max-w-2xl text-lg', 'text-ink-soft' => ! $dark, 'text-burgundy-50/90' => $dark])>{{ $subtitle }}</p>@endif
            @if (trim($slot))<div class="mt-8 flex flex-wrap gap-3">{{ $slot }}</div>@endif
        </div>
        @if ($image)
            <div class="lg:col-span-5">
                <div class="photo-edge mx-auto aspect-[4/5] max-w-sm overflow-hidden rounded-[1.5rem] shadow-lift lg:rounded-[2rem]">
                    <x-picture :src="$image" :alt="$title" sizes="(min-width: 1024px) 380px, 90vw" :eager="true" class="animate-hero-zoom" />
                </div>
            </div>
        @endif
    </div>
</section>
