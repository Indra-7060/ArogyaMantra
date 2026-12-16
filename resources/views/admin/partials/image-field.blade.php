{{--
    Single image upload with a large current-image preview, a live preview of a newly chosen file (before saving),
    the demo/client status badge and the "temporary demo image" flag.
    Params: name, label, path (current), help, removable (bool), required, class,
            demo (bool, current is_demo_image), demoName (checkbox name, default "is_demo_image"),
            aspect ('landscape' 4:3 default | 'wide' 16:9 | 'square').
--}}
@php
    $currentUrl = media_url($path ?? null);
    $dot = str_replace(['[', ']'], ['.', ''], $name);
    $fieldId = 'img_'.preg_replace('/[^A-Za-z0-9_]/', '_', $name);
    $demoName = $demoName ?? 'is_demo_image';
    $demoDot = str_replace(['[', ']'], ['.', ''], $demoName);
    $demoChecked = session()->hasOldInput() && old($demoDot) !== null ? (bool) old($demoDot) : (bool) ($demo ?? false);
    $aspectClass = match ($aspect ?? 'landscape') {
        'wide' => 'aspect-[16/9]',
        'square' => 'aspect-square',
        default => 'aspect-[4/3]',
    };
@endphp
<div class="min-w-0 {{ $class ?? '' }}"
     x-data="{
        preview: null, fileName: '', remove: false, demo: @js($demoChecked),
        pick(event) {
            const file = event.target.files[0];
            if (this.preview) URL.revokeObjectURL(this.preview);
            this.preview = file ? URL.createObjectURL(file) : null;
            this.fileName = file ? file.name : '';
            if (file) { this.demo = false; this.remove = false; }
        },
        clear() { if (this.preview) URL.revokeObjectURL(this.preview); this.$refs.file.value = ''; this.preview = null; this.fileName = ''; },
     }">
    <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
        <label for="{{ $fieldId }}" class="form-label mb-0">{{ $label }} @if (! empty($required))<span class="text-burgundy-600" aria-hidden="true">*</span>@endif</label>
        @if ($currentUrl)
            <span x-show="! preview && ! remove">@include('admin.partials.image-status', ['demo' => $demoChecked])</span>
        @endif
        <span x-show="preview" x-cloak class="badge whitespace-nowrap bg-sky-100 text-sky-800"><i data-lucide="upload" class="h-3 w-3"></i> New photo · not saved yet</span>
        @if ($currentUrl && ! empty($removable))
            <span x-show="remove && ! preview" x-cloak class="badge whitespace-nowrap bg-burgundy-100 text-burgundy-700">Will be removed</span>
        @endif
    </div>

    <div class="relative {{ $aspectClass }} w-full max-w-md overflow-hidden rounded-xl border border-dashed border-sand bg-cream/50">
        <template x-if="preview"><img :src="preview" :alt="'Preview of ' + fileName" class="absolute inset-0 h-full w-full object-cover"></template>
        @if ($currentUrl)
            <a href="{{ $currentUrl }}" target="_blank" rel="noopener" x-show="! preview" class="block h-full w-full" title="Open the full-size image">
                <img src="{{ $currentUrl }}" alt="Current image" class="h-full w-full object-cover transition" :class="remove && 'opacity-30 grayscale'" loading="lazy">
            </a>
        @else
            <span x-show="! preview" class="flex h-full w-full flex-col items-center justify-center gap-1 text-xs text-ink-muted"><i data-lucide="image" class="h-7 w-7"></i> No image yet</span>
        @endif
    </div>

    <div class="mt-3 space-y-2">
        <div class="flex flex-wrap items-center gap-2">
            <input id="{{ $fieldId }}" x-ref="file" type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" @required(! empty($required))
                   @change="pick($event)" @if ($errors->has($dot)) aria-invalid="true" @endif
                   class="block w-full min-w-0 max-w-full text-sm text-ink-soft file:mr-3 file:rounded-full file:border-0 file:bg-burgundy-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-burgundy-700 hover:file:bg-burgundy-100 sm:w-auto sm:flex-1">
            <button type="button" x-show="preview" x-cloak @click="clear()" class="btn-ghost btn-sm px-3 text-ink-muted"><i data-lucide="x" class="h-4 w-4"></i> Clear</button>
        </div>
        <p class="text-xs text-ink-muted">{{ $help ?? 'JPG, PNG or WebP, up to 4 MB.' }}@if ($currentUrl) Choosing a new file replaces the current image when you save.@endif</p>
        @error($dot)<p class="form-error">{{ $message }}</p>@enderror

        @if ($currentUrl && ! empty($removable))
            <label class="inline-flex items-center gap-2 text-sm text-ink-soft">
                <input type="checkbox" name="remove_image" value="1" x-model="remove" :disabled="!! preview" class="h-4 w-4 rounded accent-burgundy-600"> Remove current image
            </label>
        @endif

        @if ($currentUrl)
            <div class="rounded-xl border border-dashed border-amber-300 bg-amber-50/70 px-3 py-2.5" :class="(preview || remove) && 'opacity-60'">
                <input type="hidden" name="{{ $demoName }}" value="0">
                <label class="flex cursor-pointer items-start gap-2.5">
                    <input type="checkbox" name="{{ $demoName }}" value="1" x-model="demo" @checked($demoChecked) :disabled="!! preview || remove" class="mt-0.5 h-4 w-4 shrink-0 rounded accent-amber-600">
                    <span class="min-w-0">
                        <span class="block text-sm font-medium text-ink">This is a temporary demo image</span>
                        <span class="mt-0.5 block text-xs text-ink-soft">Demo images are temporary stock photos for the client demo. Upload the real photograph to replace it.</span>
                        <span x-show="preview" x-cloak class="mt-0.5 block text-xs font-medium text-leaf-700">The new upload will be saved as a client photo.</span>
                    </span>
                </label>
            </div>
        @endif
    </div>
</div>
