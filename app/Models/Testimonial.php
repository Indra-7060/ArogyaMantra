<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['name', 'location', 'service', 'content', 'rating', 'is_approved', 'is_sample', 'sort_order'];

    protected function casts(): array
    {
        return ['is_approved' => 'boolean', 'is_sample' => 'boolean'];
    }
}
