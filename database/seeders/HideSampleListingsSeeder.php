<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

/**
 * Takes the sample wig, patch and extension listings and the sample blog posts off the website by turning them into
 * drafts. Nothing is deleted: staff can edit and publish them again under Admin → Products and Admin → Blog.
 */
class HideSampleListingsSeeder extends Seeder
{
    public function run(): void
    {
        Product::where('is_sample', true)->where('status', 'published')
            ->whereHas('category', fn ($category) => $category->where('collection', 'wigs-patches'))
            ->update(['status' => 'draft']);

        BlogPost::where('is_sample', true)->where('status', 'published')->update(['status' => 'draft']);

        Cache::forget('sitemap.xml');
    }
}
