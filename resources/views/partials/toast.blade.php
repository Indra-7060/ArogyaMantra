<div class="pointer-events-none fixed inset-x-0 bottom-5 z-[60] flex justify-center px-4" aria-live="polite">
    <template x-if="$store.cart.toast">
        <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
             class="pointer-events-auto flex max-w-md items-center gap-3 rounded-full px-5 py-3 text-sm text-white shadow-lift"
             :class="$store.cart.toast.type === 'error' ? 'bg-burgundy-700' : 'bg-leaf-700'">
            <span x-text="$store.cart.toast.message"></span>
        </div>
    </template>
</div>
