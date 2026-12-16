@php
    $siteName = setting('site_name', "Dr. Maisekar's Arogya Mantra");
    $pageTitle = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES | ENT_HTML5, 'UTF-8'); // inline @section values arrive pre-escaped
    $fullTitle = $pageTitle ? $pageTitle.' | '.$siteName : $siteName.' — Ayurvedic Clinic in Hadapsar, Pune';
    $metaDescription = html_entity_decode(trim($__env->yieldContent('meta_description')), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?: setting('meta_description');
    $ogImage = trim($__env->yieldContent('og_image')) ?: asset('images/logo/arogya-mantra-logo.png');
    $canonical = trim($__env->yieldContent('canonical')) ?: url()->current();
@endphp
<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDescription), 300) }}">
    <link rel="canonical" href="{{ $canonical }}">
    @hasSection('noindex')<meta name="robots" content="noindex, nofollow">@endif
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDescription), 300) }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:locale" content="en_IN">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#870706">
    @if (setting('google_site_verification'))<meta name="google-site-verification" content="{{ setting('google_site_verification') }}">@endif
    <link rel="icon" type="image/png" href="{{ asset('images/logo/arogya-mantra-logo-burgundy-240.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.schema-local-business')
    @stack('head')
    <script>window.__cartCount = {{ (int) ($cartCount ?? 0) }};</script>
</head>
<body class="min-h-screen overflow-x-hidden" x-data>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

    @include('partials.header')

    <main id="main">
        @include('partials.flash')
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.cart-drawer')
    @include('partials.toast')
    @stack('scripts')
</body>
</html>
