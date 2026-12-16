@extends('account.layout', ['heading' => 'Wishlist'])
@section('title', 'Wishlist')
@section('account')
@if ($products->isEmpty())
    <div class="card p-12 text-center"><i data-lucide="heart" class="mx-auto h-8 w-8 text-gold-500"></i><p class="mt-4 font-serif text-2xl">Your wishlist is empty</p><p class="mt-2 text-ink-muted">Tap the heart on a product page to save it here.</p><a href="{{ route('shop.index') }}" class="btn-primary mt-6">Browse products</a></div>
@else
    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($products as $product)
            <div class="relative">
                {{-- The card's own heart is hidden here; the remove button takes its place. --}}
                <x-product-card :product="$product" :save-button="false" />
                <form method="POST" action="{{ route('account.wishlist.toggle', $product) }}" class="absolute top-3 right-3">@csrf<button class="rounded-full bg-white/90 p-2 text-burgundy-600 shadow-soft hover:bg-white" aria-label="Remove from wishlist"><i data-lucide="x" class="h-4 w-4"></i></button></form>
            </div>
        @endforeach
    </div>
@endif
@endsection
