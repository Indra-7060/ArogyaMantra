@extends('account.layout', ['heading' => 'Welcome, '.\Illuminate\Support\Str::before($user->name, ' ')])
@section('title', 'My Account')
@section('account')
<div class="grid gap-6 sm:grid-cols-2">
    <a href="{{ route('account.orders') }}" class="card card-hover flex items-center gap-4 p-6"><span class="rounded-2xl bg-burgundy-50 p-3 text-burgundy-600"><i data-lucide="package" class="h-6 w-6"></i></span><div><p class="font-serif text-2xl">{{ $user->orders()->count() }}</p><p class="text-sm text-ink-muted">Orders</p></div></a>
    <a href="{{ route('account.wishlist') }}" class="card card-hover flex items-center gap-4 p-6"><span class="rounded-2xl bg-burgundy-50 p-3 text-burgundy-600"><i data-lucide="heart" class="h-6 w-6"></i></span><div><p class="font-serif text-2xl">{{ $wishlistCount }}</p><p class="text-sm text-ink-muted">Saved products</p></div></a>
</div>

@if ($recentOrders->isNotEmpty())
<div class="card mt-8 p-6">
    <div class="flex items-center justify-between"><h2 class="font-serif text-2xl">Recent orders</h2><a href="{{ route('account.orders') }}" class="link-arrow text-sm">All orders <i data-lucide="arrow-right" class="h-4 w-4"></i></a></div>
    <ul class="mt-4 divide-y divide-beige">
        @foreach ($recentOrders as $o)
            <li class="flex flex-wrap items-center justify-between gap-3 py-3"><a href="{{ route('account.orders.show', $o) }}" class="font-medium text-burgundy-700">{{ $o->order_number }}</a><span class="text-sm text-ink-muted">{{ $o->created_at->format('d M Y') }}</span><span class="badge bg-cream">{{ $o->status_label }}</span><span class="font-medium">{{ money($o->grand_total) }}</span></li>
        @endforeach
    </ul>
</div>
@endif

<div class="mt-8 grid gap-6 lg:grid-cols-2">
    <form method="POST" action="{{ route('account.profile') }}" class="card space-y-5 p-6">
        @csrf @method('PUT')
        <h2 class="font-serif text-2xl">Profile</h2>
        <x-field name="name" label="Name" required :value="$user->name" />
        <x-field name="email" label="Email" type="email" required :value="$user->email" />
        <x-field name="phone" label="Phone" type="tel" :value="$user->phone" />
        <button class="btn-primary btn-sm">Save profile</button>
    </form>
    <form method="POST" action="{{ route('account.password') }}" class="card space-y-5 p-6">
        @csrf @method('PUT')
        <h2 class="font-serif text-2xl">Change password</h2>
        <x-field name="current_password" label="Current password" type="password" required autocomplete="current-password" />
        <x-field name="password" label="New password" type="password" required autocomplete="new-password" help="At least 8 characters with letters and numbers." />
        <x-field name="password_confirmation" label="Confirm new password" type="password" required autocomplete="new-password" />
        <button class="btn-primary btn-sm">Update password</button>
    </form>
</div>
@endsection
