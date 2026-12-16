{{-- Empty state. Params: icon, title, text, colspan (when inside a table) --}}
@if (! empty($colspan))
    <tr><td colspan="{{ $colspan }}" class="px-4 py-12 text-center">
@else
    <div class="card px-6 py-12 text-center">
@endif
        <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-cream text-gold-600"><i data-lucide="{{ $icon ?? 'inbox' }}" class="h-6 w-6"></i></span>
        <p class="font-medium text-ink">{{ $title ?? 'Nothing here yet' }}</p>
        @if (! empty($text))<p class="mt-1 text-sm text-ink-muted">{{ $text }}</p>@endif
@if (! empty($colspan))
    </td></tr>
@else
    </div>
@endif
