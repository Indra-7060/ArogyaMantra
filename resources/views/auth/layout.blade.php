@extends('layouts.app')
@section('noindex', true)
@section('content')
<section class="bg-texture py-10 lg:py-14">
    <div class="container-site max-w-md">
        <div class="card p-8 animate-fade-up sm:p-10">
            <h1 class="heading-md text-center">@yield('heading')</h1>
            @hasSection('sub')<p class="mt-2 text-center text-ink-muted">@yield('sub')</p>@endif
            <div class="mt-8">@yield('form')</div>
        </div>
    </div>
</section>
@endsection
