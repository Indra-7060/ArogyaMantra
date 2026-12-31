@props(['program', 'icon' => 'leaf', 'image' => null])
{{-- One of the clinic's programs (App\Support\Programs) in the same card style as x-service-card, with every part of the program listed. --}}
<article class="card card-hover group relative flex flex-col overflow-hidden" data-reveal>
    <div class="relative -mx-px -mt-px">
        <div class="aspect-[16/10] overflow-hidden rounded-t-[var(--radius-card)] bg-cream">
            <x-picture :src="$image ?? $program['image']" :alt="$program['name']" sizes="(min-width:1024px) 380px, (min-width:640px) 45vw, 92vw" class="transition-transform duration-700 ease-out group-hover:scale-105" />
        </div>
        @if ($program['badge'])<span class="absolute top-4 left-4 rounded-full bg-burgundy-900/85 px-3.5 py-1 text-sm font-medium text-gold-300">{{ $program['badge'] }}</span>@endif
        <span class="absolute -bottom-5 left-5 z-10 inline-flex h-11 w-11 items-center justify-center rounded-2xl border-4 border-white bg-burgundy-600 text-white shadow-soft"><i data-lucide="{{ $icon }}" class="h-5 w-5"></i></span>
    </div>
    <div class="flex flex-1 flex-col p-6 pt-8">
        <h3 class="font-serif text-2xl leading-snug"><a href="{{ route('programs.show', $program['slug']) }}" class="after:absolute after:inset-0 hover:text-burgundy-700">{{ $program['name'] }}</a></h3>
        <p class="mt-2 text-base text-ink-soft">{{ $program['subtitle'] }}</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach ($program['items'] as $item)
                <li class="rounded-full bg-cream px-3 py-1 text-xs text-ink-soft">{{ $item['title'] }}</li>
            @endforeach
        </ul>
        <span class="link-arrow mt-auto pt-5 text-sm">View program <i data-lucide="arrow-right" class="h-4 w-4"></i></span>
    </div>
</article>
