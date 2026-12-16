@extends('layouts.app')
@section('noindex', true)
@section('content')
<x-page-hero eyebrow="My Account" :title="$heading ?? 'My account'" :breadcrumbs="['My Account' => null]" />
<section class="py-10 lg:py-14">
    <div class="container-site grid gap-10 lg:grid-cols-12">
        <aside class="lg:sticky lg:top-24 lg:col-span-3 lg:self-start">
            <nav class="card p-3" aria-label="Account">
                @foreach ([['account.index', 'Dashboard', 'layout-dashboard'], ['account.orders', 'My orders', 'package'], ['account.wishlist', 'Wishlist', 'heart']] as [$r, $l, $i])
                    <a href="{{ route($r) }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-base transition {{ request()->routeIs($r.'*') && ($r !== 'account.index' || request()->routeIs('account.index')) ? 'bg-burgundy-50 font-medium text-burgundy-700' : 'hover:bg-cream' }}"><i data-lucide="{{ $i }}" class="h-4 w-4"></i> {{ $l }}</a>
                @endforeach
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-base hover:bg-cream"><i data-lucide="log-out" class="h-4 w-4"></i> Sign out</button></form>
            </nav>
        </aside>
        <div class="min-w-0 lg:col-span-9">@yield('account')</div>
    </div>
</section>
@endsection
