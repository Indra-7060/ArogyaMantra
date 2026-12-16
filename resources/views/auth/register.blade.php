@extends('auth.layout')
@section('title', 'Create account')
@section('heading', 'Create your account')
@section('form')
<form method="POST" action="{{ route('register') }}" class="space-y-5">
    @csrf
    <x-honeypot />
    <x-field name="name" label="Full name" required autocomplete="name" />
    <x-field name="email" label="Email" type="email" required autocomplete="email" />
    <x-field name="phone" label="Phone" type="tel" autocomplete="tel" />
    <x-field name="password" label="Password" type="password" required autocomplete="new-password" help="At least 8 characters with letters and numbers." />
    <x-field name="password_confirmation" label="Confirm password" type="password" required autocomplete="new-password" />
    <button class="btn-primary w-full">Create account</button>
    <p class="text-center text-sm text-ink-muted">Already registered? <a href="{{ route('login') }}" class="font-medium text-burgundy-700 hover:underline">Sign in</a></p>
</form>
@endsection
