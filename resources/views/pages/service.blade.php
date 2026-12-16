@extends('layouts.app')
@section('title', $service->meta_title ?: $service->name.' — '.$service->parent_link[0])
@section('meta_description', $service->meta_description ?: $service->short_description)

@php
    [$parentLabel, $parentUrl] = $service->parent_link;
    $dept = match (true) {
        $service->section === 'panchakarma' => 'panchakarma',
        $service->section === 'panchabhoutik' => 'ayurveda',
        $service->section === 'yoga' => 'yoga',
        in_array($service->section, ['skin', 'skin-hair', 'facility']) => 'skinergy',
        default => 'hair-regain',
    };
@endphp

@section('content')
<x-page-hero :eyebrow="$parentLabel" :title="$service->name" :subtitle="$service->short_description" :bg="$service->image" :bg-demo="$service->is_demo_image" :breadcrumbs="[$parentLabel => $parentUrl, $service->name => null]">
    <a href="{{ route('appointment.create', ['department' => $dept, 'treatment' => $service->name]) }}" class="btn-primary"><i data-lucide="calendar" class="h-4 w-4"></i> Book a consultation</a>
</x-page-hero>

<section class="py-12 lg:py-16">
    {{-- Photo and description on the left; "Helpful in" and the consultation card on the right (sticky), so the two columns stay balanced, so neither column leaves a large empty area. --}}
    <div class="container-site grid items-start gap-10 lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-8" data-reveal>
            @if ($service->image)
                <div class="photo-frame mb-8">
                    <div class="photo-frame-inner aspect-[2/1]" data-reveal="image">
                        <x-picture :src="$service->image" :alt="$service->name" sizes="(min-width:1024px) 900px, 92vw" />
                        @if ($service->is_demo_image)<x-demo-chip />@endif
                    </div>
                </div>
            @endif
            <div class="prose-am text-lg">{{ rich_text($service->description) }}</div>
            @if ($service->needs_review)
                <p class="mt-6 flex items-start gap-2 rounded-xl border border-dashed border-gold-400 bg-gold-300/15 px-4 py-3 text-sm text-ink-soft"><i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-gold-600"></i> This information is general and is being reviewed by the clinic. Treatment is advised only after a personal consultation.</p>
            @endif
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
                <p class="mt-2 text-ink-soft">A detailed history and assessment are done before any treatment is planned. Our team will call you to confirm your appointment.</p>
                <a href="{{ route('appointment.create', ['department' => $dept, 'treatment' => $service->name]) }}" class="btn-primary mt-5 w-full">Request an appointment</a>
            </div>
        </aside>
    </div>
</section>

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
