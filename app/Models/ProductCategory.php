<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductCategory extends Model
{
    use SoftDeletes;

    public const COLLECTIONS = [
        'ayurvedic' => 'Ayurvedic Products',
        'hair-care' => 'Hair Care',
        'skin-care' => 'Skin Care',
        'wigs-patches' => 'Hair Wigs & Patches',
    ];

    protected $fillable = ['name', 'slug', 'collection', 'description', 'image', 'is_demo_image', 'sort_order', 'is_active', 'meta_title', 'meta_description'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'is_demo_image' => 'boolean'];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function publishedProducts(): HasMany
    {
        return $this->products()->published();
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('name');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        return media_url($this->image);
    }
}
