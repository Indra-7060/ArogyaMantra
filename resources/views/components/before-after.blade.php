@props(['prefix', 'title' => 'Before and after', 'eyebrow' => null, 'views' => ['side' => 'Side view', 'front' => 'Front view'], 'single' => null, 'background' => ''])
{{-- Pairs of before and after photographs from the content blocks "<prefix>.<view>.before|after". A pair without both photos is
     left out. With a "single" title, a photo that has no "before" yet is shown on its own, without the before and after labels. --}}
@php
    $pairs = collect($views)->filter(fn (string $label, string $view): bool => media_url(content("{$prefix}.{$view}.before")) && media_url(content("{$prefix}.{$view}.after")));
    $photo = $single && $pairs->isEmpty() ? content($prefix.'.'.array_key_first($views).'.after') : null;
@endphp
@if ($pairs->isNotEmpty())
<section id="before-after" class="section scroll-mt-28 {{ $background }}">
    <div class="container-site">
        <x-section-heading :eyebrow="$eyebrow" :title="$title" />
        <div @class(['mx-auto grid gap-6', 'max-w-5xl md:grid-cols-2' => $pairs->count() > 1, 'max-w-lg' => $pairs->count() === 1]) data-reveal-stagger>
            @foreach ($pairs as $view => $label)
                <figure class="card p-3 sm:p-4" data-reveal>
                    <div class="grid grid-cols-2 gap-2 sm:gap-3">
                        @foreach (['before' => 'Before', 'after' => 'After'] as $moment => $name)
                            <div class="relative aspect-[4/5] overflow-hidden rounded-xl">
                                <x-picture :src="content($prefix.'.'.$view.'.'.$moment)" :alt="$name.' — '.($eyebrow ? $eyebrow.', ' : '').lcfirst($label)" sizes="(min-width:1024px) 240px, (min-width:768px) 22vw, 44vw" />
                                <span @class(['absolute bottom-2 left-2 rounded-full px-3 py-1 text-xs font-medium', 'bg-white/90 text-ink' => $moment === 'before', 'bg-burgundy-600 text-white' => $moment === 'after'])>{{ $name }}</span>
                            </div>
                        @endforeach
                    </div>
                    <figcaption class="pt-3 text-center text-sm text-ink-soft">{{ $label }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@elseif (media_url($photo))
<section class="section {{ $background }}">
    <div class="container-site">
        <x-section-heading :eyebrow="$eyebrow" :title="$single" />
        <div class="card mx-auto max-w-sm p-3 sm:p-4" data-reveal>
            <div class="aspect-[3/4] overflow-hidden rounded-xl"><x-picture :src="$photo" :alt="$single.($eyebrow ? ' — '.$eyebrow : '')" sizes="(min-width:640px) 352px, 88vw" /></div>
        </div>
    </div>
</section>
@endif
