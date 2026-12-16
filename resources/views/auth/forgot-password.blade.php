@extends('auth.layout')
@section('title', 'Forgot password')
@section('heading', 'Reset your password')
@section('sub', "Enter your email and we'll send you a reset link.")
@section('form')
<form method="POST" action="{{ route('password.email') }}" class="space-y-5">
    @csrf
    <x-field name="email" label="Email" type="email" required autocomplete="email" />
    <button class="btn-primary w-full">Send reset link</button>
    <p class="text-center text-sm"><a href="{{ route('login') }}" class="text-burgundy-700 hover:underline">Back to sign in</a></p>
</form>
@endsection
