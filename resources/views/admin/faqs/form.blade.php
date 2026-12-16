@extends('admin.layouts.app')

@php $editing = $faq->exists; @endphp
@section('title', $editing ? 'Edit FAQ' : 'Add FAQ')
@section('actions')
    <a href="{{ route('admin.faqs.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> All FAQs</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="card max-w-3xl p-5 sm:p-6">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @include('admin.partials.field', ['name' => 'section', 'label' => 'Section', 'type' => 'select', 'value' => $faq->section, 'required' => true, 'options' => \App\Models\Faq::SECTIONS])
            @include('admin.partials.field', ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'value' => $faq->sort_order ?? 0, 'attrs' => ['min' => 0]])
            @include('admin.partials.field', ['name' => 'question', 'label' => 'Question', 'value' => $faq->question, 'required' => true, 'class' => 'sm:col-span-2', 'attrs' => ['maxlength' => 255]])
            @include('admin.partials.field', ['name' => 'answer', 'label' => 'Answer', 'type' => 'textarea', 'rows' => 6, 'value' => $faq->answer, 'required' => true, 'class' => 'sm:col-span-2'])
            @include('admin.partials.checkbox', ['name' => 'is_published', 'label' => 'Published', 'checked' => $faq->is_published])
            @include('admin.partials.checkbox', ['name' => 'is_sample', 'label' => 'Sample answer', 'help' => 'Needs confirmation by the clinic.', 'checked' => $faq->is_sample])
        </div>
        <div class="mt-6 flex justify-end"><button type="submit" class="btn-primary"><i data-lucide="check" class="h-4 w-4"></i> {{ $editing ? 'Save' : 'Add FAQ' }}</button></div>
    </form>
@endsection
