<div x-cloak x-show="$store.cart.open" class="fixed inset-0 z-[55]" role="dialog" aria-modal="true" aria-label="Shopping cart" @keydown.escape.window="$store.cart.hide()">
    <div x-show="$store.cart.open" x-transition.opacity.duration.300ms class="absolute inset-0 bg-ink/40" @click="$store.cart.hide()"></div>
    <aside x-show="$store.cart.open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
           class="absolute inset-y-0 right-0 flex w-full max-w-md flex-col bg-ivory shadow-lift">
        <div class="flex items-center justify-between border-b border-beige px-6 py-5">
            <h2 class="text-2xl">Your cart <span class="font-sans text-base text-ink-muted" x-text="`(${$store.cart.count})`"></span></h2>
            <button type="button" @click="$store.cart.hide()" class="rounded-full p-2 hover:bg-cream" aria-label="Close cart"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>

        <div class="flex-1 overflow-y-auto px-6 py-4">
            <template x-if="$store.cart.items.length === 0">
                <div class="flex h-full flex-col items-center justify-center text-center">
                    <div class="mb-4 rounded-full bg-cream p-5 text-burgundy-600"><i data-lucide="shopping-bag" class="h-8 w-8"></i></div>
                    <p class="font-serif text-2xl">Your cart is empty</p>
                    <p class="mt-2 text-sm text-ink-muted">Explore our Ayurvedic oils, preparations and hair care.</p>
                    <a href="{{ route('shop.index') }}" class="btn-primary mt-6">Browse the shop</a>
                </div>
            </template>
            <ul class="divide-y divide-beige">
                <template x-for="item in $store.cart.items" :key="item.id">
                    <li class="flex gap-4 py-4">
                        <a :href="item.url" class="h-24 w-20 shrink-0 overflow-hidden rounded-xl bg-cream">
                            <template x-if="item.image"><img :src="item.image" :alt="item.name" class="h-full w-full object-cover"></template>
                            <template x-if="!item.image"><span class="flex h-full items-center justify-center text-gold-500"><i data-lucide="leaf" class="h-6 w-6"></i></span></template>
                        </a>
                        <div class="flex flex-1 flex-col">
                            <a :href="item.url" class="font-medium leading-snug hover:text-burgundy-700" x-text="item.name"></a>
                            <p class="text-sm text-ink-muted" x-show="item.variant" x-text="item.variant"></p>
                            <p class="text-sm text-ink-muted" x-text="item.unit_price"></p>
                            <div class="mt-auto flex items-center justify-between pt-2">
                                <div class="flex items-center rounded-full border border-sand">
                                    <button type="button" class="p-2 hover:text-burgundy-600" @click="$store.cart.update(item.id, item.quantity - 1)" aria-label="Decrease quantity"><i data-lucide="minus" class="h-3.5 w-3.5"></i></button>
                                    <span class="w-7 text-center text-sm" x-text="item.quantity"></span>
                                    <button type="button" class="p-2 hover:text-burgundy-600" @click="$store.cart.update(item.id, item.quantity + 1)" :disabled="item.max !== null && item.quantity >= item.max" aria-label="Increase quantity"><i data-lucide="plus" class="h-3.5 w-3.5"></i></button>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-medium" x-text="item.line_total"></span>
                                    <button type="button" class="text-ink-muted hover:text-burgundy-600" @click="$store.cart.remove(item.id)" aria-label="Remove item"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
                                </div>
                            </div>
                        </div>
                    </li>
                </template>
            </ul>
        </div>

        <div x-show="$store.cart.items.length > 0" class="space-y-2 border-t border-beige bg-white px-6 py-5 text-base">
            <div class="flex justify-between"><span class="text-ink-soft">Subtotal</span><span x-text="$store.cart.totals.subtotal"></span></div>
            <div class="flex justify-between text-leaf-700" x-show="$store.cart.totals.coupon_code"><span>Discount (<span x-text="$store.cart.totals.coupon_code"></span>)</span><span x-text="'− ' + $store.cart.totals.discount"></span></div>
            <div class="flex justify-between"><span class="text-ink-soft">Shipping</span><span x-text="$store.cart.totals.shipping === '₹0' ? 'Free' : $store.cart.totals.shipping"></span></div>
            <div class="flex justify-between border-t border-beige pt-3 text-lg font-semibold"><span>Total</span><span x-text="$store.cart.totals.total"></span></div>
            <div class="grid grid-cols-2 gap-3 pt-3">
                <a href="{{ route('cart.index') }}" class="btn-secondary btn-sm">View cart</a>
                <a href="{{ route('checkout.create').'#checkout-form' }}" class="btn-primary btn-sm">Checkout</a>
            </div>
        </div>
    </aside>
</div>
