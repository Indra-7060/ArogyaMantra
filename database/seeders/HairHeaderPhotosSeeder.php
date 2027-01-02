<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

/**
 * Replaces the shared header photo of wigs on mannequin heads. The Skinergy hair treatments all share one header photo, like the skin
 * treatments; each Hair Regain page has its own, and the home page slide and main Hair Regain page share one block. Photos changed in
 * the admin panel are kept. Safe on the live site.
 */
class HairHeaderPhotosSeeder extends Seeder
{
    /** @var array<string, array{0: string, 1: string, 2: string}> content key => [group, page name, photo] */
    public const PHOTOS = [
        'skinergy.hair_treatments.hero_image' => ['skinergy', 'Skinergy Hair Treatments', 'optimized/header-hair-treatment'],
        'service.hair-loss.background_photo' => ['hair-regain', 'Hair Loss', 'optimized/header-scalp-check'],
        'service.male-pattern-baldness.background_photo' => ['hair-regain', 'Male Pattern Baldness', 'demo/hair-mens-thinning'],
        'service.female-pattern-hair-loss.background_photo' => ['hair-regain', 'Female Pattern Hair Loss', 'demo/hair-long-natural'],
        'service.alopecia-areata-hair-regain-concern.background_photo' => ['hair-regain', 'Alopecia Areata', 'demo/hair-trichology-exam'],
        'service.dandruff.background_photo' => ['hair-regain', 'Dandruff', 'optimized/header-scalp-care'],
        'service.hair-concerns-during-chemotherapy.background_photo' => ['hair-regain', 'Hair Concerns During Chemotherapy', 'optimized/header-hair-support'],
        'service.hair-bonding.background_photo' => ['hair-regain', 'Hair Bonding', 'demo/hair-salon-styling'],
        'service.hair-clipping.background_photo' => ['hair-regain', 'Hair Clipping', 'demo/hair-long-natural'],
        'service.hair-extensions.background_photo' => ['hair-regain', 'Hair Extensions', 'demo/hair-extensions'],
        'service.patches-toppers-for-women.background_photo' => ['hair-regain', 'Patches & Toppers for Women', 'demo/hair-womens-topper'],
        'service.wigs-for-cancer-patients.background_photo' => ['hair-regain', 'Wigs for Cancer Patients', 'demo/hair-headscarf-wellness'],
    ];

    /** @var array<string, string> separate header photos the Skinergy hair treatments used before they shared one */
    public const OLD_SKINERGY_PHOTOS = [
        'service.hair-fall.background_photo' => 'images/demo/hair-fall-comb.webp',
        'service.hair-greying.background_photo' => 'images/optimized/header-hair-greying.webp',
        'service.alopecia-areata-skin-hair.background_photo' => 'images/demo/hair-trichology-exam.webp',
    ];

    public function run(): void
    {
        ContentBlock::where('key', 'hair_regain.hero_image')->where('value', 'images/demo/hair-wig-collection.webp')->first()
            ?->update(['value' => 'images/demo/hair-salon-styling.webp', 'is_demo_image' => true]);

        ContentBlock::where('key', 'skinergy.hair_treatments.hero_image')->where('value', 'images/optimized/header-scalp-check.webp')->first()
            ?->update(['value' => 'images/optimized/header-hair-treatment.webp']);

        foreach (self::OLD_SKINERGY_PHOTOS as $key => $photo) {
            ContentBlock::where('key', $key)->where('value', $photo)->first()?->delete();
        }

        foreach (self::PHOTOS as $key => [$group, $page, $photo]) {
            ContentBlock::firstOrCreate(['key' => $key], [
                'group' => $group, 'label' => "{$page} page — header photograph", 'type' => 'image', 'value' => "images/{$photo}.webp",
                'is_pending' => false, 'is_demo_image' => true,
                'sort_order' => (int) ContentBlock::where('group', $group)->max('sort_order') + 1,
            ]);
        }
    }
}
