<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Gives each place on the Skinergy, Panchakarma and Hair Regain pages its own photo. A photo is changed only while the item
 * still shows the photo named here, so staff uploads are never replaced and the seeder is safe on the live site.
 */
class DistinctPagePhotosSeeder extends Seeder
{
    /** @var array<string, array{0: string, 1: string}> content key => [repeated photo, new photo] */
    public const CONTENT = [
        'panchakarma.hero_image' => ['demo/panchakarma-abhyanga', 'demo/panchakarma-shirodhara'],
        'panchakarma.image' => ['optimized/clinic-therapy-room', 'optimized/clinic-waiting-area'],
        'hair_regain.hero_image' => ['demo/hair-long-natural', 'demo/hair-wig-collection'],
        'hair_regain.solution.mens_patches' => ['demo/hair-mens-patch', 'demo/hair-mens-thinning'],
        'hair_regain.solution.replacement' => ['demo/hair-replacement-system', 'demo/hair-salon-styling'],
        'hair_regain.solution.cancer_wigs' => ['demo/hair-medical-wig', 'demo/hair-headscarf-wellness'],
    ];

    /** @var array<string, array{0: string, 1: string}> service slug => [repeated photo, new photo] */
    public const SERVICES = [
        'skin-rejuvenation' => ['optimized/chandan-facepack', 'demo/skin-natural-care'],
        'skin-brightening' => ['optimized/sugandhi-utane', 'demo/skin-ubtan-turmeric'],
        'hair-greying' => ['demo/product-hair-colour-demo', 'optimized/hair-oil-classic'],
        'male-pattern-baldness' => ['demo/hair-mens-hairpiece', 'demo/hair-mens-thinning'],
        'alopecia-areata-hair-regain-concern' => ['demo/hair-alopecia-solution', 'demo/hair-scalp-care'],
        'hair-extensions' => ['demo/hair-extensions', 'demo/hair-extensions-wefts-closeup'],
        'patches-toppers-for-women' => ['demo/hair-womens-topper', 'demo/hair-womens-thinning'],
        'wigs-for-cancer-patients' => ['demo/hair-medical-wig', 'demo/hair-headscarf-wellness'],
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
