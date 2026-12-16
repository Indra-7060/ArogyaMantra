<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['placement', 'title', 'subtitle', 'image', 'is_demo_image', 'button_text', 'button_link', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'is_demo_image' => 'boolean'];
    }

    public function getImageUrlAttribute(): ?string
    {
        return media_url($this->image);
    }
}
