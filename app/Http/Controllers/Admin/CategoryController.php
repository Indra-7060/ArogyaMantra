<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoryController extends AdminController
{
    public function index(Request $request)
    {
        $archived = $request->query('view') === 'archived';

        $categories = ($archived ? ProductCategory::onlyTrashed() : ProductCategory::query())
            ->withCount(['products', 'products as published_products_count' => fn ($q) => $q->where('status', 'published')])
            ->when($request->filled('collection'), fn ($q) => $q->where('collection', $request->query('collection')))
            ->when(array_key_exists((string) $request->query('image'), self::IMAGE_FILTERS), fn ($q) => $this->imageFilter($q, $request->query('image')))
            ->orderBy('collection')->orderBy('sort_order')->orderBy('name')
            ->get();

        $archivedCount = ProductCategory::onlyTrashed()->count();

        return view('admin.categories.index', compact('categories', 'archived', 'archivedCount'));
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new ProductCategory(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $category = new ProductCategory(collect($data)->except('slug')->all());
        $category->slug = $this->uniqueSlug(ProductCategory::class, $data['slug'] ?? null, $data['name']);
        $category->is_active = $request->boolean('is_active');
        $category->image = $request->hasFile('image') ? $this->storeUpload($request->file('image'), 'categories') : null;
        $category->is_demo_image = false;
        $category->save();
        $this->clearSitemap();

        return redirect()->route('admin.categories.index')->with('success', "Category \"{$category->name}\" created.");
    }

    public function edit(ProductCategory $category)
    {
        $category->loadCount('products');

        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, ProductCategory $category)
    {
        $data = $this->validated($request, $category);
        $category->fill(collect($data)->except('slug')->all());
        $category->slug = $this->uniqueSlug(ProductCategory::class, $data['slug'] ?? null, $data['name'], $category->id);
        $category->is_active = $request->boolean('is_active');
        $removed = $request->boolean('remove_image') && ! $request->hasFile('image') && $category->image;
        $category->image = $this->replaceUpload($request->file('image'), $category->image, 'categories', $request->boolean('remove_image'));
        $category->is_demo_image = $this->demoFlag($request, (bool) $category->is_demo_image, $request->hasFile('image'), (bool) $removed);
        $category->save();
        $this->clearSitemap();

        return redirect()->route('admin.categories.index')->with('success', "Category \"{$category->name}\" saved.");
    }

    /** Archive (soft delete). Refused while the category still holds published products. */
    public function destroy(ProductCategory $category)
    {
        $published = $category->products()->where('status', 'published')->count();
        if ($published > 0) {
            return back()->with('error', "\"{$category->name}\" still has {$published} published product(s). Move them to another category or archive them first.");
        }
        $category->delete();
        $this->clearSitemap();

        return redirect()->route('admin.categories.index')->with('success', "Category \"{$category->name}\" archived.");
    }

    public function restore(ProductCategory $category)
    {
        $category->restore();
        $this->clearSitemap();

        return redirect()->route('admin.categories.index')->with('success', "Category \"{$category->name}\" restored.");
    }

    /** Saves sort positions submitted as order[id] = position. */
    public function reorder(Request $request)
    {
        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);
        DB::transaction(function () use ($data) {
            $categories = ProductCategory::whereIn('id', array_keys($data['order']))->get()->keyBy('id');
            foreach ($data['order'] as $id => $position) {
                $categories->get($id)?->update(['sort_order' => (int) $position]);
            }
        });
        $this->clearSitemap();

        return back()->with('success', 'Category order saved.');
    }

    protected function validated(Request $request, ?ProductCategory $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [...self::SLUG_RULES, Rule::unique('product_categories', 'slug')->ignore($category?->id)],
            'collection' => ['required', Rule::in(array_keys(ProductCategory::COLLECTIONS))],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => self::IMAGE_RULES,
            'is_demo_image' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ], ['slug.regex' => 'Slug may only contain lowercase letters, numbers and single dashes.']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        unset($data['image'], $data['is_demo_image']); // handled separately

        return $data;
    }
}
