@extends('admin.layouts.app')

@section('title', 'Website content')
@section('subtitle', 'Edit the text and images used across the website pages. Tick “Pending client approval” for wording that still needs to be confirmed.')
@section('actions')
    @if ($pendingOnly || $demoOnly)
        <a href="{{ route('admin.content.index') }}" class="btn-ghost btn-sm">Show all content</a>
    @endif
    @unless ($pendingOnly)
        <a href="{{ route('admin.content.index', ['pending' => 1]) }}" class="btn-secondary btn-sm"><i data-lucide="clipboard-list" class="h-4 w-4"></i> Pending approval ({{ $pendingCount }})</a>
    @endunless
    @unless ($demoOnly)
        <a href="{{ route('admin.content.index', ['image' => 'demo']) }}" class="btn-secondary btn-sm"><i data-lucide="image" class="h-4 w-4"></i> Demo images ({{ $demoCount }})</a>
    @endunless
@endsection

@section('content')
    @if ($groups->isEmpty())
        @if ($demoOnly)
            @include('admin.partials.empty', ['icon' => 'image', 'title' => 'No demo images in use', 'text' => 'Every website content image is a client photo.'])
        @else
            @include('admin.partials.empty', ['icon' => 'file-text', 'title' => $pendingOnly ? 'Nothing pending approval' : 'No content blocks found', 'text' => $pendingOnly ? 'All website content has been approved.' : null])
        @endif
    @else
        <form method="POST" action="{{ route('admin.content.update') }}" enctype="multipart/form-data" x-data="{ tab: @js($groups->keys()->first()) }">
            @csrf @method('PUT')

            <div class="mb-5 flex gap-2 overflow-x-auto pb-1" role="tablist">
                @foreach ($groups as $group => $blocks)
                    <button type="button" role="tab" @click="tab = @js($group)" :aria-selected="tab === @js($group)"
                            class="shrink-0 rounded-full px-4 py-2 text-sm whitespace-nowrap ring-1 transition sm:py-1.5"
                            :class="tab === @js($group) ? 'bg-burgundy-600 text-white ring-burgundy-600' : 'bg-white text-ink-soft ring-beige hover:bg-cream'">
                        {{ \App\Http\Controllers\Admin\ContentController::GROUP_LABELS[$group] ?? \Illuminate\Support\Str::headline($group) }}
                        @php $p = $blocks->where('is_pending', true)->count(); @endphp
                        @if ($p)<span class="ml-1 text-xs opacity-80">({{ $p }} pending)</span>@endif
                    </button>
                @endforeach
            </div>

            @foreach ($groups as $group => $blocks)
                <section x-show="tab === @js($group)" @if (! $loop->first) x-cloak @endif class="space-y-4" role="tabpanel">
                    @foreach ($blocks as $block)
                        @php
                            $field = "blocks[{$block->id}][value]";
                            $length = mb_strlen((string) $block->value);
                            $rows = min(14, max(3, (int) ceil($length / 95) + substr_count((string) $block->value, "\n")));
                        @endphp
                        <div @class(['card p-4 sm:p-5', 'ring-1 ring-gold-400/70' => $block->is_pending])>
                            <div class="mb-2 flex flex-wrap items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-medium text-ink">{{ $block->label }}</p>
                                    <p class="font-mono text-base text-ink-muted">{{ $block->key }}</p>
                                </div>
                                @php $pendingChecked = session()->hasOldInput() ? (bool) old("blocks.{$block->id}.is_pending") : $block->is_pending; @endphp
                                <label class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-dashed border-gold-500 bg-gold-300/15 px-3 py-1 text-xs font-medium text-gold-600">
                                    <input type="checkbox" name="blocks[{{ $block->id }}][is_pending]" value="1" @checked($pendingChecked) class="h-3.5 w-3.5 rounded accent-burgundy-600">
                                    Pending client approval
                                </label>
                            </div>
                            @if ($block->type === 'image')
                                <input type="hidden" name="blocks[{{ $block->id }}][keep]" value="1">
                                @include('admin.partials.image-field', ['name' => "images[{$block->id}]", 'label' => 'Image', 'path' => $block->value, 'demo' => $block->is_demo_image, 'demoName' => "blocks[{$block->id}][is_demo_image]"])
                            @elseif (in_array($block->type, ['textarea', 'html'], true))
                                @include('admin.partials.field', ['name' => $field, 'label' => null, 'type' => 'textarea', 'rows' => $rows, 'value' => $block->value, 'attrs' => ['aria-label' => $block->label]])
                                <p class="mt-1 text-xs text-ink-muted">Blank line = new paragraph · “- ” starts a bullet · “## ” a sub-heading · **bold**</p>
                            @else
                                @include('admin.partials.field', ['name' => $field, 'label' => null, 'value' => $block->value, 'attrs' => ['aria-label' => $block->label]])
                            @endif
                        </div>
                    @endforeach
                </section>
            @endforeach

            <div class="sticky bottom-0 z-10 mt-6 -mx-4 border-t border-beige bg-white/95 px-4 py-3 backdrop-blur sm:mx-0 sm:rounded-2xl sm:border">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-ink-muted">Saves every tab at once. Changes appear on the website immediately.</p>
                    <button type="submit" class="btn-primary btn-sm"><i data-lucide="check" class="h-4 w-4"></i> Save content</button>
                </div>
            </div>
        </form>
    @endif
@endsection
