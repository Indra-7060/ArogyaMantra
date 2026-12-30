<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Makes the home hero slides 2–6 and the About page "Inside the clinic" photos editable under
 * Admin → Website content. Only adds blocks that do not exist yet, so it never overwrites staff edits
 * and is safe to run on the live site.
 */
class EditableSlidesAndPhotosSeeder extends Seeder
{
    /** @var list<array{0: string, 1: string}> */
    public const CLINIC_PHOTOS = [
        ['clinic-entrance', 'Clinic entrance'],
        ['clinic-reception', 'Reception'],
        ['clinic-waiting-area', 'Waiting area'],
        ['clinic-product-shelf', 'Ayurvedic products'],
        ['clinic-therapy-room', 'Therapy room'],
        ['clinic-shirodhara-room', 'Panchakarma therapy room'],
        ['clinic-skinergy-room', 'Skinergy Clinic'],
        ['clinic-hair-regain-station', 'Hair Regain Clinic'],
    ];

    public function run(): void
    {
        $panchakarmaIntro = Str::of((string) content('panchakarma.intro'))->before('. ')->finish('.')->toString();
        $tagline = content('skinergy.tagline', 'The Soundarya Mantra');

        $slides = [
            2 => ['Panchakarma', 'Ayurveda &', 'Panchakarma.', $panchakarmaIntro, 'Treatments → Panchakarma page header photograph'],
            3 => ['Skinergy', 'Skinergy.', $tagline.'.', 'Skin and cosmetology care — pimples, pigmentation, dark circles, skin sagging, hair loss and dandruff.', 'Skinergy → Skinergy page header photograph'],
            4 => ['Hair Regain', 'Natural look.', 'Carefree life.', 'Solutions for hair loss, balding in men and women, alopecia areata and dandruff — wigs, patches, toppers, bonding and extensions, with a natural look.', 'Hair Regain → Hair Regain page header photograph'],
            5 => ['Shop', 'Ayurvedic Products.', 'Prepared by Arogya Mantra.', 'Ayurvedic oils, preparations, skin care and hair care — prepared by Arogya Mantra.', null],
        ];

        $order = 100;
        foreach ($slides as $n => [$name, $line1, $line2, $text, $photoNote]) {
            $prefix = "Hero slide {$n} ({$name})";
            $this->add("home.slide{$n}.title_1", 'home', "{$prefix} — headline, first line", 'text', $line1, $order++);
            $this->add("home.slide{$n}.title_2", 'home', "{$prefix} — headline, second line (gold italic)", 'text', $line2, $order++);
            $this->add("home.slide{$n}.text", 'home', "{$prefix} — text".($photoNote ? ". Photo: {$photoNote}" : ''), 'textarea', $text, $order++);
        }
        $this->add('home.slide5.image', 'home', 'Hero slide 5 (Shop) — background photograph', 'image', 'images/optimized/gift-kit-products.webp', $order++);

        // Added later as the 5th slide, which moved the Shop slide (keys home.slide5.*) to 6th place.
        $prefix = 'Hero slide 5 (Panchabhoutik Chikitsa)';
        $this->add('home.slide_panchabhoutik.title_1', 'home', "{$prefix} — headline, first line", 'text', 'Panchabhoutik', 108);
        $this->add('home.slide_panchabhoutik.title_2', 'home', "{$prefix} — headline, second line (gold italic)", 'text', 'Chikitsa.', 108);
        $this->add('home.slide_panchabhoutik.text', 'home', "{$prefix} — text. Photo: Panchabhoutik Chikitsa page header photograph", 'textarea', 'Treatment based on the five elements — with the minimum dosage of medicine and attention to the root cause.', 108);
        ContentBlock::where('key', 'like', 'home.slide5.%')->where('label', 'like', 'Hero slide 5 (Shop)%')->get()
            ->each(fn (ContentBlock $block) => $block->update(['label' => str_replace('Hero slide 5 (Shop)', 'Hero slide 6 (Shop)', $block->label)]));

        $order = 100;
        foreach (self::CLINIC_PHOTOS as $i => [$file, $caption]) {
            $n = $i + 1;
            $this->add("about.inside.{$n}.image", 'about', "Inside the clinic — photo {$n}", 'image', "images/optimized/{$file}.webp", $order++);
            $this->add("about.inside.{$n}.caption", 'about', "Inside the clinic — photo {$n} caption", 'text', $caption, $order++);
        }
    }

    private function add(string $key, string $group, string $label, string $type, string $value, int $sortOrder): void
    {
        ContentBlock::firstOrCreate(['key' => $key], [
            'group' => $group, 'label' => $label, 'type' => $type, 'value' => $value,
            'is_pending' => false, 'is_demo_image' => false, 'sort_order' => $sortOrder,
        ]);
    }
}
