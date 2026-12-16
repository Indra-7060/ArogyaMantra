@extends('admin.layouts.app')

@php $editing = $item->exists; @endphp
@section('title', $editing ? 'Edit gallery image' : 'Upload gallery image')
@section('actions')
    <a href="{{ route('admin.gallery.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> Gallery</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.gallery.update', $item) : route('admin.gallery.store') }}" enctype="multipart/form-data" class="card max-w-3xl p-5 sm:p-6">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Image', 'path' => $item->image, 'required' => ! $editing, 'class' => 'sm:col-span-2', 'demo' => $item->is_demo_image])
            @include('admin.partials.field', ['name' => 'title', 'label' => 'Title', 'value' => $item->title, 'required' => true, 'attrs' => ['maxlength' => 255]])
            @include('admin.partials.field', ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'value' => $item->category, 'required' => true, 'options' => \App\Models\GalleryItem::CATEGORIES])
            @include('admin.partials.field', ['name' => 'alt', 'label' => 'Alt text', 'value' => $item->alt, 'class' => 'sm:col-span-2', 'help' => 'Describe the photo for screen readers and search engines.', 'attrs' => ['maxlength' => 255]])
            @include('admin.partials.field', ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'value' => $item->sort_order ?? 0, 'attrs' => ['min' => 0]])
            <div class="flex items-end">@include('admin.partials.checkbox', ['name' => 'is_published', 'label' => 'Show on website', 'checked' => $item->is_published, 'class' => 'w-full'])</div>
        </div>
        <div class="mt-6 flex justify-end"><button type="submit" class="btn-primary"><i data-lucide="check" class="h-4 w-4"></i> {{ $editing ? 'Save' : 'Upload' }}</button></div>
    </form>
@endsection
