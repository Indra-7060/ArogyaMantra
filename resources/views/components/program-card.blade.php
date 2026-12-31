@props(['program'])
{{-- Photo card linking to one of the clinic's programs (App\Support\Programs). --}}
<a href="{{ route('programs.show', $program['slug']) }}" class="image-card min-h-[24rem] w-full flex-col justify-end p-7" data-reveal>
    <x-picture :src="$program['image']" :alt="$program['name']" sizes="(min-width:1024px) 420px, 92vw" />
    @if ($program['badge'])<p class="mb-3 self-start rounded-full bg-burgundy-900/85 px-3.5 py-1 text-sm font-medium text-gold-300">{{ $program['badge'] }}</p>@endif
    <h3 class="font-serif text-3xl leading-tight">{{ $program['name'] }}</h3>
    <p class="mt-3 text-base text-burgundy-50/85">{{ $program['subtitle'] }}</p>
    <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-medium text-gold-300">View program <i data-lucide="arrow-right" class="h-4 w-4"></i></span>
</a>
