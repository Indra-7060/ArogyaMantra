@extends('auth.layout')
@section('title', 'Create account')
@section('heading', 'Create your account')
@section('sub', 'Track your orders, save your wishlist and check out faster.')
@section('width', 'max-w-3xl')
@section('form')
<form method="POST" action="{{ route('register') }}" class="grid gap-x-5 gap-y-5 sm:grid-cols-2">
    @csrf
    <x-honeypot />
    <x-field name="name" label="Full name" required autocomplete="name" />
    <x-field name="phone" label="Phone" type="tel" autocomplete="tel" />
    <x-field name="email" label="Email" type="email" required autocomplete="email" class="sm:col-span-2" />
    <x-field name="password" label="Password" type="password" required autocomplete="new-password" aria-describedby="password-hint" />
    <x-field name="password_confirmation" label="Confirm password" type="password" required autocomplete="new-password" aria-describedby="password-hint" />
    <p id="password-hint" class="-mt-2 text-xs text-ink-muted sm:col-span-2">At least 8 characters with letters and numbers.</p>
    <div class="space-y-4 pt-1 sm:col-span-2">
        <button class="btn-primary w-full">Create account</button>
        <p class="text-center text-sm text-ink-muted">Already registered? <a href="{{ route('login') }}" class="font-bold text-burgundy-700 hover:underline">Sign in</a></p>
    </div>
</form>
@endsection
