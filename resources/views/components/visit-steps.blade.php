@props(['prefix', 'eyebrow' => 'Your visit', 'title' => 'What to expect, step by step', 'subtitle' => null, 'background' => 'bg-white'])
{{-- The department's numbered visit steps, editable under Admin → Website content. --}}
@php($steps = array_filter(range(1, 4), fn (int $n): bool => filled(content("{$prefix}.step.{$n}.title"))))
@if ($steps)
<section {{ $attributes->merge(['class' => "section {$background}"]) }}>
    <div class="container-site">
        <x-section-heading :eyebrow="$eyebrow" :title="$title" :subtitle="$subtitle" />
        <ol class="grid gap-6 {{ count($steps) === 3 ? 'md:grid-cols-3' : 'sm:grid-cols-2 lg:grid-cols-4' }}" data-reveal-stagger>
            @foreach ($steps as $n)
                <li class="card p-7" data-reveal>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-burgundy-600 font-serif text-lg text-white">{{ $loop->iteration }}</span>
                    <h3 class="mt-5 font-serif text-2xl">{{ content("{$prefix}.step.{$n}.title") }}</h3>
                    <p class="mt-2 text-ink-soft">{{ content("{$prefix}.step.{$n}.text") }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endif
