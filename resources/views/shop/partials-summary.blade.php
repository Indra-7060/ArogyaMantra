<dl class="space-y-3 text-base">
    <div class="flex justify-between"><dt class="text-ink-soft">Subtotal</dt><dd>{{ money($totals['subtotal']) }}</dd></div>
    @if ($totals['discount'] > 0)<div class="flex justify-between text-leaf-700"><dt>Discount ({{ $totals['coupon_code'] }})</dt><dd>− {{ money($totals['discount']) }}</dd></div>@endif
    <div class="flex justify-between"><dt class="text-ink-soft">Shipping</dt><dd>{{ $totals['shipping'] > 0 ? money($totals['shipping']) : 'Free' }}</dd></div>
    @if ($totals['shipping'] > 0 && $totals['free_shipping_threshold'] > 0)<p class="text-xs text-ink-muted">Free shipping on orders above {{ money($totals['free_shipping_threshold']) }}.</p>@endif
    <div class="flex justify-between border-t border-beige pt-3 text-lg font-semibold"><dt>Total</dt><dd>{{ money($totals['total']) }}</dd></div>
</dl>
