<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>Admin sign in · Arogya Mantra</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/arogya-mantra-logo-burgundy-240.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-texture min-h-screen overflow-x-hidden text-ink">
    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <a href="{{ route('home') }}" class="inline-block" aria-label="Go to the website">
                    <x-logo variant="burgundy" class="mx-auto h-32" />
                </a>
                <p class="eyebrow mt-5 justify-center">Admin panel</p>
            </div>

            <div class="card p-6 sm:p-8">
                <h1 class="text-3xl">Sign in</h1>
                <p class="mt-1 text-sm text-ink-muted">For clinic staff only. Customers can sign in on the <a href="{{ route('login') }}" class="text-burgundy-700 underline-offset-2 hover:underline">website</a>.</p>

                @if (session('status'))
                    <p class="mt-4 rounded-xl border border-leaf-200 bg-leaf-50 px-4 py-3 text-sm text-leaf-800">{{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('admin.login') }}" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="form-label">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" required autofocus autocomplete="username" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')<p id="email-error" class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div x-data="{ show: false }">
                        <label for="password" class="form-label">Password</label>
                        <div class="relative">
                            <input id="password" :type="show ? 'text' : 'password'" type="password" name="password" class="form-input pr-12" required autocomplete="current-password">
                            <button type="button" @click="show = ! show" class="absolute inset-y-0 right-0 flex items-center px-4 text-ink-muted hover:text-burgundy-700" :aria-label="show ? 'Hide password' : 'Show password'" aria-label="Show password">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </button>
                        </div>
                        @error('password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <label class="flex items-center gap-2 text-sm text-ink-soft">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded accent-burgundy-600" @checked(old('remember'))>
                        Keep me signed in on this device
                    </label>
                    <button type="submit" class="btn-primary w-full"><i data-lucide="lock" class="h-4 w-4"></i> Sign in</button>
                </form>
            </div>

            <p class="mt-6 text-center text-sm text-ink-muted">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 hover:text-burgundy-700"><i data-lucide="arrow-left" class="h-4 w-4"></i> Back to the website</a>
            </p>
        </div>
    </main>
</body>
</html>
