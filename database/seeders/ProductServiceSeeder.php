<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Starting links between shop products and the treatments they belong to. Products then appear on those
 * treatment pages and on the matching Treatments / Skinergy / Hair Regain section pages.
 *
 * Only adds missing links (never removes), so changes made in Admin → Products are kept if this runs again.
 * Run on its own with: php artisan db:seed --class=ProductServiceSeeder
 */
class ProductServiceSeeder extends Seeder
{
    /** @var array<string, array<int, string>> product slug => service slugs */
    public const LINKS = [
        // Ayurvedic preparations
        'arogya-mantra-abhyanga-oil' => ['abhyanga', 'snehan', 'swedan', 'panchakarma-treatments'],
        'arogya-mantra-chyawanprash' => ['panchakarma-treatments'],
        'arogya-mantra-amla-murabba' => ['digestive-conditions'],

        // Hair care
        'arogya-mantra-hair-oil-keshya-tail' => ['hair-fall', 'hair-loss', 'skin-hair-conditions'],
        'arogya-mantra-hair-care-shampoo-shikakai' => ['hair-fall', 'hair-loss', 'skin-hair-conditions'],
        'arogya-mantra-anti-dandruff-shampoo' => ['dandruff'],
        'arogya-mantra-hair-colour' => ['hair-greying'],

        // Skin care
        'arogya-mantra-natural-handmade-soap' => ['skin-hair-conditions'],
        'sugandhi-utane-ayurvedic-ubtan' => ['skin-brightening', 'skin-rejuvenation'],
        'ubtan-powder-shubh-dipavali-edition' => ['skin-brightening', 'skin-rejuvenation'],
        'chandan-facepack-ayurvedic-cream' => ['skin-brightening', 'acne-treatment'],
        'kumkumadi-ayurvedic-cream' => ['skin-brightening', 'skin-ageing'],

        // Hair Regain — wigs, patches, toppers, extensions
        'mens-hair-wig-natural-look' => ['male-pattern-baldness', 'baldness', 'hair-loss'],
        'womens-hair-wig-long-natural-hair' => ['female-pattern-hair-loss', 'hair-loss'],
        'mens-non-surgical-hair-patch' => ['male-pattern-baldness', 'baldness', 'hair-bonding', 'hair-clipping'],
        'womens-hair-patch' => ['female-pattern-hair-loss', 'patches-toppers-for-women'],
        'womens-hair-topper' => ['female-pattern-hair-loss', 'patches-toppers-for-women'],
        'chemotherapy-wig-soft-comfort-cap' => ['hair-concerns-during-chemotherapy', 'wigs-for-cancer-patients'],
        'alopecia-wig' => ['alopecia-areata-hair-regain-concern', 'alopecia-areata-skin-hair'],
        'clip-in-hair-extensions' => ['hair-extensions'],
    ];

    public function run(): void
    {
        $services = Service::whereIn('slug', collect(self::LINKS)->flatten()->unique())->pluck('id', 'slug');

        foreach (self::LINKS as $productSlug => $serviceSlugs) {
            Product::where('slug', $productSlug)->first()
                ?->services()->syncWithoutDetaching($services->only($serviceSlugs)->values()->all());
        }
    }
}
