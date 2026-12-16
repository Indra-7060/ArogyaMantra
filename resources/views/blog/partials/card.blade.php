@php
    // $wide: a lone last card in a 2-column row (tablet) lays out side by side and spans the row.
    $wide = $wide ?? false;
@endphp
<article class="card card-hover group flex flex-col overflow-hidden {{ $wide ? 'sm:col-span-2 sm:flex-row xl:col-span-1 xl:flex-col' : '' }}" data-reveal>
    <a href="{{ route('blog.show', $post) }}" class="img-zoom relative -mx-px -mt-px block aspect-[16/10] rounded-t-[var(--radius-card)] bg-cream {{ $wide ? 'sm:-mb-px sm:aspect-auto sm:min-h-64 sm:w-1/2 sm:shrink-0 sm:rounded-tr-none sm:rounded-l-[var(--radius-card)] xl:-mb-0 xl:aspect-[16/10] xl:min-h-0 xl:w-auto xl:rounded-l-none xl:rounded-t-[var(--radius-card)]' : '' }}">
        @if ($post->image_url)
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" class="h-full w-full object-cover">
        @else
            <x-image-placeholder :label="$post->category?->name ?? 'Arogya Mantra'" icon="book-open" />
        @endif
    </a>
    <div class="flex flex-1 flex-col p-6">
        <p class="text-xs tracking-[0.14em] text-gold-600 uppercase">{{ $post->category?->name }} · {{ $post->published_at?->format('d M Y') }}</p>
        <h3 class="mt-2 font-serif text-2xl leading-snug"><a href="{{ route('blog.show', $post) }}" class="hover:text-burgundy-700">{{ $post->title }}</a></h3>
        <p class="mt-3 line-clamp-3 text-base text-ink-soft">{{ $post->excerpt }}</p>
        <a href="{{ route('blog.show', $post) }}" class="link-arrow mt-auto pt-5 text-sm">Read article <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
    </div>
</article>
