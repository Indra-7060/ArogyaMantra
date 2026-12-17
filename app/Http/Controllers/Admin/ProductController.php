<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Service;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends AdminController
{
    public function __construct(protected OrderService $orders) {}

    public function index(Request $request)
    {
        $archived = $request->query('view') === 'archived';
        $low = DashboardController::LOW_STOCK;

        $products = ($archived ? Product::onlyTrashed() : Product::query())
            ->with(['category', 'images', 'variants'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.trim($request->query('q')).'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('sku', 'like', $term)
                    ->orWhereHas('variants', fn ($v) => $v->where('sku', 'like', $term)));
            })
            ->when($request->filled('category'), fn ($q) => $q->where('product_category_id', $request->integer('category')))
            ->when(! $archived && $request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->query('sample') === '1', fn ($q) => $q->where('is_sample', true))
            ->when($request->query('sample') === '0', fn ($q) => $q->where('is_sample', false))
            ->when($request->query('featured') === '1', fn ($q) => $q->where('is_featured', true))
            ->when($request->query('image') === 'demo', fn ($q) => $q->whereHas('images', fn ($i) => $i->where('is_demo_image', true)))
            ->when($request->query('image') === 'client', fn ($q) => $q->whereHas('images')->whereDoesntHave('images', fn ($i) => $i->where('is_demo_image', true)))
            ->when($request->query('image') === 'none', fn ($q) => $q->whereDoesntHave('images'))
            ->when($request->query('stock') === 'low', fn ($q) => $q->where('manage_stock', true)->where(fn ($w) => $w
                ->where(fn ($p) => $p->whereDoesntHave('variants')->where('stock_quantity', '<=', $low))
                ->orWhereHas('variants', fn ($v) => $v->where('is_active', true)->where('stock_quantity', '<=', $low))))
            ->when($request->query('stock') === 'out', fn ($q) => $q->where(fn ($w) => $w
                ->where('availability', 'out_of_stock')
                ->orWhere(fn ($p) => $p->where('manage_stock', true)->whereDoesntHave('variants')->where('stock_quantity', '<=', 0))
                ->orWhere(fn ($p) => $p->where('manage_stock', true)->whereHas('variants')
                    ->whereDoesntHave('variants', fn ($v) => $v->where('is_active', true)->where('stock_quantity', '>', 0)))))
            ->orderBy('sort_order')->orderBy('name')
            ->paginate(20)->withQueryString();

        $categories = ProductCategory::withTrashed()->orderBy('name')->get(['id', 'name', 'deleted_at']);
        $archivedCount = Product::onlyTrashed()->count();

        return view('admin.products.index', compact('products', 'categories', 'archived', 'archivedCount', 'low'));
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product(['status' => 'draft', 'availability' => 'in_stock', 'manage_stock' => true, 'stock_quantity' => 0, 'sort_order' => 0]),
            'categories' => $this->categoryOptions(), 'treatments' => $this->treatmentOptions(), 'linkedServices' => []]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $product = DB::transaction(function () use ($request, $data) {
            $product = new Product;
            $product->fill($this->attributes($request, $data, null));
            $product->stock_quantity = 0;
            $product->save();

            if ((int) $data['stock_quantity'] !== 0) {
                $this->orders->adjustStock($product, null, (int) $data['stock_quantity'], 'manual_adjustment', 'Product created');
            }
            if ($request->input('sync_variants') === '1') {
                $this->syncVariants($product, $data['variants'] ?? []);
            }
            $product->services()->sync($data['services'] ?? []);
            $this->storeImages($request, $product);

            return $product;
        });
        $this->clearSitemap();

        return redirect()->route('admin.products.edit', $product)->with('success', "Product \"{$product->name}\" created.");
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'variants', 'category', 'services']);

        return view('admin.products.form', ['product' => $product, 'categories' => $this->categoryOptions($product->product_category_id),
            'treatments' => $this->treatmentOptions(), 'linkedServices' => $product->services->modelKeys()]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, $product);

        DB::transaction(function () use ($request, $data, $product) {
            $product = Product::whereKey($product->id)->lockForUpdate()->first();
            $product->fill($this->attributes($request, $data, $product))->save();

            $delta = (int) $data['stock_quantity'] - (int) $product->stock_quantity;
            if ($delta !== 0) {
                $this->orders->adjustStock($product, null, $delta, 'manual_adjustment', 'Product edit');
            }

            foreach ($data['image_meta'] ?? [] as $id => $meta) {
                $image = $product->images()->whereKey($id)->first();
                $image?->update(['alt' => $meta['alt'] ?? null, 'sort_order' => (int) ($meta['sort_order'] ?? 0)]
                    + (array_key_exists('is_demo_image', $meta) ? ['is_demo_image' => (bool) $meta['is_demo_image']] : []));
            }

            // The variants editor is rendered by Alpine; only sync when it was actually on the page,
            // so a JavaScript failure can never wipe existing variants.
            if ($request->input('sync_variants') === '1') {
                $this->syncVariants($product, $data['variants'] ?? []);
            }
            // Only when the treatment checklist was on the form, so a partial submit never clears the links.
            if ($request->input('sync_services') === '1') {
                $product->services()->sync($data['services'] ?? []);
            }
            $this->storeImages($request, $product);
        });
        $this->clearSitemap();
        $product->refresh();

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product saved.');
    }

    /** Archive: mark as archived and soft delete (keeps order history intact). */
    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {
            $product->update(['status' => 'archived', 'is_featured' => false]);
            $product->delete();
        });
        $this->clearSitemap();

        return redirect()->route('admin.products.index')->with('success', "\"{$product->name}\" was archived. You can restore it from the Archived tab.");
    }

    public function restore(Product $product)
    {
        if (! $product->trashed()) {
            return redirect()->route('admin.products.edit', $product);
        }
        $product->restore();
        $product->update(['status' => 'draft']);
        $this->clearSitemap();

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product restored as a draft. Review it and publish when ready.');
    }

    public function destroyImage(ProductImage $image)
    {
        $product = $image->product;
        $this->deleteUpload($image->path);
        $image->delete();

        return redirect()->to($product ? route('admin.products.edit', $product).'#images' : route('admin.products.index'))->with('success', 'Image removed.');
    }

    /** Makes the image the product's primary photo (sort order 0) and renumbers the others after it. */
    public function makePrimaryImage(Product $product, ProductImage $image)
    {
        abort_unless((int) $image->product_id === (int) $product->id, 404);

        DB::transaction(function () use ($product, $image) {
            $others = $product->images()->whereKeyNot($image->id)->orderBy('sort_order')->orderBy('id')->lockForUpdate()->get();
            $image->update(['sort_order' => 0]);
            foreach ($others->values() as $i => $other) {
                $other->update(['sort_order' => $i + 1]);
            }
        });

        return redirect()->to(route('admin.products.edit', $product).'#images')->with('success', 'Primary photo updated.');
    }

    /* ------------------------------------------------------------------ */

    protected function categoryOptions(?int $includeId = null)
    {
        return ProductCategory::query()
            ->where(fn ($q) => $q->where('is_active', true)->when($includeId, fn ($w) => $w->orWhere('id', $includeId)))
            ->orderBy('collection')->orderBy('sort_order')->orderBy('name')->get()
            ->groupBy(fn ($c) => ProductCategory::COLLECTIONS[$c->collection] ?? $c->collection);
    }

    /**
     * Treatments grouped by page section, for the "Show on treatment pages" checklist.
     *
     * @return array<string, array<int, string>> section label => [service id => name]
     */
    protected function treatmentOptions(): array
    {
        return Service::orderBy('sort_order')->get(['id', 'section', 'name'])
            ->groupBy('section')
            ->sortBy(fn ($rows, $section) => array_search($section, array_keys(Service::SECTIONS), true))
            ->mapWithKeys(fn ($rows, $section) => [Service::SECTIONS[$section] ?? $section => $rows->pluck('name', 'id')->all()])
            ->all();
    }

    protected function validated(Request $request, ?Product $product = null): array
    {
        $variantInput = (array) $request->input('variants', []);
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'slug' => [...self::SLUG_RULES, Rule::unique('products', 'slug')->ignore($product?->id)],
            'sku' => ['required', 'string', 'max:64', 'regex:/^[A-Za-z0-9._\-\/]+$/', Rule::unique('products', 'sku')->ignore($product?->id)],
            'product_category_id' => ['required', 'integer', Rule::exists('product_categories', 'id')->whereNull('deleted_at')
                ->where(fn ($q) => $q->where('is_active', true)->when($product, fn ($w) => $w->orWhere('id', $product->product_category_id)))],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:60000'],
            'ingredients' => ['nullable', 'string', 'max:10000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'availability' => ['required', Rule::in(array_keys(Product::AVAILABILITY))],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'services' => ['nullable', 'array'],
            'services.*' => ['integer', Rule::exists('services', 'id')->whereNull('deleted_at')],
            'images' => ['nullable', 'array', 'max:12'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_meta' => ['nullable', 'array'],
            'image_meta.*.alt' => ['nullable', 'string', 'max:255'],
            'image_meta.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'image_meta.*.is_demo_image' => ['nullable', 'boolean'],
            'variants' => ['nullable', 'array', 'max:50'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.name' => ['required', 'string', 'max:255'],
            'variants.*.sku' => ['required', 'string', 'max:64', 'distinct:ignore_case', 'regex:/^[A-Za-z0-9._\-\/]+$/'],
            'variants.*.price' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'variants.*.sale_price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.stock_quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'variants.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ];
        foreach ($variantInput as $key => $row) {
            $ownId = ($product && ! empty($row['id'])) ? $product->variants()->whereKey((int) $row['id'])->value('id') : null;
            $rules["variants.$key.sku"][] = Rule::unique('product_variants', 'sku')->ignore($ownId);
        }

        $data = $request->validate($rules, [
            'sale_price.lt' => 'The sale price must be lower than the regular price.',
            'variants.*.sku.distinct' => 'Each variant needs a different SKU.',
            'variants.*.sku.unique' => 'Variant SKU ":input" is already used by another product.',
            'variants.*.name.required' => 'Every variant needs a name (e.g. "100 ml").',
            'product_category_id.exists' => 'Please choose an active category.',
            'sku.regex' => 'SKU may only contain letters, numbers, dots, dashes, underscores and slashes.',
            'slug.regex' => 'Slug may only contain lowercase letters, numbers and single dashes.',
        ]);

        $errors = [];
        foreach ($data['variants'] ?? [] as $key => $v) {
            $base = ($v['price'] ?? null) !== null && $v['price'] !== '' ? (float) $v['price'] : (float) $data['price'];
            if (($v['sale_price'] ?? null) !== null && $v['sale_price'] !== '' && (float) $v['sale_price'] >= $base) {
                $errors["variants.$key.sale_price"] = 'Variant "'.$v['name'].'": sale price must be lower than its price ('.money($base).').';
            }
            if (in_array(strtoupper($v['sku']), [strtoupper($data['sku'])], true)) {
                $errors["variants.$key.sku"] = 'Variant SKU must differ from the product SKU.';
            }
        }
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        return $data;
    }

    protected function attributes(Request $request, array $data, ?Product $product): array
    {
        return [
            'product_category_id' => $data['product_category_id'],
            'name' => $data['name'],
            'slug' => $this->uniqueSlug(Product::class, $data['slug'] ?? null, $data['name'], $product?->id),
            'sku' => strtoupper($data['sku']),
            'short_description' => $data['short_description'] ?? null,
            'description' => $data['description'] ?? null,
            'ingredients' => $data['ingredients'] ?? null,
            'price' => $data['price'],
            'sale_price' => ($data['sale_price'] ?? null) !== null && $data['sale_price'] !== '' ? $data['sale_price'] : null,
            'manage_stock' => $request->boolean('manage_stock'),
            'availability' => $data['availability'],
            'status' => $data['status'],
            'is_featured' => $request->boolean('is_featured'),
            'is_sample' => $request->boolean('is_sample'),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
        ];
    }

    /** Creates/updates/deletes variants; stock changes are always recorded as inventory movements. */
    protected function syncVariants(Product $product, array $rows): void
    {
        $keep = [];
        foreach (array_values($rows) as $i => $row) {
            $variant = ! empty($row['id']) ? $product->variants()->whereKey((int) $row['id'])->lockForUpdate()->first() : null;
            $variant ??= new ProductVariant(['product_id' => $product->id, 'stock_quantity' => 0]);
            $variant->fill([
                'name' => $row['name'],
                'sku' => strtoupper($row['sku']),
                'price' => ($row['price'] ?? '') !== '' ? $row['price'] : null,
                'sale_price' => ($row['sale_price'] ?? '') !== '' ? $row['sale_price'] : null,
                'is_active' => ! empty($row['is_active']),
                'sort_order' => ($row['sort_order'] ?? '') !== '' ? (int) $row['sort_order'] : $i,
            ]);
            $variant->product_id = $product->id;
            if (! $variant->exists) {
                $variant->stock_quantity = 0;
            }
            $variant->save();

            $delta = (int) $row['stock_quantity'] - (int) $variant->stock_quantity;
            if ($delta !== 0) {
                $this->orders->adjustStock($product, $variant, $delta, 'manual_adjustment', $variant->wasRecentlyCreated ? 'Product edit (new variant)' : 'Product edit');
            }
            $keep[] = $variant->id;
        }
        $product->variants()->whereNotIn('id', $keep)->get()->each->delete();
    }

    protected function storeImages(Request $request, Product $product): void
    {
        $next = (int) $product->images()->max('sort_order') + ($product->images()->exists() ? 1 : 0);
        foreach ((array) $request->file('images', []) as $file) {
            $product->images()->create([
                'path' => $this->storeUpload($file, 'products'),
                'alt' => $product->name,
                'sort_order' => $next++,
                'is_demo_image' => false, // uploaded by staff = real photo
            ]);
        }
    }
}
