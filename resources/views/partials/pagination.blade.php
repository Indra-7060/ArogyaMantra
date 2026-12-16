@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="mt-12 flex items-center justify-center gap-1.5">
        @if ($paginator->onFirstPage())
            <span class="rounded-full p-2.5 text-ink-muted/50" aria-disabled="true"><i data-lucide="chevron-left" class="h-4 w-4"></i></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-full p-2.5 hover:bg-cream" aria-label="Previous page"><i data-lucide="chevron-left" class="h-4 w-4"></i></a>
        @endif
        @foreach ($elements as $element)
            @if (is_string($element))<span class="px-2 text-ink-muted">{{ $element }}</span>@endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="flex h-10 min-w-10 items-center justify-center rounded-full bg-burgundy-600 px-3 text-sm font-medium text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="flex h-10 min-w-10 items-center justify-center rounded-full px-3 text-sm hover:bg-cream">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-full p-2.5 hover:bg-cream" aria-label="Next page"><i data-lucide="chevron-right" class="h-4 w-4"></i></a>
        @else
            <span class="rounded-full p-2.5 text-ink-muted/50" aria-disabled="true"><i data-lucide="chevron-right" class="h-4 w-4"></i></span>
        @endif
    </nav>
@endif
