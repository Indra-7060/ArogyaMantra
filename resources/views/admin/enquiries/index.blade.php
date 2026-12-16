@extends('admin.layouts.app')

@section('title', $config['title'])
@section('subtitle', 'Enquiries are never confirmed automatically — contact the person and update the status yourself.')
@section('actions')
    <a href="{{ route('admin.enquiries.export', [$type] + request()->only(['q', 'status', 'department', 'interest', 'from', 'to'])) }}" class="btn-secondary btn-sm"><i data-lucide="upload" class="h-4 w-4 rotate-180"></i> Export CSV</a>
@endsection

@section('content')
    <div class="mb-4 flex flex-wrap gap-2 border-b border-beige">
        @foreach (\App\Http\Controllers\Admin\EnquiryController::types() as $key => $t)
            <a href="{{ route('admin.enquiries.index', $key) }}" @class(['-mb-px inline-flex items-center gap-2 border-b-2 px-4 py-2 text-sm font-medium', 'border-burgundy-600 text-burgundy-700' => $key === $type, 'border-transparent text-ink-muted hover:text-ink' => $key !== $type])>
                <i data-lucide="{{ $t['icon'] }}" class="h-4 w-4"></i> {{ $t['title'] }}
            </a>
        @endforeach
    </div>

    <form method="GET" class="card mb-5 grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6 lg:items-end">
        @include('admin.partials.field', ['name' => 'q', 'label' => 'Search', 'value' => request('q'), 'placeholder' => 'Reference, name, phone or email', 'class' => 'sm:col-span-2'])
        @include('admin.partials.field', ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'value' => request('status'), 'placeholder' => 'Any status', 'options' => $statuses])
        @if ($type === 'appointments')
            @include('admin.partials.field', ['name' => 'department', 'label' => 'Department', 'type' => 'select', 'value' => request('department'), 'placeholder' => 'All', 'options' => \App\Models\AppointmentEnquiry::DEPARTMENTS])
        @elseif ($type === 'wigs')
            @include('admin.partials.field', ['name' => 'interest', 'label' => 'Interested in', 'type' => 'select', 'value' => request('interest'), 'placeholder' => 'All', 'options' => \App\Models\WigEnquiry::INTERESTS])
        @else
            <div class="hidden lg:block"></div>
        @endif
        @include('admin.partials.field', ['name' => 'from', 'label' => 'From', 'type' => 'date', 'value' => request('from')])
        @include('admin.partials.field', ['name' => 'to', 'label' => 'To', 'type' => 'date', 'value' => request('to')])
        <div class="sm:col-span-2 lg:col-span-6">@include('admin.partials.filter-bar', ['reset' => route('admin.enquiries.index', $type)])</div>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Reference</th><th>Name</th><th>Contact</th>
                        @if ($type === 'appointments')<th>Department</th><th>Preferred</th>
                        @elseif ($type === 'wigs')<th>Interest</th>
                        @else<th>Subject</th>@endif
                        <th>Status</th><th>Received</th><th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-beige/60">
                    @forelse ($enquiries as $e)
                        <tr @class(['bg-burgundy-50/40' => $e->status === 'new'])>
                            <td class="font-mono text-xs whitespace-nowrap"><a href="{{ route('admin.enquiries.show', [$type, $e->id]) }}" class="text-burgundy-700 hover:underline">{{ $e->reference }}</a></td>
                            <td class="min-w-[10rem] font-medium">{{ $type === 'appointments' ? $e->patient_name : $e->name }}</td>
                            <td class="text-xs whitespace-nowrap text-ink-soft">{{ $e->phone ?? '—' }}@if ($e->email)<span class="block">{{ $e->email }}</span>@endif</td>
                            @if ($type === 'appointments')
                                <td class="text-ink-soft">{{ \App\Models\AppointmentEnquiry::DEPARTMENTS[$e->department] ?? $e->department }}</td>
                                <td class="text-xs whitespace-nowrap text-ink-soft">{{ $e->preferred_date?->format('d M Y') ?? '—' }}@if ($e->preferred_time)<span class="block">{{ \Illuminate\Support\Str::before(\App\Models\AppointmentEnquiry::TIME_SLOTS[$e->preferred_time] ?? $e->preferred_time, ' (') }}</span>@endif</td>
                            @elseif ($type === 'wigs')
                                <td class="text-ink-soft">{{ \App\Models\WigEnquiry::INTERESTS[$e->interest] ?? ($e->interest ?: '—') }}</td>
                            @else
                                <td class="max-w-xs truncate text-ink-soft">{{ $e->subject ?: \Illuminate\Support\Str::limit($e->message, 60) }}</td>
                            @endif
                            <td>@include('admin.partials.badge', ['status' => $e->status, 'label' => $statuses[$e->status] ?? $e->status])</td>
                            <td class="text-xs whitespace-nowrap text-ink-soft" title="{{ $e->created_at->format('d M Y, h:i a') }}">{{ $e->created_at->format('d M Y') }}<span class="block">{{ $e->created_at->diffForHumans() }}</span></td>
                            <td class="text-right"><a href="{{ route('admin.enquiries.show', [$type, $e->id]) }}" class="btn-ghost btn-sm"><i data-lucide="eye" class="h-4 w-4"></i> Open</a></td>
                        </tr>
                    @empty
                        @include('admin.partials.empty', ['colspan' => $type === 'appointments' ? 8 : 7, 'icon' => $config['icon'], 'title' => 'No enquiries found'])
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $enquiries->links('pagination::tailwind') }}</div>
@endsection
