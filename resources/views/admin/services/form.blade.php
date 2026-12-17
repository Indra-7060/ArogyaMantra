@extends('admin.layouts.app')

@php $editing = $service->exists; @endphp
@section('title', $editing ? 'Edit service' : 'Add service')
@section('subtitle')
    @if ($editing)
        {{ $service->section_label }}
        @if ($service->needs_review)<span class="badge-sample ml-1">Pending doctor review</span>@endif
    @else
        Add a treatment, therapy or facility to one of the website sections.
    @endif
@endsection
@section('actions')
    <a href="{{ route('admin.services.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> All services</a>
    @if ($editing && $service->is_published)
        <a href="{{ route('services.show', $service) }}" target="_blank" rel="noopener" class="btn-secondary btn-sm"><i data-lucide="external-link" class="h-4 w-4"></i> View page</a>
    @endif
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.services.update', $service) : route('admin.services.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="min-w-0 space-y-6 xl:col-span-2">
            <section class="card p-5 sm:p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @include('admin.partials.field', ['name' => 'section', 'label' => 'Section', 'type' => 'select', 'value' => $service->section, 'required' => true, 'options' => \App\Models\Service::SECTIONS, 'class' => 'sm:col-span-2'])
                    @include('admin.partials.field', ['name' => 'name', 'label' => 'Name', 'value' => $service->name, 'required' => true, 'attrs' => ['maxlength' => 255]])
                    @include('admin.partials.field', ['name' => 'slug', 'label' => 'URL slug', 'value' => $service->slug, 'placeholder' => 'Generated from the name if blank'])
                    @include('admin.partials.field', ['name' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'rows' => 2, 'value' => $service->short_description, 'class' => 'sm:col-span-2', 'help' => 'Shown on cards (max 500 characters).', 'attrs' => ['maxlength' => 500]])
                    @include('admin.partials.field', ['name' => 'description', 'label' => 'Full description', 'type' => 'textarea', 'rows' => 12, 'value' => $service->description, 'class' => 'sm:col-span-2', 'help' => 'Blank line = new paragraph. Start a line with "## " for a section heading (3 or more headings add "On this page" links), "- " for a bullet, and wrap words in **double stars** for bold.',
                        'help' => 'Formatting: leave a blank line for a new paragraph · start a line with "- " for a bullet · "## " for a sub-heading · **text** for bold.'])
                    @include('admin.partials.field', ['name' => 'helpful_for', 'label' => 'Helpful for', 'type' => 'textarea', 'rows' => 5, 'value' => $service->helpful_for, 'class' => 'sm:col-span-2', 'help' => 'One condition or benefit per line.'])
                </div>
            </section>
            <section class="card p-5 sm:p-6">
                <h2 class="mb-4 text-2xl">Search engine listing</h2>
                <div class="grid grid-cols-1 gap-4">
                    @include('admin.partials.field', ['name' => 'meta_title', 'label' => 'Meta title', 'value' => $service->meta_title, 'attrs' => ['maxlength' => 255]])
                    @include('admin.partials.field', ['name' => 'meta_description', 'label' => 'Meta description', 'type' => 'textarea', 'rows' => 2, 'value' => $service->meta_description, 'attrs' => ['maxlength' => 500]])
                </div>
            </section>
        </div>
        <aside class="min-w-0 space-y-6">
            <section class="card space-y-3 p-5 sm:p-6">
                <h2 class="text-2xl">Publishing</h2>
                @include('admin.partials.checkbox', ['name' => 'is_published', 'label' => 'Published', 'help' => 'Visible on the website.', 'checked' => $service->is_published])
                @include('admin.partials.checkbox', ['name' => 'needs_review', 'label' => 'Pending doctor review', 'help' => 'Internal reminder only — not shown on the website. Untick once Dr. Vrushali has approved the clinical wording.', 'checked' => $service->needs_review])
                @include('admin.partials.field', ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'value' => $service->sort_order ?? 0, 'attrs' => ['min' => 0]])
                @include('admin.partials.field', ['name' => 'icon', 'label' => 'Icon', 'value' => $service->icon, 'placeholder' => 'e.g. leaf', 'help' => 'A Lucide icon name (lowercase, dashes), e.g. leaf, flower-2, droplets, sparkles, heart-pulse, sun.', 'attrs' => ['maxlength' => 40]])
                <button type="submit" class="btn-primary w-full"><i data-lucide="check" class="h-4 w-4"></i> {{ $editing ? 'Save changes' : 'Create service' }}</button>
            </section>
            <section class="card p-5 sm:p-6" id="image">
                <h2 class="mb-3 text-2xl">Image</h2>
                @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Service photo', 'path' => $service->image, 'removable' => true, 'demo' => $service->is_demo_image])
            </section>
        </aside>
    </form>
@endsection
