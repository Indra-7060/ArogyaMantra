{{-- Submit + reset buttons for GET filter forms. Params: reset (url) --}}
<div class="flex items-end gap-2">
    <button type="submit" class="btn-primary btn-sm"><i data-lucide="search" class="h-4 w-4"></i> Filter</button>
    @if (count(request()->except('page')))
        <a href="{{ $reset }}" class="btn-ghost btn-sm">Reset</a>
    @endif
</div>
