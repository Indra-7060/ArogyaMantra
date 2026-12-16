@extends('auth.layout')
@section('title', 'Choose a new password')
@section('heading', 'Choose a new password')
@section('form')
<form method="POST" action="{{ route('password.update') }}" class="space-y-5">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <x-field name="email" label="Email" type="email" required :value="$email" />
    <x-field name="password" label="New password" type="password" required autocomplete="new-password" />
    <x-field name="password_confirmation" label="Confirm password" type="password" required autocomplete="new-password" />
    <button class="btn-primary w-full">Reset password</button>
</form>
@endsection
