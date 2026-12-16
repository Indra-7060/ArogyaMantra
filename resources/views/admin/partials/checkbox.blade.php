{{-- Checkbox card. Params: name, label, checked, help, class --}}
@php
    $dot = str_replace(['[', ']'], ['.', ''], $name);
    $isChecked = session()->hasOldInput() ? (bool) old($dot) : (bool) ($checked ?? false);
@endphp
<label class="flex cursor-pointer items-start gap-3 rounded-xl border border-beige bg-white px-4 py-3 transition hover:border-sand {{ $class ?? '' }}">
    <input type="checkbox" name="{{ $name }}" value="1" @checked($isChecked) class="mt-1 h-4 w-4 shrink-0 rounded accent-burgundy-600">
    <span class="min-w-0">
        <span class="block text-sm font-medium text-ink">{{ $label }}</span>
        @if (! empty($help))<span class="mt-0.5 block text-xs text-ink-muted">{{ $help }}</span>@endif
    </span>
</label>
