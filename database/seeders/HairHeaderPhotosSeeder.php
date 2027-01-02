<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

/**
 * Gives every hair treatment page its own header photo that matches the treatment, in place of the shared photo of wigs on mannequin
 * heads, and replaces that photo on the home page slide and the main Hair Regain page (one shared block). Photos changed in the admin
 * panel are kept. Safe on the live site.
 */
class HairHeaderPhotosSeeder extends Seeder
{
    /** @var array<string, array{0: string, 1: string, 2: string}> content key => [group, page name, photo] */
    public const PHOTOS = [
        'skinergy.hair_treatments.hero_image' => ['skinergy', 'Skinergy Hair Treatments', 'optimized/header-scalp-check'],
        'service.hair-fall.background_photo' => ['skinergy', 'Hair Fall', 'demo/hair-fall-comb'],
        'service.hair-greying.background_photo' => ['skinergy', 'Hair Greying', 'optimized/header-hair-greying'],
        'service.alopecia-areata-skin-hair.background_photo' => ['skinergy', 'Alopecia Areata', 'demo/hair-trichology-exam'],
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

    public function run(): void
    {
        ContentBlock::where('key', 'hair_regain.hero_image')->where('value', 'images/demo/hair-wig-collection.webp')->first()
            ?->update(['value' => 'images/demo/hair-salon-styling.webp', 'is_demo_image' => true]);

        foreach (self::PHOTOS as $key => [$group, $page, $photo]) {
            ContentBlock::firstOrCreate(['key' => $key], [
                'group' => $group, 'label' => "{$page} page — header photograph", 'type' => 'image', 'value' => "images/{$photo}.webp",
                'is_pending' => false, 'is_demo_image' => true,
                'sort_order' => (int) ContentBlock::where('group', $group)->max('sort_order') + 1,
            ]);
        }
    }
}
