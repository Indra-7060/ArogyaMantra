@extends('admin.layouts.app')

@section('title', 'Blog posts')
@section('subtitle', 'Articles for the website blog. Only published posts with a publish date in the past are visible.')
@section('actions')
    <a href="{{ route('admin.blog-categories.index') }}" class="btn-ghost btn-sm"><i data-lucide="tag" class="h-4 w-4"></i> Categories</a>
    <a href="{{ route('admin.blog.create') }}" class="btn-primary btn-sm"><i data-lucide="plus" class="h-4 w-4"></i> New post</a>
@endsection

@section('content')
    <form method="GET" class="card mb-5 grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6 lg:items-end">
        @include('admin.partials.field', ['name' => 'q', 'label' => 'Search', 'value' => request('q'), 'placeholder' => 'Title', 'class' => 'sm:col-span-2'])
        @include('admin.partials.field', ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'value' => request('status'), 'placeholder' => 'Any', 'options' => \App\Http\Controllers\Admin\BlogPostController::STATUSES])
        @include('admin.partials.field', ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'value' => request('category'), 'placeholder' => 'All', 'options' => $categories->pluck('name', 'id')])
        @include('admin.partials.field', ['name' => 'sample', 'label' => 'Data', 'type' => 'select', 'value' => request('sample'), 'placeholder' => 'All', 'options' => ['1' => 'Sample only']])
        @include('admin.partials.field', ['name' => 'image', 'label' => 'Featured image', 'type' => 'select', 'value' => request('image'), 'placeholder' => 'Any', 'options' => \App\Http\Controllers\Admin\AdminController::IMAGE_FILTERS])
        <div class="sm:col-span-2 lg:col-span-6">@include('admin.partials.filter-bar', ['reset' => route('admin.blog.index')])</div>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Post</th><th>Category</th><th>Status</th><th>Published</th><th class="text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-beige/60">
                    @forelse ($posts as $post)
                        @php $live = $post->status === 'published' && $post->published_at && $post->published_at->lte(now()); @endphp
                        <tr>
                            <td class="min-w-[16rem]">
                                <div class="flex items-start gap-3">
                                    <div class="aspect-[4/3] w-20 shrink-0 overflow-hidden rounded-lg border border-beige bg-cream">
                                        @if ($post->image_url)
                                            <img src="{{ $post->image_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                                        @else
                                            <span class="flex h-full w-full items-center justify-center text-ink-muted"><i data-lucide="image" class="h-5 w-5"></i></span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.blog.edit', $post) }}" class="font-medium hover:text-burgundy-700">{{ $post->title }}</a>
                                        <span class="block text-xs text-ink-muted">{{ $post->author_name ?: 'No author' }}</span>
                                        <div class="mt-1 flex flex-wrap gap-1">
                                            @include('admin.partials.image-status', ['demo' => $post->is_demo_image, 'none' => ! $post->featured_image])
                                            @if ($post->is_sample)<span class="badge-sample">Sample</span>@endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-ink-soft">{{ $post->category?->name ?? '—' }}</td>
                            <td>
                                @if ($post->status === 'published' && ! $live)
                                    @include('admin.partials.badge', ['status' => 'confirmed', 'label' => 'Scheduled'])
                                @else
                                    @include('admin.partials.badge', ['status' => $post->status])
                                @endif
                            </td>
                            <td class="whitespace-nowrap text-ink-soft">{{ $post->published_at?->format('d M Y') ?? '—' }}</td>
                            <td class="text-right whitespace-nowrap">
                                @if ($live)
                                    <a href="{{ route('blog.show', $post) }}" target="_blank" rel="noopener" class="btn-ghost btn-sm" title="View on website"><i data-lucide="eye" class="h-4 w-4"></i><span class="sr-only">View</span></a>
                                @endif
                                <a href="{{ route('admin.blog.edit', $post) }}" class="btn-ghost btn-sm"><i data-lucide="pencil" class="h-4 w-4"></i> Edit</a>
                                <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="inline" onsubmit="return confirm('Delete this post? It will be removed from the website.')">
                                    @csrf @method('DELETE')
                                    <button class="btn-ghost btn-sm text-ink-muted" title="Delete"><i data-lucide="trash-2" class="h-4 w-4"></i><span class="sr-only">Delete</span></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        @include('admin.partials.empty', ['colspan' => 5, 'icon' => 'book-open', 'title' => 'No posts found', 'text' => request()->hasAny(['q', 'status', 'category', 'sample', 'image']) ? 'Try clearing the filters.' : 'Write the first article.'])
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $posts->links('pagination::tailwind') }}</div>
@endsection
