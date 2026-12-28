<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\ContentBlock;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Gives each place on the home, treatment, Skinergy and Hair Regain pages its own photo. A photo is changed only while the item
 * still shows the photo named here, so staff uploads are never replaced and the seeder is safe on the live site.
 */
class DistinctPagePhotosSeeder extends Seeder
{
    /** @var array<string, array{0: string, 1: string}> content key => [repeated photo, new photo] */
    public const CONTENT = [
        'panchakarma.hero_image' => ['demo/panchakarma-abhyanga', 'demo/panchakarma-shirodhara'],
        'panchakarma.image' => ['optimized/clinic-therapy-room', 'optimized/clinic-waiting-area'],
        'home.yoga.image' => ['demo/yoga-meditation', 'demo/yoga-therapy-session'],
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
        'yoga-for-pcod' => ['demo/yoga-therapy-session', 'demo/yoga-pcod'],
        'yoga-for-menopause' => ['demo/yoga-meditation', 'demo/yoga-menopause'],
        'male-pattern-baldness' => ['demo/hair-mens-hairpiece', 'demo/hair-mens-thinning'],
        'alopecia-areata-hair-regain-concern' => ['demo/hair-alopecia-solution', 'demo/hair-scalp-care'],
        'hair-extensions' => ['demo/hair-extensions', 'demo/hair-extensions-wefts-closeup'],
        'patches-toppers-for-women' => ['demo/hair-womens-topper', 'demo/hair-womens-thinning'],
        'wigs-for-cancer-patients' => ['demo/hair-medical-wig', 'demo/hair-headscarf-wellness'],
    ];

    /** @var array<string, array{0: string, 1: string}> blog post slug => [repeated photo, new photo] */
    public const POSTS = [
        'understanding-panchakarma-snehan-swedan-and-the-cleansing-therapies' => ['optimized/abhyanga-tail-wood', 'optimized/abhyanga-oil-classic'],
        'agni-why-digestion-is-at-the-heart-of-panchabhoutik-chikitsa' => ['optimized/chyawanprash', 'demo/ayurveda-digestive-spices'],
        'wigs-and-patches-a-non-surgical-option-for-hair-loss' => ['optimized/clinic-hair-regain-station', 'demo/hair-mens-patch'],
    ];

    /** @var array<string, array{0: string, 1: string}> content key => [label, photo] for the home page speciality cards, which used to repeat the slideshow */
    public const SPECIALITY_PHOTOS = [
        'home.speciality.panchakarma.image' => ['Specialities — Ayurveda & Panchakarma photo', 'demo/panchakarma-abhyanga'],
        'home.speciality.hair_regain.image' => ['Specialities — Hair Regain photo', 'demo/hair-wig-styling-mannequin'],
    ];

    public function run(): void
    {
        $order = (int) ContentBlock::where('group', 'home')->max('sort_order');
        foreach (self::SPECIALITY_PHOTOS as $key => [$label, $photo]) {
            ContentBlock::firstOrCreate(['key' => $key], [
                'group' => 'home', 'label' => $label, 'type' => 'image', 'value' => "images/{$photo}.webp",
                'is_pending' => false, 'is_demo_image' => true, 'sort_order' => ++$order,
            ]);
        }

        foreach (self::POSTS as $slug => [$repeated, $new]) {
            BlogPost::where('slug', $slug)->where('featured_image', "images/{$repeated}.webp")->first()
                ?->forceFill(['featured_image' => "images/{$new}.webp", 'is_demo_image' => str_starts_with($new, 'demo/')])->save();
        }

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
