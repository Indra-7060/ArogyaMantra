<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['name', 'location', 'service', 'content', 'rating', 'is_approved', 'is_sample', 'sort_order'];

    /** Genuine reviews the clinic has approved. Sample reviews are never included. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_approved', true)->where('is_sample', false)->orderBy('sort_order')->orderBy('id');
    }

    protected function casts(): array
    {
        return ['is_approved' => 'boolean', 'is_sample' => 'boolean'];
    }
}
