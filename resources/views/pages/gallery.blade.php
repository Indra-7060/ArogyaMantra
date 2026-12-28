@extends('layouts.app')
@section('title', 'Gallery')
@section('meta_description', "Photographs from Dr. Maisekar's Arogya Mantra — Ayurvedic products, festive hampers and the clinic.")
@section('content')
@php
    // A clinic product photo that is not in the gallery below, so that the header does not repeat one of its photos.
    $headerPhoto = collect(['hair-oil-batch', 'abhyanga-oil-batch', 'abhyanga-oil-classic'])
        ->map(fn (string $photo): string => "images/optimized/{$photo}.webp")
        ->diff($items->pluck('image'))->first();
@endphp
<x-page-hero eyebrow="Gallery" title="A glimpse of Arogya Mantra" subtitle="Ayurvedic products, festive hampers, therapies and moments from Dr. Maisekar's Arogya Mantra in Hadapsar, Pune." :bg="$headerPhoto" :breadcrumbs="['Gallery' => null]" />
<section class="section" x-data="{ filter: 'all', lightbox: null }">
    <div class="container-site">
        <x-section-heading eyebrow="Photo gallery" title="Browse by category" subtitle="Choose a category to filter the photographs, and tap any photo to see it larger." />
        <div class="mb-10 flex flex-wrap justify-center gap-2">
            <button type="button" @click="filter = 'all'" :class="filter === 'all' ? 'bg-burgundy-600 text-white' : 'border border-sand bg-white'" class="rounded-full px-5 py-2 text-sm transition">All</button>
            @foreach ($categories as $k => $l)
                <button type="button" @click="filter = '{{ $k }}'" :class="filter === '{{ $k }}' ? 'bg-burgundy-600 text-white' : 'border border-sand bg-white'" class="rounded-full px-5 py-2 text-sm transition">{{ $l }}</button>
            @endforeach
        </div>
        <div class="columns-2 gap-4 md:columns-3 lg:columns-4">
            @foreach ($items as $item)
                <button type="button" x-show="filter === 'all' || filter === '{{ $item->category }}'" x-transition.opacity
                        @click="lightbox = { src: '{{ $item->url }}', alt: @js($item->public_alt) }"
                        class="photo-edge img-zoom group mb-4 block w-full break-inside-avoid overflow-hidden rounded-2xl bg-white text-left shadow-soft" aria-label="Enlarge: {{ $item->public_title }}">
                    <x-picture :src="$item->image" :alt="$item->public_alt" sizes="(min-width:1024px) 25vw, (min-width:768px) 33vw, 50vw" class="!h-auto w-full" />
                    <span class="absolute inset-x-0 bottom-0 translate-y-2 bg-gradient-to-t from-ink/75 to-transparent p-3 pt-8 text-sm text-white opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">{{ $item->public_title }}</span>
                </button>
            @endforeach
        </div>
    </div>
    <div x-cloak x-show="lightbox" x-transition.opacity class="fixed inset-0 z-[70] flex items-center justify-center bg-ink/85 p-4" @click="lightbox = null" @keydown.escape.window="lightbox = null" role="dialog" aria-modal="true">
        <figure class="relative" @click.stop>
            <template x-if="lightbox"><img :src="lightbox.src" :alt="lightbox.alt" class="max-h-[85vh] max-w-full rounded-2xl shadow-lift"></template>
            <figcaption class="mt-3 text-center text-sm text-white/85"><span x-text="lightbox?.alt"></span></figcaption>
        </figure>
        <button type="button" @click="lightbox = null" class="absolute top-5 right-5 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" aria-label="Close"><i data-lucide="x" class="h-6 w-6"></i></button>
    </div>
</section>
@endsection
