@foreach (['success' => ['bg-leaf-50 border-leaf-200 text-leaf-800', 'check-circle-2'], 'error' => ['bg-burgundy-50 border-burgundy-200 text-burgundy-800', 'alert-triangle'], 'info' => ['bg-cream border-sand text-ink', 'info']] as $type => [$classes, $icon])
    @if (session($type))
        <div class="container-site pt-6" x-data="{ show: true }" x-show="show" x-transition>
            <div class="flex items-start gap-3 rounded-2xl border px-5 py-4 {{ $classes }}" role="status">
                <i data-lucide="{{ $icon }}" class="mt-0.5 h-5 w-5 shrink-0"></i>
                <p class="flex-1 text-base">{{ session($type) }}</p>
                <button type="button" @click="show = false" class="opacity-60 hover:opacity-100" aria-label="Dismiss"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
        </div>
    @endif
@endforeach
