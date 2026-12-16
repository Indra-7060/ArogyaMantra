@extends('admin.layouts.app')

@php
    $name = $type === 'appointments' ? $enquiry->patient_name : $enquiry->name;
    $details = match ($type) {
        'appointments' => [
            'Patient name' => $enquiry->patient_name,
            'Department' => \App\Models\AppointmentEnquiry::DEPARTMENTS[$enquiry->department] ?? $enquiry->department,
            'Treatment / concern' => $enquiry->treatment,
            'Preferred date' => $enquiry->preferred_date?->format('l, d M Y'),
            'Preferred time' => \App\Models\AppointmentEnquiry::TIME_SLOTS[$enquiry->preferred_time] ?? $enquiry->preferred_time,
        ],
        'wigs' => [
            'Name' => $enquiry->name,
            'For' => $enquiry->for_whom ? \Illuminate\Support\Str::headline($enquiry->for_whom) : null,
            'Interested in' => \App\Models\WigEnquiry::INTERESTS[$enquiry->interest] ?? $enquiry->interest,
            'Concern' => $enquiry->concern,
            'Preferred contact' => $enquiry->preferred_contact ? \Illuminate\Support\Str::headline($enquiry->preferred_contact) : null,
        ],
        default => [
            'Name' => $enquiry->name,
            'Subject' => $enquiry->subject,
        ],
    };
    $phoneDigits = preg_replace('/\D/', '', (string) $enquiry->phone);
    $waNumber = strlen($phoneDigits) === 10 ? '91'.$phoneDigits : $phoneDigits;
@endphp

@section('title', $config['singular'].' '.$enquiry->reference)
@section('subtitle', 'Received '.$enquiry->created_at->format('d M Y, h:i a').' ('.$enquiry->created_at->diffForHumans().')')
@section('actions')
    <a href="{{ route('admin.enquiries.index', $type) }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> {{ $config['title'] }}</a>
@endsection

@section('content')
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="min-w-0 space-y-6 xl:col-span-2">
            <section class="card p-5 sm:p-6">
                <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                    <h2 class="text-2xl">{{ $name }}</h2>
                    @include('admin.partials.badge', ['status' => $enquiry->status, 'label' => $statuses[$enquiry->status] ?? $enquiry->status])
                </div>
                <dl class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2">
                    @foreach ($details as $label => $value)
                        <div><dt class="text-xs font-semibold tracking-wide text-ink-muted uppercase">{{ $label }}</dt><dd class="mt-0.5">{{ filled($value) ? $value : '—' }}</dd></div>
                    @endforeach
                    <div><dt class="text-xs font-semibold tracking-wide text-ink-muted uppercase">Phone</dt>
                        <dd class="mt-0.5">@if ($enquiry->phone)<a href="tel:{{ $phoneDigits }}" class="text-burgundy-700 hover:underline">{{ $enquiry->phone }}</a>@else — @endif</dd></div>
                    <div><dt class="text-xs font-semibold tracking-wide text-ink-muted uppercase">Email</dt>
                        <dd class="mt-0.5 break-all">@if ($enquiry->email)<a href="mailto:{{ $enquiry->email }}" class="text-burgundy-700 hover:underline">{{ $enquiry->email }}</a>@else — @endif</dd></div>
                </dl>
                <div class="mt-6">
                    <h3 class="mb-2 font-sans text-xs font-semibold tracking-wide text-ink-muted uppercase">Message</h3>
                    <div class="rounded-xl border border-beige bg-ivory p-4 text-sm whitespace-pre-line">{{ $enquiry->message ?: 'No message was included.' }}</div>
                </div>
                <div class="mt-5 flex flex-wrap gap-2">
                    @if ($enquiry->phone)
                        <a href="tel:{{ $phoneDigits }}" class="btn-secondary btn-sm"><i data-lucide="phone" class="h-4 w-4"></i> Call</a>
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="btn-secondary btn-sm"><i data-lucide="message-circle" class="h-4 w-4"></i> WhatsApp</a>
                    @endif
                    @if ($enquiry->email)
                        <a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Re: your enquiry '.$enquiry->reference) }}" class="btn-secondary btn-sm"><i data-lucide="mail" class="h-4 w-4"></i> Email</a>
                    @endif
                </div>
            </section>
        </div>

        <aside class="min-w-0 space-y-6">
            <section class="card p-5">
                <h2 class="mb-1 text-2xl">Follow-up</h2>
                <p class="mb-4 text-xs text-ink-muted">Nothing is sent to the person when you change the status — it is for your team’s tracking only.</p>
                <form method="POST" action="{{ route('admin.enquiries.update', [$type, $enquiry->id]) }}" class="space-y-3">
                    @csrf @method('PUT')
                    @include('admin.partials.field', ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'placeholder' => false, 'value' => $enquiry->status, 'options' => $statuses, 'required' => true])
                    @include('admin.partials.field', ['name' => 'internal_notes', 'label' => 'Internal notes', 'type' => 'textarea', 'rows' => 6, 'value' => $enquiry->internal_notes, 'help' => 'Call outcomes, agreed appointment time, etc. Staff only.'])
                    <button type="submit" class="btn-primary btn-sm w-full"><i data-lucide="check" class="h-4 w-4"></i> Save</button>
                </form>
            </section>
            <section class="card p-5 text-xs text-ink-muted">
                <p>Reference: <span class="font-mono text-ink">{{ $enquiry->reference }}</span></p>
                <p class="mt-1">Last updated {{ $enquiry->updated_at?->format('d M Y, h:i a') }}</p>
                @if ($enquiry->ip_address)<p class="mt-1">Submitted from IP {{ $enquiry->ip_address }}</p>@endif
            </section>
        </aside>
    </div>
@endsection
