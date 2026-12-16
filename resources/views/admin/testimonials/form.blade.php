@extends('admin.layouts.app')

@php $editing = $testimonial->exists; @endphp
@section('title', $editing ? 'Edit testimonial' : 'Add testimonial')
@section('actions')
    <a href="{{ route('admin.testimonials.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> All testimonials</a>
@endsection

@section('content')
    @include('admin.testimonials._notice')
    <form method="POST" action="{{ $editing ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" class="card max-w-3xl p-5 sm:p-6">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @include('admin.partials.field', ['name' => 'name', 'label' => 'Name', 'value' => $testimonial->name, 'required' => true, 'help' => 'As the person agreed to be named (e.g. first name and initial).', 'attrs' => ['maxlength' => 255]])
            @include('admin.partials.field', ['name' => 'location', 'label' => 'Location', 'value' => $testimonial->location, 'placeholder' => 'e.g. Hadapsar, Pune'])
            @include('admin.partials.field', ['name' => 'service', 'label' => 'Treatment / product', 'value' => $testimonial->service, 'placeholder' => 'e.g. Panchakarma'])
            @include('admin.partials.field', ['name' => 'rating', 'label' => 'Rating', 'type' => 'select', 'value' => $testimonial->rating, 'placeholder' => 'No rating', 'options' => [5 => '★★★★★ (5)', 4 => '★★★★ (4)', 3 => '★★★ (3)', 2 => '★★ (2)', 1 => '★ (1)']])
            @include('admin.partials.field', ['name' => 'content', 'label' => 'Testimonial', 'type' => 'textarea', 'rows' => 6, 'value' => $testimonial->content, 'required' => true, 'class' => 'sm:col-span-2'])
            @include('admin.partials.field', ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'value' => $testimonial->sort_order ?? 0, 'attrs' => ['min' => 0]])
            <div></div>
            @include('admin.partials.checkbox', ['name' => 'is_approved', 'label' => 'Approved — genuine and consented', 'help' => 'I confirm this feedback is real and the person agreed to it being published.', 'checked' => $testimonial->is_approved])
            @include('admin.partials.checkbox', ['name' => 'is_sample', 'label' => 'Sample / placeholder', 'help' => 'Sample testimonials are never shown on the website.', 'checked' => $testimonial->is_sample])
        </div>
        <div class="mt-6 flex justify-end"><button type="submit" class="btn-primary"><i data-lucide="check" class="h-4 w-4"></i> {{ $editing ? 'Save' : 'Add testimonial' }}</button></div>
    </form>
@endsection
