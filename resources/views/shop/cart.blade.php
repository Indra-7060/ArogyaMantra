@extends('layouts.app')
@section('title', 'Your Cart')
@section('noindex', true)
@section('content')
<x-page-hero eyebrow="Shop" title="Your cart" :breadcrumbs="['Shop' => route('shop.index'), 'Cart' => null]" />
<section class="section">
    <div class="container-site">
        @if ($items->isEmpty())
            <div class="card mx-auto max-w-xl p-12 text-center">
                <i data-lucide="shopping-bag" class="mx-auto h-10 w-10 text-gold-500"></i>
                <p class="mt-4 font-serif text-3xl">Your cart is empty</p>
                <a href="{{ route('shop.index') }}" class="btn-primary mt-8">Continue shopping</a>
            </div>
        @else
            <div class="grid gap-10 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <ul class="card divide-y divide-beige">
                        @foreach ($items as $item)
                            <li class="grid grid-cols-[5rem_1fr] items-center gap-x-4 gap-y-3 p-5 sm:flex sm:gap-4">
                                <a href="{{ route('shop.product', $item->product) }}" class="photo-edge h-24 w-20 shrink-0 overflow-hidden rounded-xl bg-cream sm:h-28 sm:w-24">
                                    @if ($item->product->primary_image_url)<img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">@else<x-image-placeholder label="" />@endif
                                </a>
                                <div class="flex-1">
                                    <a href="{{ route('shop.product', $item->product) }}" class="font-serif text-xl hover:text-burgundy-700">{{ $item->product->name }}</a>
                                    @if ($item->variant)<p class="text-sm text-ink-muted">{{ $item->variant->name }}</p>@endif
                                    <p class="text-sm text-ink-muted">{{ money($item->unit_price) }} each</p>
                                    @if (! $item->product->canPurchase($item->quantity, $item->variant))<p class="mt-1 text-sm text-burgundy-600">Not available in this quantity — please update.</p>@endif
                                </div>
                                {{-- Phones: quantity, line total and remove share one row under the product --}}
                                <div class="col-span-2 flex items-center justify-between gap-3 border-t border-beige/70 pt-3 sm:contents">
                                <form method="POST" action="{{ route('cart.update', $item->id) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <label class="sr-only" for="qty-{{ $item->id }}">Quantity</label>
                                    <input id="qty-{{ $item->id }}" type="number" name="quantity" value="{{ $item->quantity }}" min="0" max="99" class="form-input !w-20 !py-2 text-center">
                                    <button class="btn-ghost btn-sm">Update</button>
                                </form>
                                <p class="ml-auto font-semibold sm:ml-0 sm:w-24 sm:text-right">{{ money($item->line_total) }}</p>
                                <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                    @csrf @method('DELETE')
                                    <button class="rounded-full p-2 text-ink-muted hover:bg-cream hover:text-burgundy-600" aria-label="Remove {{ $item->product->name }}"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
                                </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    @error('quantity')<p class="form-error mt-3">{{ $message }}</p>@enderror
                    <a href="{{ route('shop.index') }}" class="link-arrow mt-6"><i data-lucide="arrow-left" class="h-4 w-4"></i> Continue shopping</a>
                </div>
                <aside class="lg:col-span-4">
                    <div class="card sticky top-32 p-6">
                        <h2 class="font-serif text-2xl">Order summary</h2>
                        <div class="mt-5">
                            @if ($totals['coupon_code'])
                                <form method="POST" action="{{ route('cart.coupon.remove') }}" class="mb-5 flex items-center justify-between rounded-xl bg-leaf-50 px-4 py-3 text-sm text-leaf-800">
                                    @csrf @method('DELETE')
                                    <span><i data-lucide="tag" class="mr-1 inline h-4 w-4"></i> {{ $totals['coupon_code'] }} applied</span><button class="underline">Remove</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('cart.coupon') }}" class="mb-5">
                                    @csrf
                                    <label for="coupon" class="form-label">Coupon code</label>
                                    <div class="flex gap-2"><input id="coupon" name="coupon" value="{{ old('coupon') }}" class="form-input !py-2 uppercase" placeholder="Enter code"><button class="btn-secondary btn-sm">Apply</button></div>
                                    @error('coupon')<p class="form-error">{{ $message }}</p>@enderror
                                    @if ($totals['coupon_error'])<p class="form-error">{{ $totals['coupon_error'] }}</p>@endif
                                </form>
                            @endif
                            @include('shop.partials-summary')
                            <a href="{{ route('checkout.create').'#checkout-form' }}" class="btn-primary mt-6 w-full"><i data-lucide="lock" class="h-4 w-4"></i> Proceed to checkout</a>
                        </div>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</section>
@endsection
