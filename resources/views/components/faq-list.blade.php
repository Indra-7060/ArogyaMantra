@props(['faqs', 'title' => 'Frequently asked questions'])
@if ($faqs->isNotEmpty())
<section class="pt-8 pb-10 lg:pt-10 lg:pb-14">
    <div class="container-site max-w-4xl">
        <x-section-heading eyebrow="FAQs" :title="$title" />
        <div class="divide-y divide-beige rounded-[var(--radius-card)] border border-beige bg-white" data-reveal>
            @foreach ($faqs as $faq)
                <div x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }">
                    <h3>
                        <button type="button" @click="open = !open" :aria-expanded="open" class="flex w-full items-center justify-between gap-6 px-6 py-5 text-left font-sans text-[1.02rem] font-medium hover:text-burgundy-700">
                            {{ $faq->question }}
                            <i data-lucide="plus" class="h-5 w-5 shrink-0 text-gold-600 transition-transform duration-300" :class="open && 'rotate-45'"></i>
                        </button>
                    </h3>
                    <div x-show="open" x-collapse><p class="px-6 pb-6 text-ink-soft">{{ $faq->answer }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@push('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqs->map(fn ($f) => ['@type' => 'Question', 'name' => $f->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer]])->values()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@endif
