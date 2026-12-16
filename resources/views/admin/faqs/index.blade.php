@extends('admin.layouts.app')

@section('title', 'FAQs')
@section('subtitle', 'Frequently asked questions, shown on the matching website pages.')
@section('actions')
    <a href="{{ route('admin.faqs.create', request()->only('section')) }}" class="btn-primary btn-sm"><i data-lucide="plus" class="h-4 w-4"></i> Add FAQ</a>
@endsection

@section('content')
    <form method="GET" class="card mb-5 flex flex-wrap items-end gap-3 p-4">
        @include('admin.partials.field', ['name' => 'q', 'label' => 'Search', 'value' => request('q'), 'placeholder' => 'Question', 'class' => 'min-w-[12rem] flex-1'])
        @include('admin.partials.field', ['name' => 'section', 'label' => 'Section', 'type' => 'select', 'value' => request('section'), 'placeholder' => 'All sections', 'options' => \App\Models\Faq::SECTIONS, 'class' => 'w-52'])
        @include('admin.partials.field', ['name' => 'sample', 'label' => 'Data', 'type' => 'select', 'value' => request('sample'), 'placeholder' => 'All', 'options' => ['1' => 'Sample only'], 'class' => 'w-40'])
        @include('admin.partials.filter-bar', ['reset' => route('admin.faqs.index')])
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Question</th><th>Section</th><th class="w-16">Order</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-beige/60">
                    @forelse ($faqs as $faq)
                        <tr>
                            <td class="min-w-[18rem]"><a href="{{ route('admin.faqs.edit', $faq) }}" class="font-medium hover:text-burgundy-700">{{ $faq->question }}</a>
                                <span class="block text-xs text-ink-muted">{{ \Illuminate\Support\Str::limit($faq->answer, 110) }}</span></td>
                            <td class="whitespace-nowrap text-ink-soft">{{ \App\Models\Faq::SECTIONS[$faq->section] ?? $faq->section }}</td>
                            <td class="text-ink-muted">{{ $faq->sort_order }}</td>
                            <td><div class="flex flex-wrap gap-1">
                                @include('admin.partials.badge', ['status' => $faq->is_published ? 'published' : 'draft', 'label' => $faq->is_published ? 'Published' : 'Hidden'])
                                @if ($faq->is_sample)<span class="badge-sample">Sample</span>@endif
                            </div></td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn-ghost btn-sm"><i data-lucide="pencil" class="h-4 w-4"></i> Edit</a>
                                <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="inline" onsubmit="return confirm('Delete this FAQ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-ghost btn-sm text-ink-muted" title="Delete"><i data-lucide="trash-2" class="h-4 w-4"></i><span class="sr-only">Delete</span></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        @include('admin.partials.empty', ['colspan' => 5, 'icon' => 'circle-help', 'title' => 'No FAQs found'])
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $faqs->links('pagination::tailwind') }}</div>
@endsection
