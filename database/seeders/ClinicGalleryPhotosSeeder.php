<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

/**
 * Adds the client's 8 clinic photographs (also shown on the About page) to the gallery's Clinic tab,
 * ahead of the representative stock photos. Only adds missing items, so it never overwrites staff edits.
 */
class ClinicGalleryPhotosSeeder extends Seeder
{
    public function run(): void
    {
        $firstClinicPosition = (int) (GalleryItem::where('category', 'clinic')->min('sort_order') ?? 0);

        foreach (EditableSlidesAndPhotosSeeder::CLINIC_PHOTOS as [$file, $caption]) {
            GalleryItem::firstOrCreate(['image' => "images/optimized/{$file}.webp"], [
                'title' => $caption,
                'category' => 'clinic',
                'alt' => "{$caption} at Dr. Maisekar's Arogya Mantra, Hadapsar",
                'sort_order' => $firstClinicPosition,
                'is_published' => true,
                'is_demo_image' => false,
            ]);
        }
    }
}
