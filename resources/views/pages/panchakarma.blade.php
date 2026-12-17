@extends('layouts.app')
@section('title', 'Panchakarma Treatment in Hadapsar, Pune')
@section('meta_description', 'Panchakarma at Arogya Mantra, Hadapsar, Pune — Snehan, Abhyanga, Swedan, Shirodhara, Sarvanga Dhara, Vaman, Virechan, Basti, Rakta Mokshan and Nasya.')

@section('content')
<x-page-hero eyebrow="Treatments" title="Panchakarma" :subtitle="content('panchakarma.intro')" image="images/optimized/abhyanga-tail-wood.webp" bg-key="panchakarma.hero_image" :breadcrumbs="['Treatments' => null, 'Panchakarma' => null]">
    <a href="{{ route('appointment.create', ['department' => 'panchakarma']) }}" class="btn-primary">Book a Panchakarma consultation</a>
</x-page-hero>

<section class="section">
    <div class="container-site">
        <x-section-heading eyebrow="Therapies" title="Panchakarma therapies" subtitle="Each therapy is chosen by the doctor according to your condition." />
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-reveal-stagger>
            @foreach ($therapies as $service)
                <article id="{{ $service->slug }}" class="card card-hover group relative flex scroll-mt-28 flex-col overflow-hidden" data-reveal>
                    @if ($service->image)
                        <div class="relative -mx-px -mt-px aspect-[16/10] overflow-hidden rounded-t-[var(--radius-card)] bg-cream">
                            <x-picture :src="$service->image" :alt="$service->name" sizes="(min-width:1024px) 380px, (min-width:640px) 45vw, 92vw" class="transition-transform duration-700 group-hover:scale-105" />
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-7">
                    <div class="flex items-center gap-4">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-burgundy-50 text-burgundy-600 transition-colors duration-300 group-hover:bg-burgundy-600 group-hover:text-white"><i data-lucide="{{ $service->icon ?: 'leaf' }}" class="h-6 w-6"></i></span>
                        <h3 class="font-serif text-2xl"><a href="{{ route('services.show', $service) }}" class="after:absolute after:inset-0 hover:text-burgundy-700">{{ $service->name }}</a></h3>
                    </div>
                    <p class="mt-4 text-ink-soft">{{ $service->short_description }}</p>
                    @if ($service->helpful_for)
                        <p class="mt-5 text-xs font-medium tracking-[0.14em] text-gold-600 uppercase">Helpful in</p>
                        <ul class="mt-2 flex flex-wrap gap-2">
                            @foreach (preg_split('/\R/', $service->helpful_for) as $h)<li class="rounded-full bg-cream px-3 py-1 text-xs text-ink-soft">{{ $h }}</li>@endforeach
                        </ul>
                    @endif
                    <span class="link-arrow mt-auto pt-6 text-sm">Details <i data-lucide="arrow-right" class="h-4 w-4"></i></span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section bg-white">
    <div class="container-site grid items-center gap-12 lg:grid-cols-12">
        @if (content('panchakarma.image'))
            <div class="photo-edge aspect-[4/3] overflow-hidden rounded-[1.5rem] shadow-lift lg:col-span-6 lg:rounded-[2rem]" data-reveal="image">
                <x-picture :src="content('panchakarma.image')" alt="Calm Ayurvedic therapy room" sizes="(min-width:1024px) 560px, 92vw" />
            </div>
        @endif
        <div class="{{ content('panchakarma.image') ? 'lg:col-span-6' : 'lg:col-span-8 lg:col-start-3 text-center' }}" data-reveal>
            <p class="eyebrow mb-4">Supervised care</p>
            <h2 class="heading-lg">Planned by the doctor, for you</h2>
            <p class="mt-5 text-lg text-ink-soft">Panchakarma procedures are planned and supervised by the doctor. Please book a consultation to know which therapies are suitable for you.</p>
            <a href="{{ route('appointment.create', ['department' => 'panchakarma']) }}" class="btn-primary mt-8"><i data-lucide="calendar" class="h-4 w-4"></i> Book a consultation</a>
        </div>
    </div>
</section>

<x-treatment-products :products="$products" background="bg-texture" title="Products used in Panchakarma care" subtitle="Ayurvedic preparations from Arogya Mantra that go with these therapies." :shop-url="route('shop.collection', 'ayurvedic')" />

<x-faq-list :faqs="$faqs" />
<x-cta-band department="panchakarma" />
@endsection
