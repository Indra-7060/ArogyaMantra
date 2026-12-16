@extends('admin.layouts.app')

@php $editing = $post->exists; @endphp
@section('title', $editing ? 'Edit post' : 'New blog post')
@section('subtitle', $editing ? $post->title : 'Write an article for the website blog.')
@section('actions')
    <a href="{{ route('admin.blog.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> All posts</a>
    @if ($editing && $post->status === 'published' && $post->published_at?->lte(now()))
        <a href="{{ route('blog.show', $post) }}" target="_blank" rel="noopener" class="btn-secondary btn-sm"><i data-lucide="external-link" class="h-4 w-4"></i> View post</a>
    @endif
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.blog.update', $post) : route('admin.blog.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="min-w-0 space-y-6 xl:col-span-2">
            <section class="card p-5 sm:p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @include('admin.partials.field', ['name' => 'title', 'label' => 'Title', 'value' => $post->title, 'required' => true, 'class' => 'sm:col-span-2', 'attrs' => ['maxlength' => 255]])
                    @include('admin.partials.field', ['name' => 'slug', 'label' => 'URL slug', 'value' => $post->slug, 'placeholder' => 'Generated from the title if blank'])
                    @include('admin.partials.field', ['name' => 'blog_category_id', 'label' => 'Category', 'type' => 'select', 'value' => $post->blog_category_id, 'placeholder' => 'Uncategorised', 'options' => $categories->pluck('name', 'id')])
                    @include('admin.partials.field', ['name' => 'excerpt', 'label' => 'Excerpt', 'type' => 'textarea', 'rows' => 2, 'value' => $post->excerpt, 'class' => 'sm:col-span-2', 'help' => 'Short summary shown on the blog list (max 500 characters).', 'attrs' => ['maxlength' => 500]])
                    @include('admin.partials.field', ['name' => 'body', 'label' => 'Article', 'type' => 'textarea', 'rows' => 18, 'value' => $post->body, 'required' => true, 'class' => 'sm:col-span-2',
                        'help' => 'Formatting: leave a blank line for a new paragraph · start a line with "- " for a bullet · "## " for a sub-heading · **text** for bold.'])
                </div>
            </section>
            <section class="card p-5 sm:p-6">
                <h2 class="mb-4 text-2xl">Search engine listing</h2>
                <div class="grid grid-cols-1 gap-4">
                    @include('admin.partials.field', ['name' => 'meta_title', 'label' => 'Meta title', 'value' => $post->meta_title, 'attrs' => ['maxlength' => 255]])
                    @include('admin.partials.field', ['name' => 'meta_description', 'label' => 'Meta description', 'type' => 'textarea', 'rows' => 2, 'value' => $post->meta_description, 'attrs' => ['maxlength' => 500]])
                </div>
            </section>
        </div>
        <aside class="min-w-0 space-y-6">
            <section class="card space-y-4 p-5 sm:p-6">
                <h2 class="text-2xl">Publishing</h2>
                @include('admin.partials.field', ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'placeholder' => false, 'value' => $post->status, 'required' => true, 'options' => \App\Http\Controllers\Admin\BlogPostController::STATUSES])
                @include('admin.partials.field', ['name' => 'published_at', 'label' => 'Publish date', 'type' => 'datetime-local', 'value' => $post->published_at?->format('Y-m-d\TH:i'), 'help' => 'Blank = now, when published. A future date schedules the post.'])
                @include('admin.partials.field', ['name' => 'author_name', 'label' => 'Author shown on the post', 'value' => $post->author_name, 'attrs' => ['maxlength' => 255]])
                @include('admin.partials.checkbox', ['name' => 'is_sample', 'label' => 'Sample article', 'help' => 'Demo content to be replaced or approved by the doctor.', 'checked' => $post->is_sample])
                <button type="submit" class="btn-primary w-full"><i data-lucide="check" class="h-4 w-4"></i> {{ $editing ? 'Save post' : 'Create post' }}</button>
            </section>
            <section class="card p-5 sm:p-6" id="image">
                @include('admin.partials.image-field', ['name' => 'featured_image', 'label' => 'Featured image', 'path' => $post->featured_image, 'removable' => true, 'demo' => $post->is_demo_image, 'aspect' => 'wide'])
            </section>
        </aside>
    </form>
@endsection
