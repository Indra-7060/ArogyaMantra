@extends('layouts.app')
@section('title', 'Gallery')
@section('meta_description', "Photographs from Dr. Maisekar's Arogya Mantra — Ayurvedic products, festive hampers and the clinic.")
@section('content')
@php $heroItem = $items->first(fn ($i) => ! $i->is_demo_image) ?? $items->first(); @endphp
<x-page-hero eyebrow="Gallery" title="Gallery" subtitle="Arogya Mantra products and festive hampers, with representative wellness photographs until clinic photographs are added." :bg="$heroItem?->image" :bg-demo="(bool) $heroItem?->is_demo_image" :breadcrumbs="['Gallery' => null]" />
<section class="py-10 lg:py-14" x-data="{ filter: 'all', lightbox: null }">
    <div class="container-site">
        <div class="mb-10 flex flex-wrap justify-center gap-2">
            <button type="button" @click="filter = 'all'" :class="filter === 'all' ? 'bg-burgundy-600 text-white' : 'border border-sand bg-white'" class="rounded-full px-5 py-2 text-sm transition">All</button>
            @foreach ($categories as $k => $l)
                <button type="button" @click="filter = '{{ $k }}'" :class="filter === '{{ $k }}' ? 'bg-burgundy-600 text-white' : 'border border-sand bg-white'" class="rounded-full px-5 py-2 text-sm transition">{{ $l }}</button>
            @endforeach
        </div>
        <div class="columns-2 gap-4 md:columns-3 lg:columns-4">
            @foreach ($items as $item)
                <button type="button" x-show="filter === 'all' || filter === '{{ $item->category }}'" x-transition.opacity
                        @click="lightbox = { src: '{{ $item->url }}', alt: @js($item->alt ?: $item->title), demo: {{ $item->is_demo_image ? 'true' : 'false' }} }"
                        class="photo-edge img-zoom group mb-4 block w-full break-inside-avoid overflow-hidden rounded-2xl bg-white text-left shadow-soft" aria-label="Enlarge: {{ $item->title }}">
                    <x-picture :src="$item->image" :alt="$item->alt ?: $item->title" sizes="(min-width:1024px) 25vw, (min-width:768px) 33vw, 50vw" class="!h-auto w-full" />
                    <span class="absolute inset-x-0 bottom-0 translate-y-2 bg-gradient-to-t from-ink/75 to-transparent p-3 pt-8 text-sm text-white opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">{{ $item->title }}</span>
                    @if ($item->is_demo_image)<x-demo-chip class="!top-2 !right-2 !bottom-auto !px-2" label="Representative" />@endif
                </button>
            @endforeach
        </div>
    </div>
    <div x-cloak x-show="lightbox" x-transition.opacity class="fixed inset-0 z-[70] flex items-center justify-center bg-ink/85 p-4" @click="lightbox = null" @keydown.escape.window="lightbox = null" role="dialog" aria-modal="true">
        <figure class="relative" @click.stop>
            <template x-if="lightbox"><img :src="lightbox.src" :alt="lightbox.alt" class="max-h-[85vh] max-w-full rounded-2xl shadow-lift"></template>
            <figcaption class="mt-3 text-center text-sm text-white/85"><span x-text="lightbox?.alt"></span><span x-show="lightbox?.demo" class="ml-2 text-white/60">· Representative image</span></figcaption>
        </figure>
        <button type="button" @click="lightbox = null" class="absolute top-5 right-5 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" aria-label="Close"><i data-lucide="x" class="h-6 w-6"></i></button>
    </div>
</section>
@endsection
