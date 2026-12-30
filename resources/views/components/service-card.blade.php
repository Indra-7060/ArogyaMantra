@props(['service', 'link' => true, 'image' => true])
@php $showImage = $image && $service->image; @endphp
<article class="card card-hover group relative flex flex-col overflow-hidden" data-reveal>
    @if ($showImage)
        {{-- The icon badge sits outside the cropped photo box so it can overlap the card body without being cut off. --}}
        <div class="relative -mx-px -mt-px">
            <div class="aspect-[16/10] overflow-hidden rounded-t-[var(--radius-card)] bg-cream">
                <x-picture :src="$service->image" :alt="$service->name" sizes="(min-width:1024px) 380px, (min-width:640px) 45vw, 92vw" class="transition-transform duration-700 ease-out group-hover:scale-105" />
            </div>
            <span class="absolute -bottom-5 left-5 z-10 inline-flex h-11 w-11 items-center justify-center rounded-2xl border-4 border-white bg-burgundy-600 text-white shadow-soft"><i data-lucide="{{ $service->icon ?: 'leaf' }}" class="h-5 w-5"></i></span>
        </div>
    @endif
    <div @class(['flex flex-1 flex-col p-6', 'pt-8' => $showImage])>
        @unless ($showImage)
            <span class="mb-5 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-burgundy-50 text-burgundy-600 transition-colors duration-300 group-hover:bg-burgundy-600 group-hover:text-white">
                <i data-lucide="{{ $service->icon ?: 'leaf' }}" class="h-6 w-6"></i>
            </span>
        @endunless
        <h3 class="font-serif text-2xl leading-snug">
            @if ($link)<a href="{{ route('services.show', $service) }}" class="after:absolute after:inset-0 hover:text-burgundy-700">{{ $service->name }}</a>@else{{ $service->name }}@endif
        </h3>
        @if ($service->short_description)<p class="mt-2 text-base text-ink-soft">{{ $service->short_description }}</p>@endif
        @if ($service->helpful_for && ! $link)
            <ul class="mt-4 flex flex-wrap gap-2">
                @foreach (preg_split('/\R/', $service->helpful_for) as $h)
                    <li class="rounded-full bg-cream px-3 py-1 text-xs text-ink-soft">{{ $h }}</li>
                @endforeach
            </ul>
        @endif
        @if ($link)<span class="link-arrow mt-auto pt-5 text-sm">Learn more <i data-lucide="arrow-right" class="h-4 w-4"></i></span>@endif
    </div>
</article>
