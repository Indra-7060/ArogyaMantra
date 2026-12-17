@extends('layouts.app')
@section('noindex', true)
@section('content')
<section class="section bg-texture">
    <div class="container-site @yield('width', 'max-w-md')">
        <div class="card p-8 animate-fade-up sm:p-10">
            <h1 class="heading-md text-center">@yield('heading')</h1>
            @hasSection('sub')<p class="mt-2 text-center text-ink-muted">@yield('sub')</p>@endif
            <div class="mt-8">@yield('form')</div>
        </div>
    </div>
</section>
@endsection
