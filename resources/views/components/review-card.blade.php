@props(['review', 'full' => false, 'sample' => false])
{{-- One patient review. By default a long review is clamped with "Read more"; with "full" the whole review is shown. --}}
<figure {{ $attributes->class(['card card-hover relative flex flex-col p-8', 'border-dashed' => $sample]) }} data-reveal>
    <i data-lucide="quote" class="h-8 w-8 text-gold-400"></i>
    @if ($full)
        <blockquote class="mt-4 flex-1 whitespace-pre-line text-ink-soft">{{ $review->content }}</blockquote>
    @else
        {{-- Fixed-height text: a long review shows "Read more", which lets it scroll inside the card (the card never grows). --}}
        <div class="mt-4 flex-1" x-data="{ expanded: false, long: false }"
             x-init="$nextTick(() => long = $refs.text.scrollHeight > $refs.text.clientHeight + 2)">
            <blockquote x-ref="text" class="review-text" :class="{ 'is-expanded': expanded, 'is-clamped': long && ! expanded }" tabindex="-1">{{ $review->content }}</blockquote>
            <button type="button" x-cloak x-show="long" class="review-toggle"
                    @click="expanded = ! expanded; if (! expanded) $refs.text.scrollTop = 0; else $refs.text.focus({ preventScroll: true })"
                    :aria-expanded="expanded" x-text="expanded ? 'Show less' : 'Read more'">Read more</button>
        </div>
    @endif
    <figcaption class="mt-6 flex items-center gap-3 border-t border-beige pt-4">
        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-burgundy-50 font-serif text-lg text-burgundy-700">{{ mb_substr($review->name, 0, 1) }}</span>
        <span><span class="block font-medium">{{ $review->name }}</span><span class="block text-sm text-ink-muted">{{ collect([$review->service, $review->location])->filter()->implode(' · ') }}</span></span>
    </figcaption>
</figure>
