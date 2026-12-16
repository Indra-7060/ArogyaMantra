{{-- Status badge. Params: status (key), label (optional) --}}
@php
    $tone = match ((string) $status) {
        'published', 'paid', 'delivered', 'completed', 'active', 'approved', 'processed', 'replied', 'scheduled', 'consultation_booked', 'in_stock', 'yes' => 'bg-leaf-100 text-leaf-800',
        'pending', 'draft', 'requested', 'processing', 'authorized', 'created', 'contacted', 'partially_refunded', 'on_request', 'review' => 'bg-gold-300/40 text-gold-600',
        'confirmed', 'shipped', 'in_transit' => 'bg-sky-100 text-sky-800',
        'new' => 'bg-burgundy-600 text-white',
        'cancelled', 'failed', 'rejected', 'no_show', 'out_of_stock', 'returned', 'low' => 'bg-burgundy-100 text-burgundy-700',
        default => 'bg-cream text-ink-soft',
    };
@endphp
<span class="badge whitespace-nowrap {{ $tone }}">{{ $label ?? \Illuminate\Support\Str::headline((string) $status) }}</span>
