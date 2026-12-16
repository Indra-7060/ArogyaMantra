@extends('admin.layouts.app')

@php $editing = $user->exists; $self = $editing && $user->is(auth()->user()); @endphp
@section('title', $editing ? 'Edit admin user' : 'Add admin user')
@section('subtitle', $editing ? $user->email : 'Create a staff account. Share the password with them securely and ask them to change it.')
@section('actions')
    <a href="{{ route('admin.users.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> Admin users</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card max-w-3xl p-5 sm:p-6" autocomplete="off">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @include('admin.partials.field', ['name' => 'name', 'label' => 'Full name', 'value' => $user->name, 'required' => true, 'attrs' => ['maxlength' => 255]])
            @include('admin.partials.field', ['name' => 'email', 'label' => 'Email (used to sign in)', 'type' => 'email', 'value' => $user->email, 'required' => true])
            @include('admin.partials.field', ['name' => 'phone', 'label' => 'Phone', 'value' => $user->phone, 'attrs' => ['maxlength' => 20]])
            @if ($self)
                <div>
                    <span class="form-label">Role</span>
                    <input type="hidden" name="role" value="{{ $user->role }}">
                    <p class="rounded-xl border border-beige bg-cream/50 px-4 py-2.5 text-sm">{{ $user->role_label }}</p>
                    <p class="mt-1 text-xs text-ink-muted">You cannot change your own role.</p>
                </div>
            @else
                @include('admin.partials.field', ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'value' => $user->role ?? 'editor', 'required' => true, 'placeholder' => false, 'options' => $roles,
                    'help' => 'Editor: website content & enquiries · Administrator: + shop & settings · Super administrator: everything incl. admin users.'])
            @endif
            @include('admin.partials.field', ['name' => 'password', 'label' => $editing ? 'New password' : 'Password', 'type' => 'password', 'required' => ! $editing, 'help' => ($editing ? 'Leave blank to keep the current password. ' : '').'At least 8 characters with letters and numbers.', 'attrs' => ['autocomplete' => 'new-password']])
            @include('admin.partials.field', ['name' => 'password_confirmation', 'label' => 'Confirm password', 'type' => 'password', 'required' => ! $editing, 'attrs' => ['autocomplete' => 'new-password']])
            @if ($editing)
                @if ($self)
                    <input type="hidden" name="is_active" value="1">
                @else
                    @include('admin.partials.checkbox', ['name' => 'is_active', 'label' => 'Account active', 'help' => 'Disabled users cannot sign in.', 'checked' => $user->is_active, 'class' => 'sm:col-span-2'])
                @endif
            @endif
        </div>
        <div class="mt-6 flex justify-end"><button type="submit" class="btn-primary"><i data-lucide="check" class="h-4 w-4"></i> {{ $editing ? 'Save user' : 'Create user' }}</button></div>
    </form>
@endsection
