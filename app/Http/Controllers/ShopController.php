<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        return $this->listing($request, null, null);
    }

    public function collection(Request $request, string $collection)
    {
        abort_unless(array_key_exists($collection, ProductCategory::COLLECTIONS), 404);

        return $this->listing($request, $collection, null);
    }

    public function category(Request $request, ProductCategory $category)
    {
        abort_unless($category->is_active, 404);

        return $this->listing($request, $category->collection, $category);
    }

    protected function listing(Request $request, ?string $collection, ?ProductCategory $category)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'in:featured,newest,price_asc,price_desc,name'],
            'min' => ['nullable', 'numeric', 'min:0'],
            'max' => ['nullable', 'numeric', 'min:0'],
        ]);

        $query = Product::published()->with(['images', 'category', 'activeVariants']);
        if ($category) {
            $query->where('product_category_id', $category->id);
        } elseif ($collection) {
            $query->whereHas('category', fn ($q) => $q->where('collection', $collection));
        }
        if ($term = trim((string) $request->input('q'))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")
                ->orWhere('short_description', 'like', "%{$term}%")
                ->orWhere('sku', 'like', "%{$term}%")
                ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$term}%")));
        }
        $priceExpr = 'COALESCE(NULLIF(sale_price, 0), price)';
        if ($request->filled('min')) {
            $query->whereRaw("{$priceExpr} >= ?", [(float) $request->min]);
        }
        if ($request->filled('max')) {
            $query->whereRaw("{$priceExpr} <= ?", [(float) $request->max]);
        }
        match ($request->input('sort', 'featured')) {
            'newest' => $query->latest(),
            'price_asc' => $query->orderByRaw("{$priceExpr} asc"),
            'price_desc' => $query->orderByRaw("{$priceExpr} desc"),
            'name' => $query->orderBy('name'),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order'),
        };

        $categories = ProductCategory::active()
            ->when($collection, fn ($q) => $q->where('collection', $collection))
            ->withCount(['products as published_count' => fn ($q) => $q->where('status', 'published')])->get()
            // Categories without products are left out, except the one being viewed.
            ->filter(fn (ProductCategory $c): bool => $c->published_count > 0 || $c->id === $category?->id);

        return view('shop.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => $categories,
            'collection' => $collection,
            'collections' => ProductCategory::collectionsInShop(),
            'category' => $category,
            'banner' => (! $collection && ! $category) ? Banner::where('placement', 'shop-top')->where('is_active', true)->first() : null,
            'title' => $category?->name ?? ($collection ? ProductCategory::COLLECTIONS[$collection] : 'Shop All Products'),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->status === 'published' && $product->category && $product->category->is_active && ! $product->category->trashed(), 404);
        $product->load(['images', 'category', 'activeVariants']);
        $related = Product::published()->where('product_category_id', $product->product_category_id)->whereKeyNot($product->id)
            ->with(['images', 'category', 'activeVariants'])->take(4)->get();
        if ($related->count() < 4) {
            $related = $related->merge(Product::published()->whereKeyNot($product->id)->whereNotIn('id', $related->pluck('id'))
                ->whereHas('category', fn ($q) => $q->where('collection', $product->category->collection))
                ->with(['images', 'category', 'activeVariants'])->take(4 - $related->count())->get());
        }
        $inWishlist = auth()->check() && auth()->user()->wishlistItems()->where('product_id', $product->id)->exists();

        return view('shop.show', compact('product', 'related', 'inWishlist'));
    }
}
