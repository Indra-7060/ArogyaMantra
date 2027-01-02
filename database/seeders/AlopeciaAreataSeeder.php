<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Client request of 2 January 2027: a photo and a paragraph on alopecia areata (Indralupta in Ayurveda), and "Hair analysis"
 * instead of "Skin analysis" in the visit steps of the Skinergy hair treatments. Only the earlier text and photo are
 * replaced, so staff edits are kept.
 */
class AlopeciaAreataSeeder extends Seeder
{
    public const TEXT = <<<'TEXT'
        Alopecia areata is a condition in which hair falls out in small, round patches. It is most often seen on the scalp, but it can also affect the beard, eyebrows and other areas. The skin in the patch usually looks smooth. It is not contagious, and it can affect men, women and children. The hair may grow back, but new patches can also appear.

        ## Indralupta in Ayurveda

        In Ayurveda, alopecia areata is compared with Indralupta. According to the classical texts, aggravated Pitta along with Vata reaches the roots of the hair and makes the hair fall. Kapha along with Rakta (blood) then blocks the hair roots, so new hair does not grow in that place.

        ## Reasons for alopecia areata

        Alopecia areata happens when the body's own defence system attacks the hair roots by mistake. The exact cause is not known. Family history, thyroid problems and other autoimmune conditions can increase the chance of having it, and stress may play a part in some people. The doctor takes a detailed history and examines the hair and scalp before suggesting a treatment.
        TEXT;

    public const PHOTO = 'images/optimized/alopecia-areata.webp';

    /** @var array<string, string> service slug => first sentence of the earlier text */
    private const PAGES = [
        'alopecia-areata-skin-hair' => 'Alopecia Areata is one of the treatments offered at Skinergy Clinic.',
        'alopecia-areata-hair-regain-concern' => 'Patients with certain types of alopecia are advised on wig fitting, a non-surgical method of treatment.',
    ];

    /** @var array<string, string> the steps that differ from the Skinergy skin steps */
    private const HAIR_STEPS = [
        'step.2.title' => 'Hair analysis',
        'step.2.text' => 'A hair analysis is done.',
    ];

    public function run(): void
    {
        foreach (self::PAGES as $slug => $firstSentence) {
            $service = Service::where('slug', $slug)->first();
            if ($service && str_starts_with($service->description, $firstSentence)) {
                $rest = $slug === 'alopecia-areata-hair-regain-concern' ? $service->description : trim(substr($service->description, strlen($firstSentence)));
                $heading = $slug === 'alopecia-areata-hair-regain-concern' ? "## Wigs for alopecia\n\n" : '';
                $service->update([
                    'description' => trim(self::TEXT."\n\n".$heading.$rest),
                    'meta_description' => 'Alopecia areata (Indralupta in Ayurveda): what it is, its reasons and care at Dr. Maisekar\'s Arogya Mantra, Hadapsar, Pune.',
                ]);
            }
            if ($service?->image === 'images/demo/hair-scalp-care.webp') {
                $service->update(['image' => self::PHOTO, 'is_demo_image' => false]);
            }
        }

        // The hair treatments get their own copy of the Skinergy steps, editable under Admin → Website content.
        foreach (ContentBlock::where('key', 'like', 'skinergy.step.%')->orderBy('sort_order')->get() as $block) {
            $step = substr($block->key, strlen('skinergy.'));
            ContentBlock::firstOrCreate(['key' => "skinergy_hair.{$step}"], [
                'group' => 'skinergy', 'label' => str_replace('Skinergy sub-pages', 'Skinergy hair treatments', $block->label),
                'type' => $block->type, 'value' => self::HAIR_STEPS[$step] ?? $block->value,
                'is_pending' => false, 'is_demo_image' => false, 'sort_order' => $block->sort_order,
            ]);
        }
    }
}
