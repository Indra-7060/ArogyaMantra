<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = ['title', 'category', 'image', 'alt', 'sort_order', 'is_published', 'is_demo_image'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_demo_image' => 'boolean'];
    }

    public const CATEGORIES = ['clinic' => 'Clinic', 'products' => 'Products', 'skinergy' => 'Skinergy', 'hair-regain' => 'Hair Regain', 'events' => 'Events & Hampers'];

    public function getPublicTitleAttribute(): string
    {
        return str($this->title)->chopEnd(' (representative)')->toString();
    }

    public function getPublicAltAttribute(): string
    {
        return str($this->alt ?: $this->title)->chopEnd(' (representative)')->toString();
    }

    public function getUrlAttribute(): ?string
    {
        return media_url($this->image);
    }
}
