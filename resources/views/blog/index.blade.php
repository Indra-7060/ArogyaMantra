@extends('layouts.app')
@section('title', ($category ? $category->name.' Articles' : 'Blog').' — Ayurveda, Skin & Hair Care')
@section('meta_description', 'Articles on Ayurveda, Panchakarma, Yoga, skin care, hair care and wellness from Arogya Mantra, Hadapsar, Pune.')
@if ($posts->isEmpty())@section('noindex', '1')@endif
@section('content')
<x-page-hero eyebrow="Blog" :title="$category?->name ?? 'Wellness Journal'" subtitle="Reading on Ayurveda, Panchakarma, Yoga, skin and hair care." bg-key="panchabhoutik.image" :breadcrumbs="array_filter(['Blog' => $category ? route('blog.index') : null] + ($category ? [$category->name => null] : []), fn ($v) => true)" />
<section class="section">
    <div class="container-site grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-9">
            @if (request('q'))<p class="mb-6 text-ink-muted">Results for “{{ request('q') }}”</p>@endif
            @if ($posts->isEmpty())
                <div class="card p-12 text-center"><p class="font-serif text-2xl">No articles found</p></div>
            @else
                <div class="grid gap-8 sm:grid-cols-2 xl:grid-cols-3" data-reveal-stagger>@foreach ($posts as $post)@include('blog.partials.card', ['wide' => $loop->last && $loop->count % 2 === 1 && $loop->count > 1])@endforeach</div>
                {{ $posts->links() }}
            @endif
        </div>
        <aside class="space-y-8 lg:col-span-3">
            <form method="GET" action="{{ route('blog.index') }}"><label for="blog-q" class="form-label">Search articles</label><div class="relative"><input id="blog-q" type="search" name="q" value="{{ request('q') }}" class="form-input pr-10"><i data-lucide="search" class="pointer-events-none absolute top-1/2 right-3.5 h-4 w-4 -translate-y-1/2 text-ink-muted"></i></div></form>
            <div>
                <h2 class="form-label">Categories</h2>
                <ul class="space-y-1">
                    @foreach ($categories as $c)
                        <li><a href="{{ route('blog.category', $c) }}" class="flex justify-between rounded-lg px-3 py-2 text-base {{ $category?->id === $c->id ? 'bg-burgundy-50 font-medium text-burgundy-700' : 'text-ink-soft hover:bg-cream' }}">{{ $c->name }} <span class="text-xs text-ink-muted">{{ $c->posts_count }}</span></a></li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</section>
@endsection
