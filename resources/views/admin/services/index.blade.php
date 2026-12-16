@extends('admin.layouts.app')

@section('title', 'Treatments & services')
@section('subtitle', 'Clinical content shown on the treatment pages. Items marked “Pending doctor review” should be checked by Dr. Vrushali before launch.')
@section('actions')
    <a href="{{ route('admin.services.create', request()->only('section')) }}" class="btn-primary btn-sm"><i data-lucide="plus" class="h-4 w-4"></i> Add service</a>
@endsection

@section('content')
    <form method="GET" class="card mb-5 grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6 lg:items-end">
        @include('admin.partials.field', ['name' => 'q', 'label' => 'Search', 'value' => request('q'), 'placeholder' => 'Name'])
        @include('admin.partials.field', ['name' => 'section', 'label' => 'Section', 'type' => 'select', 'value' => request('section'), 'placeholder' => 'All sections', 'options' => \App\Models\Service::SECTIONS, 'class' => 'lg:col-span-2'])
        @include('admin.partials.field', ['name' => 'needs_review', 'label' => 'Review', 'type' => 'select', 'value' => request('needs_review'), 'placeholder' => 'All', 'options' => ['1' => 'Pending doctor review']])
        @include('admin.partials.field', ['name' => 'image', 'label' => 'Image', 'type' => 'select', 'value' => request('image'), 'placeholder' => 'Any image', 'options' => \App\Http\Controllers\Admin\AdminController::IMAGE_FILTERS])
        @include('admin.partials.filter-bar', ['reset' => route('admin.services.index')])
    </form>

    @forelse ($grouped as $key => $group)
        <section class="mb-6">
            <div class="mb-2 flex items-center justify-between gap-3">
                <h2 class="text-2xl">{{ $group['label'] }} <span class="font-sans text-sm font-normal text-ink-muted">({{ $group['items']->count() }})</span></h2>
                <a href="{{ route('admin.services.create', ['section' => $key]) }}" class="btn-ghost btn-sm"><i data-lucide="plus" class="h-4 w-4"></i> Add</a>
            </div>
            <div class="card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="admin-table">
                        <thead><tr><th class="w-16">Order</th><th>Service</th><th>Image</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                        <tbody class="divide-y divide-beige/60">
                            @foreach ($group['items'] as $service)
                                <tr>
                                    <td class="text-ink-muted">{{ $service->sort_order }}</td>
                                    <td class="min-w-[16rem]">
                                        <div class="flex items-start gap-3">
                                            <a href="{{ route('admin.services.edit', $service) }}#image" class="aspect-[4/3] w-20 shrink-0 overflow-hidden rounded-lg border border-beige bg-cream" tabindex="-1" aria-hidden="true">
                                                @if ($service->image_url)
                                                    <img src="{{ $service->image_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                                                @else
                                                    <span class="flex h-full w-full items-center justify-center text-ink-muted"><i data-lucide="image" class="h-5 w-5"></i></span>
                                                @endif
                                            </a>
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.services.edit', $service) }}" class="font-medium hover:text-burgundy-700">{{ $service->name }}</a>
                                                @if ($service->short_description)<span class="block text-xs text-ink-muted">{{ \Illuminate\Support\Str::limit($service->short_description, 90) }}</span>@endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>@include('admin.partials.image-status', ['demo' => $service->is_demo_image, 'none' => ! $service->image])</td>
                                    <td>
                                        <div class="flex flex-wrap gap-1">
                                            @include('admin.partials.badge', ['status' => $service->is_published ? 'published' : 'draft', 'label' => $service->is_published ? 'Published' : 'Hidden'])
                                            @if ($service->needs_review)<span class="badge-sample">Pending doctor review</span>@endif
                                        </div>
                                    </td>
                                    <td class="text-right whitespace-nowrap">
                                        @if ($service->is_published)
                                            <a href="{{ route('services.show', $service) }}" target="_blank" rel="noopener" class="btn-ghost btn-sm" title="View on website"><i data-lucide="eye" class="h-4 w-4"></i><span class="sr-only">View</span></a>
                                        @endif
                                        <a href="{{ route('admin.services.edit', $service) }}" class="btn-ghost btn-sm"><i data-lucide="pencil" class="h-4 w-4"></i> Edit</a>
                                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline" onsubmit="return confirm('Delete this service? It will be removed from the website.')">
                                            @csrf @method('DELETE')
                                            <button class="btn-ghost btn-sm text-ink-muted" title="Delete"><i data-lucide="trash-2" class="h-4 w-4"></i><span class="sr-only">Delete</span></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @empty
        @include('admin.partials.empty', ['icon' => 'leaf', 'title' => 'No services found', 'text' => request()->hasAny(['q', 'section', 'needs_review', 'image']) ? 'Try clearing the filters.' : 'Add the first treatment or service.'])
    @endforelse
@endsection
