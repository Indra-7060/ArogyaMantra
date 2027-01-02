@extends('layouts.app')
@section('title', $service->meta_title ?: $service->name.' — '.$service->parent_link[0])
@section('meta_description', $service->meta_description ?: $service->short_description ?: $service->name)

@php
    [$parentLabel, $parentUrl] = $service->parent_link;
    $dept = match (true) {
        $service->section === 'panchakarma' => 'panchakarma',
        $service->section === 'panchabhoutik' => 'ayurveda',
        $service->section === 'yoga' => 'yoga',
        in_array($service->section, ['skin', 'skin-hair', 'facility']) => 'skinergy',
        default => 'hair-regain',
    };
    // An optional chart beside the title, used instead of the header photo.
    $headerChart = content("service.{$service->slug}.header_photo");
    $headerChartAlt = content("service.{$service->slug}.header_photo_alt", $service->name);
@endphp

@section('content')
<x-page-hero :eyebrow="$parentLabel" :title="$service->name" :subtitle="$service->short_description" :chart="$headerChart" :chart-alt="$headerChartAlt" :bg="$headerPhoto" :breadcrumbs="[$parentLabel => $parentUrl, $service->name => null]">
    <a href="{{ route('appointment.create', ['department' => $dept, 'treatment' => $service->name]) }}" class="btn-primary"><i data-lucide="calendar" class="h-4 w-4"></i> Book a consultation</a>
</x-page-hero>

<section class="section">
    {{-- Photo and description on the left; "Helpful in" and the consultation card on the right (sticky), so the two columns stay balanced, so neither column leaves a large empty area. --}}
    <div class="container-site grid items-start gap-10 lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-8" data-reveal>
            @php
                // An optional photo shown whole on this page only. It appears only with its caption, which says whose photo it is.
                $fullPhoto = content("service.{$service->slug}.photo");
                $fullPhotoCaption = content("service.{$service->slug}.photo_caption");
            @endphp
            @if (filled($fullPhoto) && filled($fullPhotoCaption))
                <figure class="mb-8">
                    <div class="photo-frame">
                        <div class="photo-frame-inner" data-reveal="image">
                            <x-picture :src="$fullPhoto" :alt="$fullPhotoCaption" class="h-auto w-full" sizes="(min-width:1024px) 900px, 92vw" />
                        </div>
                    </div>
                    <figcaption class="mt-4 text-sm text-ink-soft">{{ $fullPhotoCaption }}</figcaption>
                </figure>
            @elseif ($service->image)
                <div class="photo-frame mb-8">
                    <div class="photo-frame-inner aspect-[2/1]" data-reveal="image">
                        <x-picture :src="$service->image" :alt="$service->name" sizes="(min-width:1024px) 900px, 92vw" />
                    </div>
                </div>
            @endif
            @php
                $sections = rich_text_headings($service->description);
            @endphp
            @if (count($sections) >= 3)
                {{-- Quick links to each part of a longer description (What is it, Benefits, Precautions …). --}}
                <nav class="mb-8 rounded-2xl border border-beige bg-white/70 p-4 sm:p-5" aria-label="On this page">
                    <p class="eyebrow mb-3">On this page</p>
                    <ul class="flex flex-wrap gap-2">
                        @foreach ($sections as $id => $heading)
                            <li><a href="#{{ $id }}" class="inline-block rounded-full border border-sand bg-white px-3.5 py-1.5 text-sm text-ink-soft transition-colors hover:border-burgundy-300 hover:text-burgundy-700">{{ $heading }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
            <div class="prose-am treatment-prose text-lg">{{ rich_text($service->description, anchors: true) }}</div>
        </div>
        <aside class="space-y-6 lg:sticky lg:top-28 lg:col-span-4" data-reveal>
            @if ($service->helpful_for)
                <div class="card p-6 lg:p-7">
                    <p class="eyebrow mb-4">Helpful in</p>
                    <ul class="grid gap-x-6 gap-y-3 sm:grid-cols-2 lg:grid-cols-1">
                        @foreach (preg_split('/\R/', $service->helpful_for) as $h)
                            <li class="flex items-start gap-3"><i data-lucide="check" class="mt-1 h-4 w-4 shrink-0 text-leaf-600"></i>{{ $h }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card bg-cream p-6 lg:p-7">
                <h2 class="font-serif text-2xl">Consultation</h2>
                <p class="mt-2 text-ink-soft">Send us your request. Our team will call you to confirm your appointment.</p>
                <a href="{{ route('appointment.create', ['department' => $dept, 'treatment' => $service->name]) }}" class="btn-primary mt-5 w-full">Request an appointment</a>
            </div>
        </aside>
    </div>
</section>

{{-- The clinic's own mole and skin tag removal patient; the same photos are shown on the Skinergy page. --}}
@if ($service->slug === 'mole-skin-tag-wart-removal')<x-before-after prefix="skinergy.before_after" eyebrow="Our patient" />@endif

<x-visit-steps :prefix="$service->visitStepsPrefix()" />

<x-treatment-products :products="$products" eyebrow="From our shop" :title="'Products for '.$service->name" background="bg-texture" subtitle="Products from our shop that go with this treatment." />

<x-faq-list :faqs="$faqs" :title="'Questions about '.$service->name" />

@if ($related->isNotEmpty())
<section class="section bg-texture">
    <div class="container-site">
        <x-section-heading :eyebrow="$parentLabel" title="You may also want to explore" />
        <div class="grid gap-6 md:grid-cols-3" data-reveal-stagger>
            @foreach ($related as $r)<x-service-card :service="$r" />@endforeach
        </div>
    </div>
</section>
@endif
@endsection
