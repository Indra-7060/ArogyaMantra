@extends('admin.layouts.app')

@php $editing = $category->exists; @endphp
@section('title', $editing ? 'Edit category' : 'Add category')
@section('subtitle', $editing ? $category->name.' · '.$category->products_count.' product(s)' : 'Create a shop category and choose which collection (SHOP menu column) it belongs to.')
@section('actions')
    <a href="{{ route('admin.categories.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> All categories</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="min-w-0 space-y-6 xl:col-span-2">
            <section class="card p-5 sm:p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @include('admin.partials.field', ['name' => 'name', 'label' => 'Name', 'value' => $category->name, 'required' => true, 'attrs' => ['maxlength' => 255]])
                    @include('admin.partials.field', ['name' => 'slug', 'label' => 'URL slug', 'value' => $category->slug, 'placeholder' => 'Generated from the name if blank'])
                    @include('admin.partials.field', ['name' => 'collection', 'label' => 'Collection', 'type' => 'select', 'value' => $category->collection, 'required' => true, 'options' => \App\Models\ProductCategory::COLLECTIONS])
                    @include('admin.partials.field', ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'value' => $category->sort_order ?? 0, 'attrs' => ['min' => 0]])
                    @include('admin.partials.field', ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4, 'value' => $category->description, 'class' => 'sm:col-span-2'])
                    @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Category image', 'path' => $category->image, 'removable' => true, 'class' => 'sm:col-span-2', 'demo' => $category->is_demo_image])
                </div>
            </section>
            <section class="card p-5 sm:p-6">
                <h2 class="mb-4 text-2xl">Search engine listing</h2>
                <div class="grid grid-cols-1 gap-4">
                    @include('admin.partials.field', ['name' => 'meta_title', 'label' => 'Meta title', 'value' => $category->meta_title, 'attrs' => ['maxlength' => 255]])
                    @include('admin.partials.field', ['name' => 'meta_description', 'label' => 'Meta description', 'type' => 'textarea', 'rows' => 2, 'value' => $category->meta_description, 'attrs' => ['maxlength' => 500]])
                </div>
            </section>
        </div>
        <aside class="min-w-0">
            <section class="card space-y-4 p-5 sm:p-6">
                @include('admin.partials.checkbox', ['name' => 'is_active', 'label' => 'Active', 'help' => 'Hidden categories (and their products) do not appear in the shop.', 'checked' => $category->is_active])
                <button type="submit" class="btn-primary w-full"><i data-lucide="check" class="h-4 w-4"></i> {{ $editing ? 'Save changes' : 'Create category' }}</button>
            </section>
        </aside>
    </form>
@endsection
