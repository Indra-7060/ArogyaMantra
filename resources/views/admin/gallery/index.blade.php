@extends('admin.layouts.app')

@section('title', 'Gallery')
@section('subtitle', 'Photos shown on the public gallery page.')
@section('actions')
    <a href="{{ route('admin.gallery.create') }}" class="btn-primary btn-sm"><i data-lucide="upload" class="h-4 w-4"></i> Upload image</a>
@endsection

@section('content')
    @php
        $activeCategory = request('category');
        $activeImage = array_key_exists((string) request('image'), \App\Http\Controllers\Admin\AdminController::IMAGE_FILTERS) ? request('image') : null;
        $pill = 'shrink-0 rounded-full px-4 py-1.5 text-sm whitespace-nowrap transition';
        $pillOn = 'bg-burgundy-600 text-white';
        $pillOff = 'bg-white text-ink-soft ring-1 ring-beige hover:bg-cream';
    @endphp
    <div class="card mb-5 space-y-3 p-4">
        <div class="flex flex-wrap items-center gap-2">
            <span class="w-full text-xs font-semibold tracking-wide text-ink-muted uppercase sm:w-20">Category</span>
            <a href="{{ route('admin.gallery.index', array_filter(['image' => $activeImage])) }}" class="{{ $pill }} {{ ! $activeCategory ? $pillOn : $pillOff }}">All</a>
            @foreach (\App\Models\GalleryItem::CATEGORIES as $key => $label)
                <a href="{{ route('admin.gallery.index', array_filter(['category' => $key, 'image' => $activeImage])) }}" class="{{ $pill }} {{ $activeCategory === $key ? $pillOn : $pillOff }}">{{ $label }}</a>
            @endforeach
        </div>
        <div class="flex flex-wrap items-center gap-2 border-t border-beige/70 pt-3">
            <span class="w-full text-xs font-semibold tracking-wide text-ink-muted uppercase sm:w-20">Image</span>
            <a href="{{ route('admin.gallery.index', array_filter(['category' => $activeCategory])) }}" class="{{ $pill }} {{ ! $activeImage ? $pillOn : $pillOff }}">Any</a>
            @foreach (['demo' => 'Demo images', 'client' => 'Client photos'] as $key => $label)
                <a href="{{ route('admin.gallery.index', array_filter(['category' => $activeCategory, 'image' => $key])) }}" class="{{ $pill }} {{ $activeImage === $key ? $pillOn : $pillOff }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>

    @if ($items->isEmpty())
        @if ($activeCategory || $activeImage)
            @include('admin.partials.empty', ['icon' => 'image', 'title' => 'No images match these filters', 'text' => 'Try another category or image type.'])
        @else
            @include('admin.partials.empty', ['icon' => 'image', 'title' => 'No gallery images', 'text' => 'Upload clinic, product and event photos.'])
        @endif
    @else
        <p class="mb-3 text-sm text-ink-muted">{{ $items->total() }} {{ \Illuminate\Support\Str::plural('image', $items->total()) }}</p>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4">
            @foreach ($items as $item)
                <figure class="card flex min-w-0 flex-col overflow-hidden">
                    <a href="{{ route('admin.gallery.edit', $item) }}" class="relative -mx-px -mt-px block aspect-[4/3] overflow-hidden rounded-t-[var(--radius-card)] bg-cream" title="Edit {{ $item->title }}">
                        <img src="{{ $item->url }}" alt="{{ $item->alt ?: $item->title }}" class="h-full w-full object-cover" loading="lazy">
                        <span class="absolute top-2 left-2 flex flex-wrap gap-1">
                            @include('admin.partials.image-status', ['demo' => $item->is_demo_image])
                            @unless ($item->is_published)<span class="badge bg-ink/80 text-white">Hidden</span>@endunless
                        </span>
                    </a>
                    <figcaption class="flex flex-1 flex-col p-3">
                        <p class="truncate text-sm font-medium" title="{{ $item->title }}">{{ $item->title }}</p>
                        <p class="truncate text-xs text-ink-muted">{{ \App\Models\GalleryItem::CATEGORIES[$item->category] ?? $item->category }} · order {{ $item->sort_order }}</p>
                        <div class="mt-auto flex items-center justify-between gap-1 pt-2">
                            <a href="{{ route('admin.gallery.edit', $item) }}" class="btn-ghost btn-sm px-2"><i data-lucide="pencil" class="h-4 w-4"></i> Edit</a>
                            <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" onsubmit="return confirm('Delete this image from the gallery?')">
                                @csrf @method('DELETE')
                                <button class="btn-ghost btn-sm px-2 text-ink-muted min-h-10 min-w-10 justify-center sm:min-h-0 sm:min-w-0" title="Delete"><i data-lucide="trash-2" class="h-4 w-4"></i><span class="sr-only">Delete</span></button>
                            </form>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    @endif
    <div class="mt-5">{{ $items->links('pagination::tailwind') }}</div>
@endsection
