<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    public const STATUSES = ['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'];

    public const AVAILABILITY = ['in_stock' => 'In stock', 'out_of_stock' => 'Out of stock', 'on_request' => 'Available on request'];

    protected $fillable = [
        'product_category_id', 'name', 'slug', 'sku', 'short_description', 'description', 'ingredients', 'specifications',
        'price', 'sale_price', 'stock_quantity', 'manage_stock', 'availability', 'status', 'is_featured', 'is_sample',
        'sort_order', 'meta_title', 'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'specifications' => 'array',
            'manage_stock' => 'boolean',
            'is_featured' => 'boolean',
            'is_sample' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id')->withTrashed();
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order');
    }

    public function activeVariants(): HasMany
    {
        return $this->variants()->where('is_active', true);
    }

    /** Treatments this product is shown with (Treatments, Skinergy and Hair Regain pages). */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class);
    }

    /**
     * Published products linked to a published treatment in the given section(s) or with the given slug(s).
     *
     * @param  array{sections?: array<int, string>, slugs?: array<int, string>}  $treatments
     */
    public function scopeForTreatments(Builder $q, array $treatments): Builder
    {
        return $q->published()
            ->whereHas('services', fn ($s) => $s->where('is_published', true)
                ->where(fn ($w) => $w->when($treatments['sections'] ?? [], fn ($x, $v) => $x->orWhereIn('section', $v))
                    ->when($treatments['slugs'] ?? [], fn ($x, $v) => $x->orWhereIn('slug', $v))))
            ->with(['images', 'category', 'activeVariants'])
            ->orderBy('sort_order');
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class)->latest();
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published')
            ->whereHas('category', fn ($c) => $c->where('is_active', true)->whereNull('deleted_at'));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getEffectivePriceAttribute(): float
    {
        return (float) ($this->sale_price !== null && $this->sale_price > 0 && $this->sale_price < $this->price ? $this->sale_price : $this->price);
    }

    public function getIsOnSaleAttribute(): bool
    {
        return $this->sale_price !== null && $this->sale_price > 0 && $this->sale_price < $this->price;
    }

    public function getPrimaryImageUrlAttribute(): ?string
    {
        $img = $this->relationLoaded('images') ? $this->images->first() : $this->images()->first();

        return $img ? media_url($img->path) : null;
    }

    public function getPrimaryImageAltAttribute(): string
    {
        $img = $this->relationLoaded('images') ? $this->images->first() : $this->images()->first();

        return $img?->alt ?: $this->name;
    }

    /** Can this product (optionally a variant) be bought in the given quantity right now? */
    public function canPurchase(int $qty = 1, ?ProductVariant $variant = null): bool
    {
        if ($this->status !== 'published' || $this->availability === 'out_of_stock') {
            return false;
        }
        if ($variant) {
            return $variant->is_active && (! $this->manage_stock || $variant->stock_quantity >= $qty);
        }

        return ! $this->manage_stock || $this->stock_quantity >= $qty;
    }

    public function availableStock(?ProductVariant $variant = null): ?int
    {
        if (! $this->manage_stock) {
            return null;
        }

        return $variant ? $variant->stock_quantity : $this->stock_quantity;
    }

    public function getIsInStockAttribute(): bool
    {
        if ($this->availability === 'out_of_stock') {
            return false;
        }
        if (! $this->manage_stock) {
            return true;
        }
        if ($this->relationLoaded('activeVariants') ? $this->activeVariants->isNotEmpty() : $this->activeVariants()->exists()) {
            return $this->activeVariants->sum('stock_quantity') > 0;
        }

        return $this->stock_quantity > 0;
    }
}
