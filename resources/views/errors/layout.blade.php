@extends('layouts.app')
@section('noindex', true)
@section('content')
<section class="page-hero bg-texture py-10 lg:py-14">
    <div class="container-site max-w-xl text-center">
        <p class="font-serif text-7xl text-burgundy-600">@yield('code')</p>
        <h1 class="heading-lg mt-4">@yield('heading')</h1>
        <p class="mt-4 text-lg text-ink-soft">@yield('message')</p>
        <div class="mt-10 flex flex-wrap justify-center gap-3"><a href="{{ route('home') }}" class="btn-primary">Go to homepage</a><a href="{{ route('contact') }}" class="btn-secondary">Contact us</a></div>
    </div>
</section>
@endsection
