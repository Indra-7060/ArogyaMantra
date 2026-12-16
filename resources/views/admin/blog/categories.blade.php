@extends('admin.layouts.app')

@section('title', 'Blog categories')
@section('subtitle', 'Group blog posts by topic. Deleting a category keeps its posts (they become uncategorised).')
@section('actions')
    <a href="{{ route('admin.blog.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> Blog posts</a>
@endsection

@section('content')
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="min-w-0 space-y-3 xl:col-span-2">
            @forelse ($categories as $category)
                <div class="card p-4" x-data="{ edit: {{ $errors->any() && (int) old('_category') === $category->id ? 'true' : 'false' }} }">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-medium">{{ $category->name }}</p>
                            <p class="text-xs text-ink-muted">/{{ $category->slug }} · {{ $category->posts_count }} {{ \Illuminate\Support\Str::plural('post', $category->posts_count) }} · order {{ $category->sort_order }}</p>
                        </div>
                        <div class="flex items-center gap-1">
                            <button type="button" class="btn-ghost btn-sm" @click="edit = ! edit"><i data-lucide="pencil" class="h-4 w-4"></i> Edit</button>
                            <form method="POST" action="{{ route('admin.blog-categories.destroy', $category) }}" onsubmit="return confirm('Delete this category? Its posts will stay but become uncategorised.')">
                                @csrf @method('DELETE')
                                <button class="btn-ghost btn-sm text-ink-muted" title="Delete"><i data-lucide="trash-2" class="h-4 w-4"></i><span class="sr-only">Delete</span></button>
                            </form>
                        </div>
                    </div>
                    <form x-show="edit" x-cloak method="POST" action="{{ route('admin.blog-categories.update', $category) }}" class="mt-4 grid grid-cols-1 gap-3 border-t border-beige/70 pt-4 sm:grid-cols-3">
                        @csrf @method('PUT')
                        <input type="hidden" name="_category" value="{{ $category->id }}">
                        @php $useOld = (int) old('_category') === $category->id; @endphp
                        <label class="sm:col-span-2"><span class="form-label">Name *</span><input type="text" name="name" value="{{ $useOld ? old('name') : $category->name }}" required maxlength="255" class="form-input py-2.5"></label>
                        <label><span class="form-label">Sort order</span><input type="number" min="0" name="sort_order" value="{{ $useOld ? old('sort_order') : $category->sort_order }}" class="form-input py-2.5"></label>
                        <label class="sm:col-span-3"><span class="form-label">URL slug</span><input type="text" name="slug" value="{{ $useOld ? old('slug') : $category->slug }}" class="form-input py-2.5"></label>
                        <label class="sm:col-span-3"><span class="form-label">Description</span><textarea name="description" rows="2" class="form-input py-2.5">{{ $useOld ? old('description') : $category->description }}</textarea></label>
                        <div class="sm:col-span-3"><button type="submit" class="btn-primary btn-sm"><i data-lucide="check" class="h-4 w-4"></i> Save</button></div>
                    </form>
                </div>
            @empty
                @include('admin.partials.empty', ['icon' => 'tag', 'title' => 'No blog categories yet', 'text' => 'Add one using the form.'])
            @endforelse
        </div>
        <aside class="min-w-0">
            <form method="POST" action="{{ route('admin.blog-categories.store') }}" class="card space-y-3 p-5">
                @csrf
                <h2 class="text-2xl">Add category</h2>
                @php $newOld = old('_category') === 'new'; @endphp
                <input type="hidden" name="_category" value="new">
                <label class="block"><span class="form-label">Name <span class="text-burgundy-600">*</span></span><input type="text" name="name" value="{{ $newOld ? old('name') : '' }}" required maxlength="255" class="form-input py-2.5"></label>
                <label class="block"><span class="form-label">URL slug</span><input type="text" name="slug" value="{{ $newOld ? old('slug') : '' }}" placeholder="Generated if blank" class="form-input py-2.5"></label>
                <label class="block"><span class="form-label">Sort order</span><input type="number" min="0" name="sort_order" value="{{ $newOld ? old('sort_order') : 0 }}" class="form-input py-2.5"></label>
                <label class="block"><span class="form-label">Description</span><textarea name="description" rows="2" class="form-input py-2.5">{{ $newOld ? old('description') : '' }}</textarea></label>
                <button type="submit" class="btn-primary btn-sm w-full"><i data-lucide="plus" class="h-4 w-4"></i> Add category</button>
            </form>
        </aside>
    </div>
@endsection
