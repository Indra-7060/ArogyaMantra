@extends('admin.layouts.app')

@section('title', 'Banners')
@section('subtitle', 'Promotional banners. The active banner with the lowest sort order is shown in each placement.')
@section('actions')
    <a href="{{ route('admin.banners.create') }}" class="btn-primary btn-sm"><i data-lucide="plus" class="h-4 w-4"></i> Add banner</a>
@endsection

@section('content')
    @php
        $activeImage = array_key_exists((string) request('image'), \App\Http\Controllers\Admin\AdminController::IMAGE_FILTERS) ? request('image') : null;
    @endphp
    <div class="mb-5 flex flex-wrap items-center gap-2">
        <span class="mr-1 text-xs font-semibold tracking-wide text-ink-muted uppercase">Image</span>
        <a href="{{ route('admin.banners.index') }}" @class(['rounded-full px-4 py-1.5 text-sm whitespace-nowrap', 'bg-burgundy-600 text-white' => ! $activeImage, 'bg-white text-ink-soft ring-1 ring-beige hover:bg-cream' => $activeImage])>Any</a>
        @foreach (\App\Http\Controllers\Admin\AdminController::IMAGE_FILTERS as $key => $label)
            <a href="{{ route('admin.banners.index', ['image' => $key]) }}" @class(['rounded-full px-4 py-1.5 text-sm whitespace-nowrap', 'bg-burgundy-600 text-white' => $activeImage === $key, 'bg-white text-ink-soft ring-1 ring-beige hover:bg-cream' => $activeImage !== $key])>{{ $label }}</a>
        @endforeach
    </div>

    @if ($banners->isEmpty())
        @include('admin.partials.empty', ['icon' => 'megaphone', 'title' => $activeImage ? 'No banners match this filter' : 'No banners yet', 'text' => $activeImage ? null : 'Add a promotional banner for the homepage or shop.'])
    @else
        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
            @foreach ($banners as $banner)
                <article class="card flex flex-col overflow-hidden sm:flex-row">
                    <div class="relative -mx-px -mt-px aspect-[16/9] overflow-hidden rounded-t-[var(--radius-card)] bg-cream sm:-mb-px sm:mt-[-1px] sm:mr-0 sm:aspect-auto sm:min-h-36 sm:w-48 sm:shrink-0 sm:rounded-tr-none sm:rounded-l-[var(--radius-card)]">
                        @if ($banner->image_url)
                            <img src="{{ $banner->image_url }}" alt="" class="h-full w-full object-cover sm:absolute sm:inset-0" loading="lazy">
                        @else
                            <span class="flex h-full min-h-24 w-full items-center justify-center text-ink-muted"><i data-lucide="image" class="h-6 w-6"></i></span>
                        @endif
                        <span class="absolute top-2 left-2">@include('admin.partials.image-status', ['demo' => $banner->is_demo_image, 'none' => ! $banner->image])</span>
                    </div>
                    <div class="flex min-w-0 flex-1 flex-col p-4">
                        <div class="mb-1 flex flex-wrap items-center gap-2">
                            <span class="badge bg-cream text-ink-soft">{{ \App\Http\Controllers\Admin\BannerController::PLACEMENTS[$banner->placement] ?? $banner->placement }}</span>
                            @include('admin.partials.badge', ['status' => $banner->is_active ? 'active' : 'inactive', 'label' => $banner->is_active ? 'Active' : 'Inactive'])
                            <span class="text-xs text-ink-muted">Order {{ $banner->sort_order }}</span>
                        </div>
                        <p class="font-medium">{{ $banner->title }}</p>
                        @if ($banner->subtitle)<p class="text-sm text-ink-muted">{{ \Illuminate\Support\Str::limit($banner->subtitle, 120) }}</p>@endif
                        @if ($banner->button_text)<p class="mt-1 text-xs break-words text-ink-soft">Button: “{{ $banner->button_text }}” → {{ $banner->button_link }}</p>@endif
                        <div class="mt-auto flex items-center justify-end gap-1 pt-3">
                            <a href="{{ route('admin.banners.edit', $banner) }}" class="btn-ghost btn-sm"><i data-lucide="pencil" class="h-4 w-4"></i> Edit</a>
                            <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" onsubmit="return confirm('Delete this banner?')">
                                @csrf @method('DELETE')
                                <button class="btn-ghost btn-sm text-ink-muted min-h-10 min-w-10 justify-center sm:min-h-0 sm:min-w-0" title="Delete"><i data-lucide="trash-2" class="h-4 w-4"></i><span class="sr-only">Delete</span></button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
