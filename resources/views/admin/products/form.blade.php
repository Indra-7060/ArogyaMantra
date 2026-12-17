@extends('admin.layouts.app')

@php
    $editing = $product->exists;
    $variantRows = collect(old('variants', $product->variants->map(fn ($v) => [
        'id' => $v->id, 'name' => $v->name, 'sku' => $v->sku, 'price' => $v->price, 'sale_price' => $v->sale_price,
        'stock_quantity' => $v->stock_quantity, 'is_active' => $v->is_active, 'sort_order' => $v->sort_order,
    ])->all()))->values()->map(fn ($r, $i) => array_merge(['id' => null, 'name' => '', 'sku' => '', 'price' => null, 'sale_price' => null, 'stock_quantity' => 0, 'sort_order' => $i], $r, [
        'is_active' => ! empty($r['is_active']) && $r['is_active'] !== '0', 'key' => $i,
    ]))->all();
@endphp

@section('title', $editing ? 'Edit product' : 'Add product')
@section('subtitle')
    @if ($editing)
        {{ $product->name }} · SKU {{ $product->sku }}
        @if ($product->is_sample)<span class="badge-sample ml-1">Sample data</span>@endif
    @else
        Create a new product for the shop. Save it as a draft until the details and photos are final.
    @endif
@endsection
@section('actions')
    <a href="{{ route('admin.products.index') }}" class="btn-ghost btn-sm"><i data-lucide="arrow-left" class="h-4 w-4"></i> All products</a>
    @if ($editing && $product->status === 'published')
        <a href="{{ route('shop.product', $product) }}" target="_blank" rel="noopener" class="btn-secondary btn-sm"><i data-lucide="external-link" class="h-4 w-4"></i> View in shop</a>
    @endif
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" id="product-form"
          class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="min-w-0 space-y-6 xl:col-span-2">
            {{-- Basic details --}}
            <section class="card p-5 sm:p-6">
                <h2 class="mb-4 text-2xl">Product details</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @include('admin.partials.field', ['name' => 'name', 'label' => 'Product name', 'value' => $product->name, 'required' => true, 'class' => 'sm:col-span-2', 'attrs' => ['maxlength' => 255]])
                    @include('admin.partials.field', ['name' => 'slug', 'label' => 'URL slug', 'value' => $product->slug, 'placeholder' => 'Generated from the name if left blank', 'help' => 'Lowercase letters, numbers and dashes. Changing it changes the product page address.'])
                    @include('admin.partials.field', ['name' => 'sku', 'label' => 'SKU', 'value' => $product->sku, 'required' => true, 'help' => 'Unique stock code, e.g. AM-HAIR-OIL.', 'attrs' => ['maxlength' => 64]])
                    @include('admin.partials.field', ['name' => 'product_category_id', 'label' => 'Category', 'type' => 'select', 'value' => $product->product_category_id, 'required' => true, 'class' => 'sm:col-span-2',
                        'placeholder' => 'Choose a category…', 'options' => $categories->map(fn ($group) => $group->mapWithKeys(fn ($c) => [$c->id => $c->name.($c->is_active ? '' : ' (inactive)')]))->all()])
                    @include('admin.partials.field', ['name' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'rows' => 2, 'value' => $product->short_description, 'class' => 'sm:col-span-2', 'help' => 'One or two sentences shown on product cards (max 500 characters).', 'attrs' => ['maxlength' => 500]])
                    @include('admin.partials.field', ['name' => 'description', 'label' => 'Full description', 'type' => 'textarea', 'rows' => 10, 'value' => $product->description, 'class' => 'sm:col-span-2',
                        'help' => 'Formatting: leave a blank line for a new paragraph · start a line with "- " for a bullet · "## " for a sub-heading · **text** for bold.'])
                    @include('admin.partials.field', ['name' => 'ingredients', 'label' => 'Ingredients', 'type' => 'textarea', 'rows' => 3, 'value' => $product->ingredients, 'class' => 'sm:col-span-2'])
                </div>
            </section>

            {{-- Pricing & stock --}}
            <section class="card p-5 sm:p-6">
                <h2 class="mb-1 text-2xl">Price &amp; stock</h2>
                <p class="mb-4 text-sm text-ink-muted">Stock changes made here are recorded in the inventory log as “Product edit”.</p>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    @include('admin.partials.field', ['name' => 'price', 'label' => 'Regular price (₹)', 'type' => 'number', 'value' => $product->price, 'required' => true, 'attrs' => ['step' => '0.01', 'min' => '0']])
                    @include('admin.partials.field', ['name' => 'sale_price', 'label' => 'Sale price (₹)', 'type' => 'number', 'value' => $product->sale_price, 'help' => 'Optional. Must be lower than the regular price.', 'attrs' => ['step' => '0.01', 'min' => '0']])
                    @include('admin.partials.field', ['name' => 'stock_quantity', 'label' => 'Stock quantity', 'type' => 'number', 'value' => $product->stock_quantity ?? 0, 'required' => true, 'help' => 'Used when the product has no variants.', 'attrs' => ['step' => '1', 'min' => '0']])
                    @include('admin.partials.field', ['name' => 'availability', 'label' => 'Availability', 'type' => 'select', 'value' => $product->availability, 'required' => true, 'placeholder' => false, 'options' => \App\Models\Product::AVAILABILITY, 'class' => 'sm:col-span-2', 'help' => '"Available on request" shows an enquiry button instead of Add to cart.'])
                    <div class="flex items-end">@include('admin.partials.checkbox', ['name' => 'manage_stock', 'label' => 'Track stock', 'checked' => $product->manage_stock, 'class' => 'w-full'])</div>
                </div>
            </section>

            {{-- Variants --}}
            <section class="card p-5 sm:p-6" x-data="{
                    rows: @js($variantRows),
                    next: {{ count($variantRows) }},
                    add() { this.rows.push({ id: null, name: '', sku: '', price: null, sale_price: null, stock_quantity: 0, is_active: true, sort_order: this.rows.length, key: 'n' + (this.next++) }); this.$nextTick(() => window.renderIcons && window.renderIcons()); },
                    remove(i) { if (! this.rows[i].id || confirm('Remove this variant? Its stock record will be deleted when you save.')) this.rows.splice(i, 1); },
                }" x-init="$nextTick(() => window.renderIcons && window.renderIcons())">
                <input type="hidden" name="sync_variants" :value="'1'">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-2xl">Variants</h2>
                        <p class="text-sm text-ink-muted">Sizes, colours or lengths. Leave the price blank to use the product price.</p>
                    </div>
                    <button type="button" @click="add()" class="btn-secondary btn-sm"><i data-lucide="plus" class="h-4 w-4"></i> Add variant</button>
                </div>
                <p x-show="rows.length === 0" class="rounded-xl border border-dashed border-sand bg-ivory px-4 py-6 text-center text-sm text-ink-muted">No variants — the product is sold as a single item.</p>
                <div class="space-y-3">
                    <template x-for="(row, i) in rows" :key="row.key">
                        <div class="rounded-xl border border-beige bg-ivory/60 p-3">
                            <input type="hidden" :name="`variants[${i}][id]`" :value="row.id ?? ''">
                            <div class="grid grid-cols-2 gap-3 md:grid-cols-12">
                                <label class="col-span-2 md:col-span-3"><span class="form-label text-xs">Name *</span>
                                    <input type="text" :name="`variants[${i}][name]`" x-model="row.name" required maxlength="255" class="form-input py-2 text-base sm:text-sm" placeholder="e.g. 100 ml"></label>
                                <label class="col-span-2 md:col-span-3"><span class="form-label text-xs">SKU *</span>
                                    <input type="text" :name="`variants[${i}][sku]`" x-model="row.sku" required maxlength="64" class="form-input py-2 text-base sm:text-sm"></label>
                                <label class="md:col-span-2"><span class="form-label text-xs">Price ₹</span>
                                    <input type="number" step="0.01" min="0" :name="`variants[${i}][price]`" x-model="row.price" class="form-input py-2 text-base sm:text-sm" placeholder="Product"></label>
                                <label class="md:col-span-2"><span class="form-label text-xs">Sale ₹</span>
                                    <input type="number" step="0.01" min="0" :name="`variants[${i}][sale_price]`" x-model="row.sale_price" class="form-input py-2 text-base sm:text-sm"></label>
                                <label class="md:col-span-2"><span class="form-label text-xs">Stock *</span>
                                    <input type="number" step="1" min="0" :name="`variants[${i}][stock_quantity]`" x-model="row.stock_quantity" required class="form-input py-2 text-base sm:text-sm"></label>
                            </div>
                            <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-4">
                                    <label class="inline-flex items-center gap-2 text-sm text-ink-soft">
                                        <input type="checkbox" value="1" :name="`variants[${i}][is_active]`" x-model="row.is_active" class="h-4 w-4 rounded accent-burgundy-600"> Active
                                    </label>
                                    <label class="inline-flex items-center gap-2 text-sm text-ink-soft">Order
                                        <input type="number" min="0" step="1" :name="`variants[${i}][sort_order]`" x-model="row.sort_order" class="form-input w-20 px-2 py-1 text-base sm:text-sm">
                                    </label>
                                    <span x-show="! row.id" class="badge bg-sky-100 text-sky-800">New</span>
                                </div>
                                <button type="button" @click="remove(i)" class="btn-ghost btn-sm text-burgundy-700"><i data-lucide="trash-2" class="h-4 w-4"></i> Remove</button>
                            </div>
                        </div>
                    </template>
                </div>
            </section>

            {{-- Images --}}
            <section class="card p-5 sm:p-6" id="images">
                <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="mb-1 text-2xl">Photos</h2>
                        <p class="text-sm text-ink-muted">The <strong class="font-medium text-ink-soft">primary</strong> photo (lowest order number) is shown on product cards and first on the product page. Describe each photo in the alt text for accessibility and SEO.</p>
                    </div>
                    @if ($editing && $product->images->isNotEmpty())
                        @php $demoPhotos = $product->images->where('is_demo_image', true)->count(); @endphp
                        <div class="flex flex-wrap gap-1">
                            <span class="badge bg-cream text-ink-soft">{{ $product->images->count() }} {{ \Illuminate\Support\Str::plural('photo', $product->images->count()) }}</span>
                            @if ($demoPhotos)<span class="badge bg-amber-100 text-amber-800">{{ $demoPhotos }} demo</span>@endif
                        </div>
                    @endif
                </div>
                @if ($editing && $product->images->isNotEmpty())
                    <p class="mb-4 rounded-xl border border-dashed border-amber-300 bg-amber-50/70 px-3 py-2 text-xs text-ink-soft">Demo images are temporary stock photos for the client demo. Upload the real photograph to replace it, then delete the demo photo (or untick “temporary demo image” if the photo is real).</p>
                    <div class="mb-5 grid grid-cols-1 gap-4 min-[540px]:grid-cols-2 md:grid-cols-3">
                        @foreach ($product->images as $image)
                            @php $imageDemo = (bool) old('image_meta.'.$image->id.'.is_demo_image', $image->is_demo_image); @endphp
                            <div @class(['flex min-w-0 flex-col overflow-hidden rounded-xl border bg-white', 'border-burgundy-300 ring-2 ring-burgundy-100' => $loop->first, 'border-beige' => ! $loop->first])>
                                <div class="relative -mx-px -mt-px aspect-square overflow-hidden rounded-t-xl bg-cream">
                                    <a href="{{ media_url($image->path) }}" target="_blank" rel="noopener" class="block h-full w-full" title="Open the full-size photo">
                                        <img src="{{ media_url($image->path) }}" alt="{{ $image->alt }}" class="h-full w-full object-cover" loading="lazy">
                                    </a>
                                    {{-- One wrapping row, so on narrow tiles the status badge drops below "Primary" instead of overlapping it. --}}
                                    <div class="pointer-events-none absolute inset-x-2 top-2 flex flex-wrap items-start justify-between gap-1 [&>*]:pointer-events-auto">
                                        @if ($loop->first)<span class="badge bg-burgundy-600 text-white shadow-soft"><i data-lucide="star" class="h-3 w-3"></i> Primary</span>@endif
                                        <span class="ml-auto">@include('admin.partials.image-status', ['demo' => $image->is_demo_image])</span>
                                    </div>
                                </div>
                                <div class="flex flex-1 flex-col gap-2 p-3">
                                    <label class="sr-only" for="image-alt-{{ $image->id }}">Alt text</label>
                                    <input id="image-alt-{{ $image->id }}" type="text" name="image_meta[{{ $image->id }}][alt]" value="{{ old('image_meta.'.$image->id.'.alt', $image->alt) }}" class="form-input py-2 text-base sm:text-sm" placeholder="Alt text" maxlength="255">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <label class="inline-flex items-center gap-2 text-xs text-ink-muted">Order
                                            <input type="number" min="0" name="image_meta[{{ $image->id }}][sort_order]" value="{{ old('image_meta.'.$image->id.'.sort_order', $image->sort_order) }}" class="form-input w-20 px-2 py-1 text-base sm:text-sm">
                                        </label>
                                        <div class="flex items-center gap-1">
                                            @unless ($loop->first)
                                                <button type="submit" form="primary-image-{{ $image->id }}" class="btn-ghost btn-sm px-2.5" title="Make this the primary photo"><i data-lucide="star" class="h-4 w-4"></i> Make primary</button>
                                            @endunless
                                            <button type="submit" form="delete-image-{{ $image->id }}" class="btn-ghost btn-sm px-2 text-burgundy-700 min-h-10 min-w-10 justify-center sm:min-h-0 sm:min-w-0" title="Delete photo"><i data-lucide="trash-2" class="h-4 w-4"></i><span class="sr-only">Delete photo</span></button>
                                        </div>
                                    </div>
                                    <input type="hidden" name="image_meta[{{ $image->id }}][is_demo_image]" value="0">
                                    <label class="mt-auto flex cursor-pointer items-start gap-2 rounded-lg bg-amber-50/70 px-2.5 py-2 text-xs text-ink-soft">
                                        <input type="checkbox" name="image_meta[{{ $image->id }}][is_demo_image]" value="1" @checked($imageDemo) class="mt-0.5 h-4 w-4 shrink-0 rounded accent-amber-600">
                                        <span>This is a temporary demo image</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @elseif ($editing)
                    <p class="mb-4 rounded-xl border border-dashed border-sand bg-ivory px-4 py-4 text-center text-sm text-ink-muted">No photos yet. The first photo you upload becomes the primary photo.</p>
                @endif
                <div x-data="{
                        previews: [],
                        pick(event) {
                            this.previews.forEach(p => URL.revokeObjectURL(p.url));
                            this.previews = [...event.target.files].map(f => ({ name: f.name, url: URL.createObjectURL(f), size: (f.size / 1048576).toFixed(1) + ' MB', tooBig: f.size > 4194304 }));
                        },
                        clear() { this.previews.forEach(p => URL.revokeObjectURL(p.url)); this.previews = []; this.$refs.files.value = ''; },
                    }">
                    <label class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-sand bg-ivory px-4 py-8 text-center hover:border-burgundy-300">
                        <i data-lucide="upload" class="h-6 w-6 text-gold-600"></i>
                        <span class="text-sm font-medium text-ink">Upload photos</span>
                        <span class="text-xs text-ink-muted">JPG, PNG or WebP · up to 4 MB each · you can select several · uploads are saved as client photos</span>
                        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="sr-only" x-ref="files" @change="pick($event)">
                    </label>
                    @error('images')<p class="form-error">{{ $message }}</p>@enderror
                    @error('images.*')<p class="form-error">{{ $message }}</p>@enderror
                    <div x-show="previews.length" x-cloak class="mt-4">
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <p class="text-sm font-medium text-ink"><span x-text="previews.length"></span> new <span x-text="previews.length === 1 ? 'photo' : 'photos'"></span> · not saved yet</p>
                            <button type="button" @click="clear()" class="btn-ghost btn-sm px-3 text-ink-muted"><i data-lucide="x" class="h-4 w-4"></i> Clear selection</button>
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                            <template x-for="(p, i) in previews" :key="p.url">
                                <figure class="relative min-w-0 overflow-hidden rounded-xl border border-beige bg-white">
                                    <img :src="p.url" :alt="'Preview of ' + p.name" class="aspect-square w-full object-cover">
                                    <span class="badge absolute top-2 left-2 bg-sky-100 text-sky-800">New</span>
                                    @if (! $editing || $product->images->isEmpty())
                                        <span x-show="i === 0" class="badge absolute top-2 right-2 bg-burgundy-600 text-white">Primary</span>
                                    @endif
                                    <figcaption class="px-2 py-1.5 text-base text-ink-muted">
                                        <span class="block truncate" x-text="p.name"></span>
                                        <span x-text="p.size" :class="p.tooBig && 'font-medium text-burgundy-700'"></span><span x-show="p.tooBig" class="text-burgundy-700"> · too large (max 4 MB)</span>
                                    </figcaption>
                                </figure>
                            </template>
                        </div>
                        <p class="mt-2 text-xs text-ink-muted">New photos are added after the existing ones when you save. Use “Make primary” afterwards to change the main photo.</p>
                    </div>
                </div>
            </section>

            {{-- Treatment links: the product also appears on these Treatments / Skinergy / Hair Regain pages. --}}
            @php
                $checkedServices = array_map('intval', (array) old('services', session()->hasOldInput() ? [] : $linkedServices));
            @endphp
            <section class="card p-5 sm:p-6" id="treatments">
                <input type="hidden" name="sync_services" value="1">
                <h2 class="mb-1 text-2xl">Show on treatment pages</h2>
                <p class="mb-5 text-sm text-ink-muted">Tick the treatments this product belongs to. It will be shown on those treatment pages and on their Treatments, Skinergy or Hair Regain section page. Leave all unticked to show it in the shop only.</p>
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($treatments as $group => $options)
                        <fieldset>
                            <legend class="mb-2 text-xs font-semibold tracking-wide text-ink-muted uppercase">{{ $group }}</legend>
                            <div class="grid gap-1.5">
                                @foreach ($options as $id => $name)
                                    <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-2 py-1.5 text-sm text-ink-soft hover:bg-cream">
                                        <input type="checkbox" name="services[]" value="{{ $id }}" @checked(in_array($id, $checkedServices, true)) class="h-4 w-4 shrink-0 rounded accent-burgundy-600">
                                        {{ $name }}
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>
                @error('services.*')<p class="mt-3 text-sm text-red-700">{{ $message }}</p>@enderror
            </section>

            {{-- SEO --}}
            <section class="card p-5 sm:p-6">
                <h2 class="mb-4 text-2xl">Search engine listing</h2>
                <div class="grid grid-cols-1 gap-4">
                    @include('admin.partials.field', ['name' => 'meta_title', 'label' => 'Meta title', 'value' => $product->meta_title, 'help' => 'Optional. Defaults to the product name.', 'attrs' => ['maxlength' => 255]])
                    @include('admin.partials.field', ['name' => 'meta_description', 'label' => 'Meta description', 'type' => 'textarea', 'rows' => 2, 'value' => $product->meta_description, 'help' => 'Optional. About 150–160 characters works best.', 'attrs' => ['maxlength' => 500]])
                </div>
            </section>
        </div>

        <aside class="min-w-0 space-y-6">
            <section class="card p-5 sm:p-6 xl:sticky xl:top-24">
                <h2 class="mb-4 text-2xl">Publishing</h2>
                <div class="space-y-3">
                    @include('admin.partials.field', ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'value' => in_array($product->status, ['draft', 'published']) ? $product->status : 'draft', 'placeholder' => false, 'options' => ['draft' => 'Draft — hidden from the shop', 'published' => 'Published — visible in the shop'], 'required' => true])
                    @include('admin.partials.checkbox', ['name' => 'is_featured', 'label' => 'Featured product', 'help' => 'Shown in featured sections on the home and shop pages.', 'checked' => $product->is_featured])
                    @include('admin.partials.checkbox', ['name' => 'is_sample', 'label' => 'Sample / placeholder data', 'help' => 'Untick once real price, stock, photos and description are confirmed.', 'checked' => $product->is_sample])
                    @include('admin.partials.field', ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'value' => $product->sort_order ?? 0, 'help' => 'Lower numbers appear first.', 'attrs' => ['min' => '0', 'step' => '1']])
                </div>
                <div class="mt-5 flex flex-col gap-2">
                    <button type="submit" class="btn-primary w-full"><i data-lucide="check" class="h-4 w-4"></i> {{ $editing ? 'Save changes' : 'Create product' }}</button>
                    @if ($editing)
                        <button type="submit" form="archive-product" class="btn-ghost btn-sm w-full text-ink-muted"><i data-lucide="archive" class="h-4 w-4"></i> Archive product</button>
                    @endif
                </div>
                @if ($editing)
                    <p class="mt-4 text-xs text-ink-muted">Last updated {{ $product->updated_at?->format('d M Y, h:i a') }}</p>
                @endif
            </section>
        </aside>
    </form>

    @if ($editing)
        <form id="archive-product" method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Archive this product? It will be hidden from the shop. You can restore it later.')">
            @csrf @method('DELETE')
        </form>
        @foreach ($product->images as $image)
            <form id="delete-image-{{ $image->id }}" method="POST" action="{{ route('admin.product-images.destroy', $image) }}" onsubmit="return confirm('Delete this photo permanently?')">
                @csrf @method('DELETE')
            </form>
            @unless ($loop->first)
                <form id="primary-image-{{ $image->id }}" method="POST" action="{{ route('admin.products.images.primary', [$product, $image]) }}" onsubmit="return confirm('Make this the primary photo? Unsaved changes on this page will be lost — save first if you edited anything.')">
                    @csrf
                </form>
            @endunless
        @endforeach
    @endif
@endsection
