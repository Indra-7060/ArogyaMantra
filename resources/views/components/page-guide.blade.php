@props(['prefix', 'eyebrow' => 'Good to know', 'icons' => ['info', 'check-circle-2', 'shield-check'], 'background' => 'bg-white'])
{{-- Heading, introduction and three lists, all editable under Admin → Website content ("… — guide"). Renders nothing until the heading is filled in. --}}
@if (content("{$prefix}.heading"))
<section {{ $attributes->merge(['class' => "section {$background}"]) }}>
    <div class="container-site">
        <x-section-heading :eyebrow="$eyebrow" :title="content($prefix.'.heading')" :subtitle="content($prefix.'.intro')" />
        <div class="grid gap-6 lg:grid-cols-3" data-reveal-stagger>
            @foreach ($icons as $icon)
                @php($points = array_filter(array_map('trim', preg_split('/\R/', (string) content("{$prefix}.{$loop->iteration}.points")))))
                @continue(! $points)
                <article class="card p-7" data-reveal>
                    <div class="flex items-center gap-4">
                        <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-burgundy-50 text-burgundy-600"><i data-lucide="{{ $icon }}" class="h-6 w-6"></i></span>
                        <h3 class="font-serif text-2xl leading-tight">{{ content("{$prefix}.{$loop->iteration}.title") }}</h3>
                    </div>
                    <ul class="mt-5 space-y-3 border-t border-beige pt-5 text-ink-soft">
                        @foreach ($points as $point)<li class="flex gap-3"><i data-lucide="check" class="mt-1 h-4 w-4 shrink-0 text-leaf-600"></i><span>{{ $point }}</span></li>@endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
