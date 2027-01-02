<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Photographs that show the topic they stand for (31 December 2026): the client's own choices for four skin treatments and
 * better matching stock photos elsewhere. A photo is changed only while the item still shows the old photo named here, so a
 * photo that staff uploaded is kept and the seeder is safe on the live site.
 */
class RelevantPhotosSeeder extends Seeder
{
    /** @var array<string, array{0: string, 1: string}> service slug => [old photo, new photo] */
    public const SERVICES = [
        'skin-rejuvenation' => ['demo/skin-natural-care', 'optimized/skin-rejuvenation'],
        'skin-brightening' => ['demo/skin-ubtan-turmeric', 'optimized/skin-brightening'],
        'acne-treatment' => ['demo/skin-acne-care', 'optimized/acne-treatment'],
        'mole-skin-tag-wart-removal' => ['demo/skin-dermatoscope', 'optimized/mole-skin-tag-wart-removal'],
        'hair-greying' => ['optimized/hair-oil-classic', 'demo/hair-greying-man'],
        'baldness' => ['demo/hair-mens-thinning', 'optimized/male-pattern-hair-loss'],
        'hair-loss' => ['optimized/clinic-hair-regain-station', 'demo/hair-fall-comb'],
        'male-pattern-baldness' => ['demo/hair-mens-thinning', 'demo/hair-loss-man-strands'],
        'patches-toppers-for-women' => ['demo/hair-womens-thinning', 'demo/hair-replacement-system'],
        'wigs-for-cancer-patients' => ['demo/hair-headscarf-wellness', 'demo/hair-medical-wig'],
        'basti' => ['demo/herbal-preparation', 'demo/therapy-room'],
    ];

    /** @var array<string, array{0: string, 1: string}> content key => [old photo, new photo] */
    public const CONTENT = [
        'hair_regain.solution.mens_patches' => ['demo/hair-mens-thinning', 'demo/hair-mens-patch'],
        'hair_regain.solution.replacement' => ['demo/hair-salon-styling', 'demo/hair-replacement-system'],
        'program.womens-health.image' => ['demo/ayurveda-womens-wellness', 'demo/program-menopause-support'],
        'program.weight-loss.image' => ['demo/yoga-practice', 'demo/program-weight-loss-diet'],
    ];

    public function run(): void
    {
        foreach (self::SERVICES as $slug => [$old, $new]) {
            Service::where('slug', $slug)->where('image', "images/{$old}.webp")->first()
                ?->forceFill(['image' => "images/{$new}.webp", 'is_demo_image' => str_starts_with($new, 'demo/')])->save();
        }

        foreach (self::CONTENT as $key => [$old, $new]) {
            ContentBlock::where('key', $key)->where('value', "images/{$old}.webp")->first()
                ?->update(['value' => "images/{$new}.webp", 'is_demo_image' => str_starts_with($new, 'demo/')]);
        }
    }
}
