@extends('layouts.app')
@section('title', $program['name'].' in Hadapsar, Pune')
@section('meta_description', $program['subtitle'])

@section('content')
<x-page-hero :eyebrow="$program['badge']" :title="$program['name']" :subtitle="$program['subtitle']" :bg="$program['image']" :breadcrumbs="['Programs' => route('home').'#programs', $program['name'] => null]">
    <a href="#program-enquiry" class="btn-gold"><i data-lucide="calendar" class="h-4 w-4"></i> Enquire about this program</a>
</x-page-hero>

<section class="section">
    <div class="container-site">
        <x-section-heading eyebrow="What is included" title="What the program covers" :subtitle="$program['intro']" />
        <div class="flex flex-wrap justify-center gap-6" data-reveal-stagger>
            @foreach ($program['items'] as $item)
                <article class="card flex w-full flex-col p-7 sm:w-[calc((100%-1.5rem)/2)] {{ count($program['items']) === 4 ? 'lg:w-[calc((100%-4.5rem)/4)]' : 'lg:w-[calc((100%-3rem)/3)]' }}" data-reveal>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-burgundy-50 text-burgundy-600"><i data-lucide="{{ $item['icon'] }}" class="h-6 w-6"></i></span>
                    <h3 class="mt-5 font-serif text-2xl">{{ $item['title'] }}</h3>
                    @if ($item['text'])<p class="mt-2 text-ink-soft">{{ $item['text'] }}</p>@endif
                    @if ($item['points'])<ul class="mt-4 space-y-2 border-t border-beige pt-4 text-sm text-ink-soft">
                        @foreach ($item['points'] as $point)<li class="flex gap-2.5"><i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-gold-500"></i><span>{{ $point }}</span></li>@endforeach
                    </ul>@endif
                    @if ($item['url'])<a href="{{ $item['url'] }}" class="link-arrow mt-auto pt-5 text-sm" aria-label="Learn more about {{ $item['title'] }}">Learn more <i data-lucide="arrow-right" class="h-4 w-4"></i></a>@endif
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- The next two sections appear only when the clinic fills them in (Admin → Website content → Programs). --}}
@if ($program['steps'])
<section class="section bg-texture">
    <div class="container-site">
        <x-section-heading eyebrow="How it works" :title="$program['steps_title']" :subtitle="$program['steps_text'] ?: null" />
        <ol class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
            @foreach ($program['steps'] as $step)
                <li class="card p-7" data-reveal>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-burgundy-600 font-serif text-lg text-white">{{ $loop->iteration }}</span>
                    <h3 class="mt-5 font-serif text-2xl">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-ink-soft">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endif

@if ($program['suits'] || $program['habits'] || $program['note'])
<section class="section">
    <div class="container-site">
        <div class="grid gap-6 lg:grid-cols-2">
            @foreach (array_filter([['Is it for you?', 'Who this program is for', $program['suits']], ['Everyday care', $program['habits_title'], $program['habits']]], fn (array $list): bool => $list[2] !== []) as [$eyebrow, $heading, $points])
                <div class="card p-7 sm:p-9" data-reveal>
                    <p class="eyebrow mb-4">{{ $eyebrow }}</p>
                    <h2 class="font-serif text-3xl">{{ $heading }}</h2>
                    <ul class="mt-6 space-y-3.5">
                        @foreach ($points as $point)<li class="flex gap-3 text-ink-soft"><i data-lucide="check" class="mt-1 h-4 w-4 shrink-0 text-gold-500"></i><span>{{ $point }}</span></li>@endforeach
                    </ul>
                </div>
            @endforeach
        </div>
        @if ($program['note'])<p class="mt-6 rounded-[var(--radius-card)] border border-beige bg-cream/60 px-6 py-5 text-ink-soft" data-reveal><strong class="text-ink">Please note:</strong> {{ $program['note'] }}</p>@endif
    </div>
</section>
@endif

<x-before-after :prefix="'program.'.$program['slug'].'.before_after'" :eyebrow="$program['name']" :views="['full' => 'Full view']" single="Our patient" background="bg-white" />

<section id="program-enquiry" class="section scroll-mt-28 bg-texture">
    <div class="container-site grid gap-10 lg:grid-cols-12">
        <div class="lg:sticky lg:top-28 lg:col-span-5 lg:self-start" data-reveal>
            <p class="eyebrow mb-4">Program enquiry</p>
            <h2 class="heading-lg">Start with a consultation</h2>
            <p class="mt-4 text-ink-soft">Share your details and our team will call you with the timings and details of the program. Submitting this form does not confirm a place.</p>
            <x-consultation-info :steps="false" class="mt-8" />
        </div>
        <div class="card p-6 sm:p-8 lg:col-span-7" data-reveal>
            @include('pages.partials.appointment-form', ['fixedDepartment' => 'programs', 'treatment' => $program['name'], 'treatmentLabel' => 'Program', 'treatmentOptions' => $programNames])
        </div>
    </div>
</section>

<x-faq-list :faqs="$faqs" />

<section class="section bg-white">
    <div class="container-site">
        <x-section-heading eyebrow="Programs" title="Our other programs" />
        <div class="grid gap-6 md:grid-cols-2" data-reveal-stagger>
            @foreach ($otherPrograms as $other)<x-program-card :program="$other" />@endforeach
        </div>
    </div>
</section>
@endsection
