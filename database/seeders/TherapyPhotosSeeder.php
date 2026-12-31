<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Photographs the client chose for Nasya and Rakta Mokshan (31 December 2026). They replace the temporary demo photos only,
 * so a photo that staff uploaded later is kept. The files live in storage/app/public/images/optimized.
 */
class TherapyPhotosSeeder extends Seeder
{
    /** @var array<string, string> service slug => image path */
    public const PHOTOS = [
        'nasya' => 'images/optimized/nasya-therapy.webp',
        'rakta-mokshan' => 'images/optimized/rakta-mokshan-therapy.webp',
    ];

    public function run(): void
    {
        foreach (self::PHOTOS as $slug => $path) {
            $service = Service::where('slug', $slug)->first();
            if ($service && (blank($service->image) || $service->is_demo_image)) {
                $service->update(['image' => $path, 'is_demo_image' => false]);
            }
        }
    }
}
