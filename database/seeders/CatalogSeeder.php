<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Product catalogue. ALL PRICES AND STOCK FIGURES ARE SAMPLE VALUES (is_sample = true).
 * Product names come from the client's list and from the client's product photographs.
 * Ingredients are entered ONLY where printed on the client's own packaging (Amla Murabba).
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // slug => [name, collection, description]
            'hair-oils' => ['Hair Oils', 'hair-care', 'Ayurvedic hair oils prepared by Arogya Mantra.'],
            'hair-care-products' => ['Hair Care Products', 'hair-care', 'Shampoos, hair colour and everyday hair care.'],
            'skin-care-products' => ['Skin Care Products', 'skin-care', 'Ayurvedic face packs, ubtans and creams.'],
            'ayurvedic-soaps' => ['Ayurvedic Soaps', 'skin-care', 'Handmade natural soaps.'],
            'ayurvedic-health-products' => ['Ayurvedic Health Products', 'ayurvedic', 'Traditional preparations for everyday wellness.'],
            'ayurvedic-preparations' => ['Ayurvedic Preparations', 'ayurvedic', 'Classical medicated oils and preparations.'],
            'mens-hair-wigs' => ["Men's Hair Wigs", 'wigs-patches', 'Natural-looking wigs for men.'],
            'womens-hair-wigs' => ["Women's Hair Wigs", 'wigs-patches', 'Natural-looking wigs for women.'],
            'mens-hair-patches' => ["Men's Hair Patches", 'wigs-patches', 'Non-surgical hair patches for men.'],
            'womens-hair-patches' => ["Women's Hair Patches", 'wigs-patches', 'Hair patches for women.'],
            'chemotherapy-wigs' => ['Chemotherapy Wigs', 'wigs-patches', 'Comfortable wigs for patients undergoing chemotherapy. Consultation recommended.'],
            'alopecia-wigs' => ['Alopecia Wigs', 'wigs-patches', 'Wigs for alopecia. Consultation recommended.'],
            'hair-toppers' => ['Hair Toppers', 'wigs-patches', 'Toppers for thinning hair at the crown or parting.'],
            'hair-extensions' => ['Hair Extensions', 'wigs-patches', 'Extensions for added length and volume.'],
        ];
        $cat = [];
        $i = 0;
        foreach ($categories as $slug => [$name, $collection, $description]) {
            $cat[$slug] = ProductCategory::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'collection' => $collection, 'description' => $description, 'sort_order' => ++$i, 'is_active' => true,
            ]);
        }

        $img = fn (string $slug) => "images/optimized/{$slug}.webp";
        $pending = "\n\nProduct details, usage directions and ingredients will be added once provided by the clinic.";

        $products = [
            [
                'name' => 'Arogya Mantra Abhyanga Oil', 'cat' => 'ayurvedic-preparations', 'sku' => 'AM-ABH-OIL', 'price' => 349, 'stock' => 40, 'featured' => true,
                'short' => 'Abhyanga Tail — a traditional Ayurvedic body massage oil from Dr. Maisekar\'s Arogya Mantra.',
                'desc' => "Abhyanga — massage with medicated oils — is an integral part of Snehan in Ayurveda and is described as very pleasing in itself.\n\nArogya Mantra Abhyanga Tail is prepared for traditional body massage.".$pending,
                'images' => ['abhyanga-tail' => 'Arogya Mantra Abhyanga Tail bottle', 'abhyanga-tail-wood' => 'Abhyanga Tail on a wooden surface', 'abhyanga-oil-classic' => 'Arogya Mantra Abhyanga Oil 100 ml (earlier label)', 'abhyanga-oil-batch' => 'Bottles of Arogya Mantra Abhyanga Oil'],
            ],
            [
                'name' => 'Arogya Mantra Hair Oil (Keshya Tail)', 'cat' => 'hair-oils', 'sku' => 'AM-HAIR-OIL', 'price' => 299, 'stock' => 50, 'featured' => true,
                'short' => 'Keshya Tail — Ayurvedic hair oil from Dr. Maisekar\'s Arogya Mantra.',
                'desc' => 'Arogya Mantra Keshya Tail is our Ayurvedic hair oil for regular hair care.'.$pending,
                'images' => ['keshya-tail' => 'Arogya Mantra Keshya Tail hair oil bottle', 'keshya-tail-box' => 'Keshya Tail hair oil with gift box', 'keshya-tail-wood' => 'Keshya Tail hair oil on a wooden table', 'hair-oil-classic' => 'Arogya Mantra Hair Oil 100 ml (earlier label)', 'hair-oil-batch' => 'Bottles of Arogya Mantra Hair Oil'],
            ],
            [
                'name' => 'Arogya Mantra Natural Handmade Soap', 'cat' => 'ayurvedic-soaps', 'sku' => 'AM-SOAP', 'price' => 149, 'stock' => 80, 'featured' => true,
                'short' => 'Handmade natural soaps by Arogya Mantra, in a range of colours.',
                'desc' => 'Natural handmade soaps by Arogya Mantra.'.$pending,
                'images' => ['natural-soaps-colourful' => 'Colourful Arogya Mantra handmade soaps', 'handmade-soaps' => 'Two Arogya Mantra handmade soaps with labels'],
            ],
            [
                'name' => 'Arogya Mantra Amla Murabba', 'cat' => 'ayurvedic-health-products', 'sku' => 'AM-MURABBA', 'price' => 299, 'stock' => 30, 'featured' => true,
                'short' => 'Traditional Amla Murabba prepared with amla, ginger, crystal sugar, cardamom and clove.',
                'desc' => 'A traditional Ayurvedic preparation of amla (Indian gooseberry).'.$pending,
                'ingredients' => 'Amla, Ginger, Crystal Sugar, Cardamom, Clove (as printed on the product label). Best before 10 months.',
                'images' => ['amla-murabba-jar' => 'Jar of Arogya Mantra Amla Murabba', 'amla-murabba' => 'Arogya Mantra Amla Murabba jar', 'amla-murabba-promo' => 'Arogya Mantra Amla Murabba promotional photograph'],
            ],
            [
                'name' => 'Arogya Mantra Chyawanprash', 'cat' => 'ayurvedic-health-products', 'sku' => 'AM-CHYAWAN', 'price' => 399, 'stock' => 30, 'featured' => true,
                'short' => 'Chyawanprash — a classical Ayurvedic preparation, from Arogya Mantra.',
                'desc' => 'Chyawanprash is a classical Ayurvedic preparation traditionally taken as part of a daily wellness routine.'.$pending,
                'images' => ['chyawanprash' => 'Jar of Arogya Mantra Chyawanprash'],
            ],
            [
                'name' => 'Arogya Mantra Hair Care Shampoo (Shikakai)', 'cat' => 'hair-care-products', 'sku' => 'AM-SHAMPOO', 'price' => 249, 'stock' => 40, 'featured' => true,
                'short' => 'Shikakai shampoo with conditioner from Arogya Mantra.',
                'desc' => 'Arogya Mantra Shikakai Shampoo with conditioner for everyday hair care.'.$pending,
                'images' => ['shikakai-shampoo' => 'Arogya Mantra Shikakai Shampoo bottle'],
            ],
            [
                'name' => 'Arogya Mantra Anti-Dandruff Shampoo', 'cat' => 'hair-care-products', 'sku' => 'AM-AD-SHAMPOO', 'price' => 249, 'stock' => 25,
                'short' => 'Anti-dandruff shampoo from Arogya Mantra.',
                'desc' => 'Arogya Mantra Anti-Dandruff Shampoo.'.$pending, 'images' => [],
            ],
            [
                'name' => 'Arogya Mantra Hair Colour', 'cat' => 'hair-care-products', 'sku' => 'AM-HAIR-COLOUR', 'price' => 299, 'stock' => 25,
                'short' => 'Hair colour from Arogya Mantra.',
                'desc' => 'Arogya Mantra Hair Colour.'.$pending, 'images' => [],
            ],
            [
                'name' => 'Sugandhi Utane (Ayurvedic Ubtan)', 'cat' => 'skin-care-products', 'sku' => 'AM-UTANE', 'price' => 199, 'stock' => 30,
                'short' => 'Ayurvedic Sugandhi Utane — a traditional fragrant bathing powder.',
                'desc' => 'A traditional Ayurvedic ubtan (utane) from Arogya Mantra.'.$pending,
                'images' => ['sugandhi-utane' => 'Pouch of Arogya Mantra Ayurvedic Sugandhi Utane'],
            ],
            [
                'name' => 'Chandan Facepack (Ayurvedic Cream)', 'cat' => 'skin-care-products', 'sku' => 'AM-CHANDAN', 'price' => 249, 'stock' => 30,
                'short' => 'Chandan (sandalwood) face pack — Arogya Mantra Ayurvedic cream.',
                'desc' => 'Arogya Mantra Chandan Facepack.'.$pending,
                'images' => ['chandan-facepack' => 'Jar of Arogya Mantra Chandan Facepack', 'chandan-facepack-top' => 'Top view of Chandan Facepack lid'],
            ],
            [
                'name' => 'Kumkumadi Ayurvedic Cream', 'cat' => 'skin-care-products', 'sku' => 'AM-KUMKUMADI', 'price' => 349, 'stock' => 30,
                'short' => 'Kumkumadi Ayurvedic cream from Arogya Mantra.',
                'desc' => 'Arogya Mantra Kumkumadi Ayurvedic Cream.'.$pending,
                'images' => ['kumkumadi-cream' => 'Tube of Arogya Mantra Kumkumadi Ayurvedic Cream'],
            ],
            [
                'name' => 'Ubtan Powder — Shubh Dipavali Edition', 'cat' => 'skin-care-products', 'sku' => 'AM-UBTAN', 'price' => 149, 'stock' => 20,
                'short' => 'Authentic traditional ubtan — festive edition by Rasavaidya × Arogya Mantra.',
                'desc' => 'Authentic traditional ubtan powder, festive Shubh Dipavali edition.'.$pending,
                'images' => ['ubtan-powder' => 'Arogya Mantra Ubtan Powder pouch', 'ubtan-powder-2' => 'Ubtan Powder Shubh Dipavali pouch'],
            ],
        ];

        $wigNote = "\n\nThis is a SAMPLE catalogue entry. Final styles, materials, sizes and prices will be provided by Hair Regain Clinic. Fitting, customisation and aftercare guidance are provided at the clinic.";
        $wigs = [
            ['name' => "Men's Hair Wig — Natural Look", 'cat' => 'mens-hair-wigs', 'sku' => 'HR-MW-01', 'price' => 12000, 'variants' => ['Natural Black', 'Dark Brown']],
            ['name' => "Women's Hair Wig — Long Natural Hair", 'cat' => 'womens-hair-wigs', 'sku' => 'HR-WW-01', 'price' => 15000, 'variants' => ['Natural Black', 'Dark Brown']],
            ['name' => "Men's Non-Surgical Hair Patch", 'cat' => 'mens-hair-patches', 'sku' => 'HR-MP-01', 'price' => 8500, 'variants' => ['Natural Black', 'Dark Brown']],
            ['name' => "Women's Hair Patch", 'cat' => 'womens-hair-patches', 'sku' => 'HR-WP-01', 'price' => 7500, 'variants' => ['Natural Black', 'Dark Brown']],
            ['name' => 'Chemotherapy Wig — Soft Comfort Cap', 'cat' => 'chemotherapy-wigs', 'sku' => 'HR-CW-01', 'price' => 9000, 'on_request' => true],
            ['name' => 'Alopecia Wig', 'cat' => 'alopecia-wigs', 'sku' => 'HR-AW-01', 'price' => 10000, 'on_request' => true],
            ['name' => "Women's Hair Topper", 'cat' => 'hair-toppers', 'sku' => 'HR-HT-01', 'price' => 6500, 'variants' => ['Natural Black', 'Dark Brown']],
            ['name' => 'Clip-in Hair Extensions', 'cat' => 'hair-extensions', 'sku' => 'HR-HE-01', 'price' => 4500, 'variants' => ['16 inch', '20 inch']],
        ];
        foreach ($wigs as $w) {
            $products[] = $w + [
                'stock' => 5,
                'short' => 'Sample listing — '.Str::lower($cat[$w['cat']]->name).' from Hair Regain Clinic. Wigs can be natural or synthetic hair on a cotton or synthetic base.',
                'desc' => 'Wigs and patches are made of natural or synthetic hair, and the base can be cotton or a synthetic material. Hair colour and texture come in varying forms — soft silky, wavy and different shades. Our hair experts examine, counsel and suggest the best option to give you a natural look.'.$wigNote,
                'images' => [],
            ];
        }

        foreach ($products as $sort => $p) {
            $product = Product::updateOrCreate(['sku' => $p['sku']], [
                'product_category_id' => $cat[$p['cat']]->id,
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'short_description' => $p['short'],
                'description' => $p['desc'],
                'ingredients' => $p['ingredients'] ?? null,
                'price' => $p['price'],
                'sale_price' => null,
                'stock_quantity' => empty($p['variants']) ? $p['stock'] : 0,
                'manage_stock' => true,
                'availability' => ! empty($p['on_request']) ? 'on_request' : 'in_stock',
                'status' => 'published',
                'is_featured' => $p['featured'] ?? false,
                'is_sample' => true,
                'sort_order' => $sort,
                'meta_title' => $p['name']." | Dr. Maisekar's Arogya Mantra",
                'meta_description' => $p['short'],
            ]);
            $product->images()->delete();
            $k = 0;
            foreach ($p['images'] as $slug => $alt) {
                $product->images()->create(['path' => $img($slug), 'alt' => $alt, 'sort_order' => $k++]);
            }
            foreach ($p['variants'] ?? [] as $vi => $vName) {
                $product->variants()->updateOrCreate(['sku' => $p['sku'].'-'.Str::upper(Str::slug($vName))], [
                    'name' => $vName, 'stock_quantity' => $p['stock'], 'is_active' => true, 'sort_order' => $vi,
                ]);
            }
        }

        Coupon::updateOrCreate(['code' => 'WELCOME10'], [
            'type' => 'percent', 'value' => 10, 'min_subtotal' => 500, 'is_active' => true, 'is_sample' => true,
        ]);
    }
}
