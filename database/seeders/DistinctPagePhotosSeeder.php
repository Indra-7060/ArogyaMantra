<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Gives each place on the Skinergy and Panchakarma pages its own photo. A photo is changed only while the item
 * still shows the photo named here, so staff uploads are never replaced and the seeder is safe on the live site.
 */
class DistinctPagePhotosSeeder extends Seeder
{
    /** @var array<string, array{0: string, 1: string}> content key => [repeated photo, new photo] */
    public const CONTENT = [
        'panchakarma.hero_image' => ['demo/panchakarma-abhyanga', 'demo/panchakarma-shirodhara'],
        'panchakarma.image' => ['optimized/clinic-therapy-room', 'optimized/clinic-waiting-area'],
    ];

    /** @var array<string, array{0: string, 1: string}> service slug => [repeated photo, new photo] */
    public const SERVICES = [
        'skin-rejuvenation' => ['optimized/chandan-facepack', 'demo/skin-natural-care'],
        'skin-brightening' => ['optimized/sugandhi-utane', 'demo/skin-ubtan-turmeric'],
        'hair-greying' => ['demo/product-hair-colour-demo', 'optimized/hair-oil-classic'],
    ];

    public function run(): void
    {
        foreach (self::CONTENT as $key => [$repeated, $new]) {
            ContentBlock::where('key', $key)->where('value', "images/{$repeated}.webp")->first()
                ?->update(['value' => "images/{$new}.webp", 'is_demo_image' => str_starts_with($new, 'demo/')]);
        }

        foreach (self::SERVICES as $slug => [$repeated, $new]) {
            Service::where('slug', $slug)->where('image', "images/{$repeated}.webp")->first()
                ?->forceFill(['image' => "images/{$new}.webp", 'is_demo_image' => str_starts_with($new, 'demo/')])->save();
        }
    }
}
