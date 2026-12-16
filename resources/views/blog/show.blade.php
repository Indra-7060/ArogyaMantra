@extends('layouts.app')
@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description ?: $post->excerpt)
@section('og_type', 'article')
@if ($post->image_url)@section('og_image', $post->image_url)@endif
@push('head')
<script type="application/ld+json">{!! json_encode(array_filter(['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $post->title, 'description' => $post->excerpt, 'image' => $post->image_url,
    'datePublished' => $post->published_at?->toAtomString(), 'dateModified' => $post->updated_at?->toAtomString(), 'author' => ['@type' => 'Organization', 'name' => $post->author_name ?: 'Arogya Mantra'],
    'publisher' => ['@type' => 'Organization', 'name' => setting('site_name'), 'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo/arogya-mantra-logo-burgundy-480.png')]], 'mainEntityOfPage' => route('blog.show', $post)]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@section('content')
<article>
    <header class="bg-texture border-b border-beige/70">
        <div class="container-site max-w-4xl py-14 text-center lg:py-20 animate-fade-up">
            <nav aria-label="Breadcrumb" class="mb-5 text-sm text-ink-muted"><a href="{{ route('blog.index') }}" class="hover:text-burgundy-600">Blog</a>@if ($post->category) / <a href="{{ route('blog.category', $post->category) }}" class="hover:text-burgundy-600">{{ $post->category->name }}</a>@endif</nav>
            <h1 class="heading-xl">{{ $post->title }}</h1>
            <p class="mt-5 text-ink-muted">{{ $post->author_name ?: 'Arogya Mantra' }} · <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('d F Y') }}</time> · {{ $post->reading_minutes }} min read</p>
            @if ($post->is_sample)<p class="mt-4"><span class="badge-sample">Draft article — pending review by the clinic</span></p>@endif
        </div>
    </header>
    @if ($post->image_url)
        <div class="container-site max-w-5xl"><div class="photo-edge mt-8 aspect-[16/10] overflow-hidden rounded-[1.5rem] shadow-lift sm:aspect-[16/8] lg:mt-10 lg:rounded-[2rem]"><img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="h-full w-full object-cover"></div></div>
    @endif
    <div class="container-site max-w-3xl py-14"><div class="prose-am text-lg">{{ rich_text($post->body) }}</div>
        <p class="mt-10 rounded-xl bg-cream px-5 py-4 text-sm text-ink-muted">{{ content('legal.disclaimer') }}</p>
    </div>
</article>
@if ($related->isNotEmpty())
<section class="bg-white py-10 lg:py-14">
    <div class="container-site"><x-section-heading eyebrow="Keep reading" title="Related articles" /><div class="grid gap-8 {{ $related->count() >= 3 ? 'sm:grid-cols-2 xl:grid-cols-3' : 'mx-auto max-w-4xl sm:grid-cols-2' }}" data-reveal-stagger>@foreach ($related as $post)@include('blog.partials.card', ['wide' => $related->count() >= 3 && $loop->last && $loop->count % 2 === 1])@endforeach</div></div>
</section>
@endif
<x-cta-band />
@endsection
