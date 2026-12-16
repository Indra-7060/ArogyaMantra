@extends('auth.layout')
@section('title', 'Sign in')
@section('heading', 'Sign in')
@section('sub', 'Track orders and manage your wishlist.')
@section('form')
<form method="POST" action="{{ route('login') }}" class="space-y-5">
    @csrf
    <x-field name="email" label="Email" type="email" required autocomplete="email" autofocus />
    <x-field name="password" label="Password" type="password" required autocomplete="current-password" />
    <div class="flex items-center justify-between text-sm">
        <label class="flex items-center gap-2"><input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-sand text-burgundy-600"> Remember me</label>
        <a href="{{ route('password.request') }}" class="text-burgundy-700 hover:underline">Forgot password?</a>
    </div>
    <button class="btn-primary w-full">Sign in</button>
    <p class="text-center text-sm text-ink-muted">New here? <a href="{{ route('register') }}" class="font-medium text-burgundy-700 hover:underline">Create an account</a></p>
</form>
@endsection
