@extends('layouts.app')
@section('title', 'Checkout')
@section('noindex', true)
@php
    $ship = $lastOrder?->shipping_address ?? [];
    $states = ['Maharashtra', 'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal', 'Andaman and Nicobar Islands', 'Chandigarh', 'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Jammu and Kashmir', 'Ladakh', 'Lakshadweep', 'Puducherry'];
    $stateOptions = array_combine($states, $states);
@endphp
@section('content')
<x-page-hero eyebrow="Shop" title="Checkout" :breadcrumbs="['Cart' => route('cart.index'), 'Checkout' => null]" />
<section class="section">
    <div id="checkout-form" class="container-site scroll-mt-[calc(var(--header-h)+1.5rem)]">
        @if ($errors->has('cart'))<div class="mb-6 rounded-2xl border border-burgundy-200 bg-burgundy-50 px-5 py-4 text-burgundy-800">{{ $errors->first('cart') }} <a href="{{ route('cart.index') }}" class="underline">Review cart</a></div>@endif
        @guest
            <p class="mb-6 rounded-2xl bg-cream px-5 py-4 text-sm text-ink-soft">Already have an account? <a href="{{ route('login') }}" class="font-medium text-burgundy-700 underline">Sign in</a> to track your orders. You can also check out as a guest.</p>
        @endguest
        <form method="POST" action="{{ route('checkout.store') }}" class="grid gap-10 lg:grid-cols-12" novalidate x-data="{ same: {{ old('billing_same', '1') ? 'true' : 'false' }}, sending: false }" @submit="sending = true">
            @csrf
            <x-honeypot />
            <div class="space-y-8 lg:col-span-7">
                <fieldset class="card p-6 sm:p-8">
                    <legend class="float-left mb-5 font-serif text-2xl">Contact details</legend>
                    <div class="clear-both grid gap-5 sm:grid-cols-2">
                        <x-field name="customer_name" label="Full name" required autocomplete="name" :value="$user?->name" />
                        <x-field name="phone" label="Phone" type="tel" required autocomplete="tel" :value="$user?->phone" />
                        <x-field name="email" label="Email" type="email" required autocomplete="email" :value="$user?->email" class="sm:col-span-2" help="Order updates will be sent here." />
                    </div>
                </fieldset>

                <fieldset class="card p-6 sm:p-8">
                    <legend class="float-left mb-5 font-serif text-2xl">Shipping address</legend>
                    <div class="clear-both grid gap-5 sm:grid-cols-2">
                        <x-field name="shipping[name]" label="Recipient name" required :value="$ship['name'] ?? $user?->name" />
                        <x-field name="shipping[phone]" label="Recipient phone" type="tel" required :value="$ship['phone'] ?? $user?->phone" />
                        <x-field name="shipping[line1]" label="Address line 1" required autocomplete="address-line1" :value="$ship['line1'] ?? null" class="sm:col-span-2" />
                        <x-field name="shipping[line2]" label="Address line 2" autocomplete="address-line2" :value="$ship['line2'] ?? null" class="sm:col-span-2" />
                        <x-field name="shipping[city]" label="City" required autocomplete="address-level2" :value="$ship['city'] ?? null" />
                        <x-field name="shipping[state]" label="State" type="select" required :options="$stateOptions" :value="$ship['state'] ?? 'Maharashtra'" />
                        <x-field name="shipping[postcode]" label="PIN code" required inputmode="numeric" maxlength="6" autocomplete="postal-code" :value="$ship['postcode'] ?? null" />
                        <div><label class="form-label">Country</label><input class="form-input bg-cream" value="India" disabled></div>
                    </div>
                    <label class="mt-6 flex items-center gap-3 text-sm"><input type="hidden" name="billing_same" value="0"><input type="checkbox" name="billing_same" value="1" x-model="same" class="h-4 w-4 rounded border-sand text-burgundy-600"> Billing address is the same as shipping</label>
                </fieldset>

                <fieldset class="card p-6 sm:p-8" x-show="!same" x-collapse>
                    <legend class="float-left mb-5 font-serif text-2xl">Billing address</legend>
                    <div class="clear-both grid gap-5 sm:grid-cols-2">
                        <x-field name="billing[name]" label="Name" />
                        <x-field name="billing[phone]" label="Phone" type="tel" />
                        <x-field name="billing[line1]" label="Address line 1" class="sm:col-span-2" />
                        <x-field name="billing[line2]" label="Address line 2" class="sm:col-span-2" />
                        <x-field name="billing[city]" label="City" />
                        <x-field name="billing[state]" label="State" type="select" :options="$stateOptions" />
                        <x-field name="billing[postcode]" label="PIN code" inputmode="numeric" maxlength="6" />
                    </div>
                </fieldset>

                <fieldset class="card p-6 sm:p-8">
                    <legend class="float-left mb-5 font-serif text-2xl">Payment method</legend>
                    <div class="clear-both space-y-3">
                        @forelse ($methods as $key => $label)
                            <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-sand p-4 transition has-[:checked]:border-burgundy-500 has-[:checked]:bg-burgundy-50">
                                <input type="radio" name="payment_method" value="{{ $key }}" class="h-4 w-4 text-burgundy-600" @checked(old('payment_method', array_key_first($methods)) === $key)>
                                <i data-lucide="{{ $key === 'cod' ? 'banknote' : 'wallet' }}" class="h-5 w-5 text-burgundy-600"></i>
                                <span><span class="font-medium">{{ $label }}</span>@if ($key === 'cod')<span class="block text-sm text-ink-muted">Pay in cash when your order is delivered.</span>@else<span class="block text-sm text-ink-muted">You will pay securely on the next page. Your order is confirmed once the payment is verified.</span>@if ($onlineTestMode)<span class="mt-1 inline-block rounded-full bg-gold-300/40 px-2 py-0.5 text-xs font-medium text-gold-600">Razorpay test mode — no real money is charged</span>@endif @endif</span>
                            </label>
                        @empty
                            <p class="text-burgundy-700">No payment method is currently available. Please contact the clinic to place your order.</p>
                        @endforelse
                        @unless (isset($methods['online']))
                            <p class="text-sm text-ink-muted">
                                <i data-lucide="info" class="mr-1 inline h-4 w-4"></i>
                                Online payment (UPI, cards, net banking) is not available at the moment{{ isset($methods['cod']) ? ' — please choose Cash on Delivery' : '' }}.
                            </p>
                        @endunless
                        @error('payment_method')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <x-field name="notes" label="Order notes (optional)" type="textarea" rows="3" class="mt-6" placeholder="Delivery instructions, landmark, etc." />
                </fieldset>
            </div>

            <aside class="lg:col-span-5">
                <div class="card sticky top-32 p-6 sm:p-8">
                    <h2 class="font-serif text-2xl">Your order</h2>
                    <ul class="mt-5 divide-y divide-beige">
                        @foreach ($items as $item)
                            <li class="flex items-center gap-4 py-3">
                                <div class="photo-edge h-16 w-14 shrink-0 rounded-lg bg-cream">
                                    @if ($item->product->primary_image_url)<img src="{{ $item->product->primary_image_url }}" alt="" class="h-full w-full rounded-[inherit] object-cover">@endif
                                    <span class="absolute -top-1.5 -right-1.5 z-20 flex h-5 min-w-5 items-center justify-center rounded-full bg-ink text-base text-white">{{ $item->quantity }}</span>
                                </div>
                                <div class="flex-1 text-sm"><p class="font-medium">{{ $item->product->name }}</p>@if ($item->variant)<p class="text-ink-muted">{{ $item->variant->name }}</p>@endif</div>
                                <p class="text-sm font-medium">{{ money($item->line_total) }}</p>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-4 border-t border-beige pt-4">@include('shop.partials-summary')</div>
                    <label class="mt-6 flex items-start gap-3 text-sm text-ink-soft">
                        <input type="checkbox" name="terms" value="1" class="mt-1 h-4 w-4 rounded border-sand text-burgundy-600" @checked(old('terms'))>
                        <span>I agree to the <a href="{{ route('legal', 'terms-and-conditions') }}" target="_blank" class="underline">terms</a>, <a href="{{ route('legal', 'shipping-policy') }}" target="_blank" class="underline">shipping</a> and <a href="{{ route('legal', 'refund-policy') }}" target="_blank" class="underline">refund</a> policies.</span>
                    </label>
                    @error('terms')<p class="form-error">{{ $message }}</p>@enderror
                    <button type="submit" class="btn-primary mt-6 w-full" :disabled="sending" @disabled(empty($methods))><i data-lucide="lock" class="h-4 w-4"></i> <span x-text="sending ? 'Placing order…' : 'Place order · {{ money($totals['total']) }}'">Place order · {{ money($totals['total']) }}</span></button>
                </div>
            </aside>
        </form>
    </div>
</section>
@endsection
