@extends('admin.layouts.app')

@php $editing = $banner->exists; @endphp
@section('title', $editing ? 'Edit banner' : 'Add banner')
@section('actions')
    <a href="{{ route('admin.banners.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> All banners</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" enctype="multipart/form-data" class="card max-w-3xl p-5 sm:p-6">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @include('admin.partials.field', ['name' => 'placement', 'label' => 'Placement', 'type' => 'select', 'value' => $banner->placement, 'required' => true, 'placeholder' => false, 'options' => \App\Http\Controllers\Admin\BannerController::PLACEMENTS])
            @include('admin.partials.field', ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'value' => $banner->sort_order ?? 0, 'attrs' => ['min' => 0]])
            @include('admin.partials.field', ['name' => 'title', 'label' => 'Title', 'value' => $banner->title, 'required' => true, 'class' => 'sm:col-span-2', 'attrs' => ['maxlength' => 255]])
            @include('admin.partials.field', ['name' => 'subtitle', 'label' => 'Subtitle', 'type' => 'textarea', 'rows' => 2, 'value' => $banner->subtitle, 'class' => 'sm:col-span-2', 'attrs' => ['maxlength' => 500]])
            @include('admin.partials.field', ['name' => 'button_text', 'label' => 'Button text', 'value' => $banner->button_text, 'placeholder' => 'e.g. Shop now'])
            @include('admin.partials.field', ['name' => 'button_link', 'label' => 'Button link', 'value' => $banner->button_link, 'placeholder' => '/shop or https://…'])
            @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Image', 'path' => $banner->image, 'removable' => true, 'class' => 'sm:col-span-2', 'demo' => $banner->is_demo_image, 'aspect' => 'wide'])
            @include('admin.partials.checkbox', ['name' => 'is_active', 'label' => 'Active', 'checked' => $banner->is_active])
        </div>
        <div class="mt-6 flex justify-end"><button type="submit" class="btn-primary"><i data-lucide="check" class="h-4 w-4"></i> {{ $editing ? 'Save banner' : 'Create banner' }}</button></div>
    </form>
@endsection
