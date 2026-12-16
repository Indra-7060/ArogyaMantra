@extends('admin.layouts.app')

@section('title', 'Testimonials')
@section('actions')
    <a href="{{ route('admin.testimonials.create') }}" class="btn-primary btn-sm"><i data-lucide="plus" class="h-4 w-4"></i> Add testimonial</a>
@endsection

@section('content')
    @include('admin.testimonials._notice')

    <form method="GET" class="card mb-5 flex flex-wrap items-end gap-3 p-4">
        @include('admin.partials.field', ['name' => 'q', 'label' => 'Search', 'value' => request('q'), 'placeholder' => 'Name or text', 'class' => 'min-w-[12rem] flex-1'])
        @include('admin.partials.field', ['name' => 'approved', 'label' => 'Approval', 'type' => 'select', 'value' => request('approved'), 'placeholder' => 'All', 'options' => ['1' => 'Approved', '0' => 'Not approved'], 'class' => 'w-44'])
        @include('admin.partials.field', ['name' => 'sample', 'label' => 'Data', 'type' => 'select', 'value' => request('sample'), 'placeholder' => 'All', 'options' => ['1' => 'Sample only'], 'class' => 'w-40'])
        @include('admin.partials.filter-bar', ['reset' => route('admin.testimonials.index')])
    </form>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        @forelse ($testimonials as $t)
            @php $public = $t->is_approved && ! $t->is_sample; @endphp
            <article class="card flex flex-col p-5">
                <div class="mb-3 flex flex-wrap items-center gap-2">
                    @if ($public)
                        @include('admin.partials.badge', ['status' => 'published', 'label' => 'Shown on website'])
                    @else
                        @include('admin.partials.badge', ['status' => 'draft', 'label' => 'Hidden'])
                    @endif
                    @if ($t->is_sample)<span class="badge-sample">Sample</span>@endif
                    @if ($t->rating)<span class="text-xs text-gold-600" aria-label="{{ $t->rating }} out of 5">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</span>@endif
                    <span class="ml-auto text-xs text-ink-muted">Order {{ $t->sort_order }}</span>
                </div>
                <blockquote class="flex-1 text-sm text-ink-soft">“{{ \Illuminate\Support\Str::limit($t->content, 280) }}”</blockquote>
                <div class="mt-4 flex flex-wrap items-end justify-between gap-2">
                    <p class="text-sm"><span class="font-medium">{{ $t->name }}</span>
                        <span class="block text-xs text-ink-muted">{{ collect([$t->location, $t->service])->filter()->implode(' · ') ?: '—' }}</span></p>
                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.testimonials.edit', $t) }}" class="btn-ghost btn-sm"><i data-lucide="pencil" class="h-4 w-4"></i> Edit</a>
                        <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" onsubmit="return confirm('Delete this testimonial?')">
                            @csrf @method('DELETE')
                            <button class="btn-ghost btn-sm text-ink-muted min-h-10 min-w-10 justify-center sm:min-h-0 sm:min-w-0" title="Delete"><i data-lucide="trash-2" class="h-4 w-4"></i><span class="sr-only">Delete</span></button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="lg:col-span-2">@include('admin.partials.empty', ['icon' => 'quote', 'title' => 'No testimonials found'])</div>
        @endforelse
    </div>
    <div class="mt-5">{{ $testimonials->links('pagination::tailwind') }}</div>
@endsection
