<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\ContentBlock;
use App\Models\GalleryItem;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Assigns temporary royalty-free demo photographs (see DUMMY_IMAGE_INVENTORY.md) to records that have
 * no client photograph yet, and flags them with is_demo_image = true so they are labelled on the site
 * and in the admin panel.
 *
 * Safe to re-run: it never replaces a client-provided or staff-uploaded image (is_demo_image = false
 * with a value). Demo files live in storage/app/public/images/demo (create them with
 * `php tools/process-demo-images.php`); a missing file is skipped.
 */
class DemoImageSeeder extends Seeder
{
    /** Service slug => demo image slug (each service gets its own photo where a fitting one exists). Facilities (equipment-based procedures) deliberately get no stock photo. */
    private const SERVICES = [
        // Panchakarma
        'snehan' => 'gallery-herbal-oils', 'abhyanga' => 'panchakarma-abhyanga', 'swedan' => 'therapy-room',
        'shirodhara' => 'panchakarma-shirodhara', 'sarvanga-dhara' => 'panchakarma-pizhichil', 'vaman' => 'panchakarma-vaman-kadha',
        'virechan' => 'panchakarma-virechan-churna', 'basti' => 'herbal-preparation', 'rakta-mokshan' => 'ayurveda-neem-leaves',
        'nasya' => 'panchakarma-nasya',
        // Panchabhoutik Chikitsa
        'digestive-conditions' => 'ayurveda-digestive-spices', 'womens-health-gynaecological' => 'ayurveda-womens-wellness',
        'skin-hair-conditions' => 'ayurveda-aloe-vera',
        // Yoga
        'yoga-for-pcod' => 'yoga-therapy-session', 'yoga-for-menopause' => 'yoga-meditation',
        'face-yoga' => 'yoga-face-yoga', 'yoga-for-weight-loss' => 'yoga-practice',
        // Skinergy — skin & hair
        'skin-rejuvenation' => 'skin-facial-treatment', 'skin-brightening' => 'skin-ubtan-turmeric', 'acne-treatment' => 'skin-acne-care',
        'scar-treatment' => 'skin-consultation', 'skin-ageing' => 'skin-mature-care', 'mole-skin-tag-wart-removal' => 'skin-dermatoscope',
        'hair-fall' => 'hair-fall-comb', 'hair-greying' => 'product-hair-colour-demo',
        'alopecia-areata-skin-hair' => 'hair-scalp-care', 'baldness' => 'hair-mens-thinning',
        // Hair Regain — concerns & services
        'hair-loss' => 'hair-restoration-consult', 'male-pattern-baldness' => 'hair-mens-hairpiece',
        'female-pattern-hair-loss' => 'hair-womens-thinning', 'alopecia-areata-hair-regain-concern' => 'hair-alopecia-solution',
        'dandruff' => 'hair-trichology-exam', 'hair-concerns-during-chemotherapy' => 'hair-headscarf-wellness',
        'hair-bonding' => 'hair-bonding', 'hair-clipping' => 'hair-clip-in', 'hair-extensions' => 'hair-extensions',
        'patches-toppers-for-women' => 'hair-womens-topper', 'wigs-for-cancer-patients' => 'hair-medical-wig',
    ];

    /** Products that have no client photograph. */
    private const PRODUCTS = [
        'arogya-mantra-anti-dandruff-shampoo' => 'product-shampoo-demo',
        'arogya-mantra-hair-colour' => 'product-hair-colour-demo',
        'mens-hair-wig-natural-look' => 'hair-mens-styling',
        'womens-hair-wig-long-natural-hair' => ['hair-long-natural', 'hair-wig-styling-mannequin'],
        'mens-non-surgical-hair-patch' => ['hair-mens-patch', 'hair-mens-hairpiece'],
        'womens-hair-patch' => 'hair-replacement-system',
        'chemotherapy-wig-soft-comfort-cap' => 'hair-medical-wig',
        'alopecia-wig' => 'hair-alopecia-solution',
        'womens-hair-topper' => 'hair-womens-topper',
        'clip-in-hair-extensions' => 'hair-clip-in',
    ];

    private const CATEGORIES = [
        'mens-hair-wigs' => 'hair-mens-styling', 'womens-hair-wigs' => 'hair-long-natural', 'mens-hair-patches' => 'hair-mens-patch',
        'womens-hair-patches' => 'hair-replacement-system', 'chemotherapy-wigs' => 'hair-medical-wig', 'alopecia-wigs' => 'hair-alopecia-solution',
        'hair-toppers' => 'hair-womens-topper', 'hair-extensions' => 'hair-extensions-wefts-closeup',
    ];

    /** [key, group, label, demo slug] — page and section photographs, editable under Admin → Website content. */
    private const CONTENT_IMAGES = [
        ['home.hero.image', 'home', 'Hero — background photograph', 'home-hero'],
        ['home.panchabhoutik.image', 'home', 'Panchabhoutik section — photograph', 'five-elements-nature'],
        ['home.panchakarma.image', 'home', 'Panchakarma highlight — photograph', 'panchakarma-shirodhara'],
        ['home.yoga.image', 'home', 'Yoga highlight — photograph', 'yoga-practice'],
        ['home.skinergy.image', 'home', 'Skinergy section — photograph', 'skin-facial-treatment'],
        ['home.hair_regain.image', 'home', 'Hair Regain section — main photograph', 'hair-natural-wig'],
        ['home.hair_regain.image_2', 'home', 'Hair Regain section — second photograph', 'hair-salon-styling'],
        ['home.contact.image', 'home', 'Contact strip — photograph', 'appointment-calm'],
        ['about.hero_image', 'about', 'About page — header photograph', 'clinic-interior'],
        ['about.image', 'about', 'About page — approach photograph', 'herbal-preparation'],
        ['panchabhoutik.hero_image', 'treatments', 'Panchabhoutik page — header photograph', 'herbal-preparation'],
        ['panchabhoutik.image', 'treatments', 'Panchabhoutik page — Agni section photograph', 'ayurveda-herbs'],
        ['panchakarma.hero_image', 'treatments', 'Panchakarma page — header photograph', 'panchakarma-abhyanga'],
        ['panchakarma.image', 'treatments', 'Panchakarma page — intro photograph', 'therapy-room'],
        ['yoga.hero_image', 'treatments', 'Yoga page — header photograph', 'yoga-meditation'],
        ['yoga.image', 'treatments', 'Yoga page — philosophy photograph', 'yoga-therapy-session'],
        ['skinergy.hero_image', 'skinergy', 'Skinergy page — header photograph', 'skin-facial-treatment'],
        ['skinergy.image', 'skinergy', 'Skinergy page — intro photograph', 'skin-equipment'],
        ['hair_regain.hero_image', 'hair-regain', 'Hair Regain page — header photograph', 'hair-long-natural'],
        ['hair_regain.solution.natural_wigs', 'hair-regain', 'Solution card — Natural hair wigs', 'hair-natural-wig'],
        ['hair_regain.solution.synthetic_wigs', 'hair-regain', 'Solution card — Synthetic hair wigs', 'hair-synthetic-wig'],
        ['hair_regain.solution.mens_patches', 'hair-regain', "Solution card — Men's hair patches", 'hair-mens-patch'],
        ['hair_regain.solution.womens_toppers', 'hair-regain', "Solution card — Women's hair toppers", 'hair-womens-topper'],
        ['hair_regain.solution.extensions', 'hair-regain', 'Solution card — Hair extensions', 'hair-extensions'],
        ['hair_regain.solution.replacement', 'hair-regain', 'Solution card — Hair replacement systems', 'hair-replacement-system'],
        ['hair_regain.solution.bonding', 'hair-regain', 'Solution card — Hair bonding', 'hair-bonding'],
        ['hair_regain.solution.clipping', 'hair-regain', 'Solution card — Hair clipping systems', 'hair-clip-in'],
        ['hair_regain.solution.restoration', 'hair-regain', 'Solution card — Hair restoration services', 'hair-restoration-consult'],
        ['hair_regain.solution.cancer_wigs', 'hair-regain', 'Solution card — Wigs for cancer patients', 'hair-medical-wig'],
        ['hair_regain.solution.alopecia', 'hair-regain', 'Solution card — Alopecia solutions', 'hair-alopecia-solution'],
        ['contact.image', 'contact', 'Contact & appointment pages — photograph', 'appointment-calm'],
    ];

    /** [category, title, demo slug] — added to the gallery (published) as clearly flagged demo items. */
    private const GALLERY = [
        ['clinic', 'Ayurvedic therapy room (representative)', 'therapy-room'],
        ['clinic', 'Calm wellness interior (representative)', 'clinic-interior'],
        ['clinic', 'Herbal oils and flowers (representative)', 'gallery-ayurvedic-spa'],
        ['clinic', 'Herbal oils (representative)', 'gallery-herbal-oils'],
        ['clinic', 'Herbs and spices (representative)', 'ayurveda-herbs'],
        ['clinic', 'Turmeric milk (representative)', 'gallery-herbal-tea'],
        ['skinergy', 'Facial care (representative)', 'skin-facial-treatment'],
        ['skinergy', 'Natural skincare (representative)', 'skin-natural-care'],
        ['hair-regain', 'Wig collection (representative)', 'hair-wig-collection'],
        ['hair-regain', 'Hair styling (representative)', 'hair-salon-styling'],
        ['hair-regain', "Men's hairstyling (representative)", 'hair-mens-styling'],
        ['hair-regain', 'Scalp care (representative)', 'hair-scalp-care'],
    ];

    /** Blog post slug => demo slug, replacing only images that do not match the article topic. */
    private const BLOG = [
        'wigs-and-patches-a-non-surgical-option-for-hair-loss' => ['hair-wig-collection', 'images/optimized/hair-oil-batch.webp'],
    ];

    private array $stats = [];

    public function run(): void
    {
        foreach (self::SERVICES as $slug => $demo) {
            $s = Service::withTrashed()->where('slug', $slug)->first();
            if ($s && ($path = $this->demo($demo)) && $this->replaceable($s->image, $s->is_demo_image)) {
                $s->forceFill(['image' => $path, 'is_demo_image' => true])->save();
                $this->count('services');
            }
        }

        foreach (self::PRODUCTS as $slug => $demos) {
            $p = Product::withTrashed()->where('slug', $slug)->first();
            if (! $p || $p->images()->where('is_demo_image', false)->exists()) {
                continue; // a client/staff photo exists — leave the product alone
            }
            foreach ((array) $demos as $i => $demo) { // first = primary photo, the rest = extra gallery photos
                if (! ($path = $this->demo($demo))) {
                    continue;
                }
                $img = $p->images()->firstOrNew(['path' => $path]);
                if (! $img->exists) {
                    $img->fill(['alt' => $p->name.' — representative demo image', 'sort_order' => $i, 'is_demo_image' => true])->save();
                    $this->count('product images');
                }
            }
        }

        foreach (self::CATEGORIES as $slug => $demo) {
            $c = ProductCategory::withTrashed()->where('slug', $slug)->first();
            if ($c && ($path = $this->demo($demo)) && $this->replaceable($c->image, $c->is_demo_image)) {
                $c->forceFill(['image' => $path, 'is_demo_image' => true])->save();
                $this->count('categories');
            }
        }

        foreach (self::CONTENT_IMAGES as $i => [$key, $group, $label, $demo]) {
            $path = $this->demo($demo);
            $block = ContentBlock::firstOrNew(['key' => $key]);
            if (! $block->exists) {
                $block->fill(['group' => $group, 'label' => $label, 'type' => 'image', 'value' => '', 'is_pending' => true, 'sort_order' => 200 + $i]);
            }
            if ($path && $this->replaceable($block->value, $block->is_demo_image)) {
                $block->value = $path;
                $block->is_demo_image = true;
                $this->count('content images');
            }
            $block->save();
        }

        $sort = (int) GalleryItem::max('sort_order');
        foreach (self::GALLERY as [$category, $title, $demo]) {
            if (! ($path = $this->demo($demo))) {
                continue;
            }
            $item = GalleryItem::firstOrNew(['image' => $path]);
            if (! $item->exists) {
                $item->fill(['title' => $title, 'category' => $category, 'alt' => $title, 'sort_order' => ++$sort, 'is_published' => true, 'is_demo_image' => true])->save();
                $this->count('gallery items');
            }
        }

        foreach (self::BLOG as $slug => [$demo, $mismatched]) {
            $post = BlogPost::withTrashed()->where('slug', $slug)->first();
            if ($post && ($path = $this->demo($demo)) && ($post->featured_image === $mismatched || $this->replaceable($post->featured_image, $post->is_demo_image))) {
                $post->forceFill(['featured_image' => $path, 'is_demo_image' => true])->save();
                $this->count('blog images');
            }
        }

        $summary = collect($this->stats)->map(fn ($n, $k) => "$k: $n")->implode(', ');
        $this->command?->info('Demo images assigned — '.($summary ?: 'nothing to change'));
    }

    private function demo(string $slug): ?string
    {
        $path = "images/demo/{$slug}.webp";

        return Storage::disk('public')->exists($path) ? $path : null;
    }

    /** Empty, or already a demo image (which may be refreshed). Never a client/staff photograph. */
    private function replaceable(?string $current, ?bool $isDemo): bool
    {
        return blank($current) || (bool) $isDemo;
    }

    private function count(string $what): void
    {
        $this->stats[$what] = ($this->stats[$what] ?? 0) + 1;
    }
}
