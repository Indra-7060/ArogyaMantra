@foreach (['success' => ['border-leaf-200 bg-leaf-50 text-leaf-800', 'check-circle-2'], 'error' => ['border-burgundy-200 bg-burgundy-50 text-burgundy-800', 'alert-triangle'], 'info' => ['border-sand bg-cream text-ink', 'info']] as $flashType => [$flashClasses, $flashIcon])
    @if (session($flashType))
        <div class="mb-5 flex items-start gap-3 rounded-2xl border px-4 py-3 {{ $flashClasses }}" role="{{ $flashType === 'error' ? 'alert' : 'status' }}" x-data="{ show: true }" x-show="show">
            <i data-lucide="{{ $flashIcon }}" class="mt-0.5 h-5 w-5 shrink-0"></i>
            <p class="flex-1 text-sm">{{ session($flashType) }}</p>
            <button type="button" @click="show = false" class="-my-2.5 -mr-2.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg opacity-60 hover:opacity-100 sm:-my-1.5 sm:-mr-1.5 sm:h-8 sm:w-8" aria-label="Dismiss"><i data-lucide="x" class="h-4 w-4"></i></button>
        </div>
    @endif
@endforeach
@if ($errors->any())
    <div class="mb-5 rounded-2xl border border-burgundy-200 bg-burgundy-50 px-4 py-3 text-burgundy-800" role="alert">
        <p class="flex items-center gap-2 text-sm font-medium"><i data-lucide="alert-triangle" class="h-5 w-5"></i> Please check the following:</p>
        <ul class="mt-2 list-disc space-y-0.5 pl-9 text-sm">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
