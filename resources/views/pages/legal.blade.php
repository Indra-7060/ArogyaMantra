@extends('layouts.app')
@section('title', $title)
@section('content')
<x-page-hero eyebrow="Policies" :title="$title" :breadcrumbs="[$title => null]" />
<section class="py-10 lg:py-14"><div class="container-site max-w-3xl"><div class="prose-am text-lg">{{ content_html($key) }}</div></div></section>
@endsection
