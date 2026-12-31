@extends('layouts.app')
@section('title', 'Patient Reviews')
@section('meta_description', "Reviews from patients of Dr. Maisekar's Arogya Mantra, the Ayurvedic clinic in Hadapsar, Pune.")
@section('content')
<x-page-hero eyebrow="Reviews" title="What our patients say" subtitle="Reviews from patients of Dr. Maisekar's Arogya Mantra in Hadapsar, Pune." bg="images/optimized/clinic-reception.webp" :breadcrumbs="['Reviews' => null]" />
<section class="section">
    <div class="container-site">
        <x-section-heading eyebrow="Feedback from clients" title="In their words" />
        @if ($reviews->isNotEmpty())
            @php
                // Each review goes to the shorter of the two columns, so reviews of different lengths leave no large empty gap.
                $columns = [[], []];
                $lengths = [0, 0];
                foreach ($reviews as $review) {
                    $column = $lengths[0] <= $lengths[1] ? 0 : 1;
                    $columns[$column][] = $review;
                    $lengths[$column] += mb_strlen($review->content) + 200;
                }
            @endphp
            <div class="grid items-start gap-6 md:grid-cols-2">
                @foreach (array_filter($columns) as $column)
                    <div class="grid gap-6">@foreach ($column as $review)<x-review-card :review="$review" :full="true" />@endforeach</div>
                @endforeach
            </div>
        @else
            <p class="mx-auto max-w-xl text-center text-ink-muted" data-reveal>Patient and client stories will be shared here, with their consent.</p>
        @endif
    </div>
</section>
<x-cta-band />
@endsection
