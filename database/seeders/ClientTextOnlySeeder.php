<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\ContentBlock;
use App\Models\Faq;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Clean-up of December 2026: the website shows only text the client supplied. Treatment text goes back to ServiceSeeder's
 * client text, the researched sections are emptied (the pages hide empty sections, and staff can fill them again under
 * Admin → Website content), and the researched questions are hidden. Nothing is deleted.
 *
 * Records changed on or after CUTOFF are left alone, so staff edits made after the clean-up survive if this runs again.
 */
class ClientTextOnlySeeder extends Seeder
{
    public const CUTOFF = '2027-01-01 00:00:00';

    /** Content blocks that held only researched text (SQL LIKE patterns). */
    public const EMPTIED_BLOCKS = [
        '%.guide.%', 'panchabhoutik.element.%', 'panchabhoutik.step.%', 'panchakarma.meaning', 'panchakarma.stage.%', 'panchakarma.step.%',
        'yoga.part.%', 'yoga.step.%', 'program.%.habits', 'program.%.habits_title', 'program.%.note', 'program.%.steps_title', 'program.%.steps_text',
        'program.%.step.%', 'program.%.suits', 'program.%.item.%.text', 'program.%.item.%.points',
    ];

    /** Blocks rewritten to follow the client's own wording. */
    public const TEXTS = [
        'about.approach.body' => "At Arogya Mantra, we believe in treating body, mind and soul as a whole.\n\n- Constitution assessment (Prakriti Parikshan)\n- Naadi Pariksha (pulse examination)\n- Attention to Agni — digestion — which plays a vital role in the health of the body\n- Treating the root cause\n- The minimum dosage of medicine\n- Relevant lifestyle changes for holistic, positive and long-term improvement",
        'home.slide2.text' => 'Snehan, Abhyanga, Swedan, Shirodhara, Basti, Nasya and other Panchakarma therapies at Arogya Mantra.',
        'panchakarma.intro' => 'Panchakarma at Arogya Mantra includes Snehan, Abhyanga, Swedan, Shirodhara, Sarvanga Dhara, Vaman, Virechan, Basti, Rakta Mokshan and Nasya.',
        'panchabhoutik.glance' => "- Based on the five elements — Prithvi, Jal, Agni, Vayu and Akash\n- Attention to Agni (digestion) and the root cause\n- Assessment through Prakriti Parikshan and Naadi Pariksha\n- The minimum dosage of medicine",
        'yoga.intro' => "At Arogya Mantra, we believe in treating body, mind and soul as a whole. Yoga teaches the balance of every aspect of life.\n\nDr. Vrushali specialises in yoga therapy. We conduct special batches of yoga sessions for PCOD, menopause, face yoga and weight loss.",
        'yoga.philosophy' => 'Yoga teaches the balance of every aspect of life.',
        'skinergy.step.1.title' => 'Detailed history',
        'skinergy.step.1.text' => 'A detailed history is taken first.',
        'skinergy.step.2.title' => 'Skin analysis',
        'skinergy.step.2.text' => 'A skin analysis is done.',
        'skinergy.step.3.title' => 'Precise diagnosis',
        'skinergy.step.3.text' => 'The problem and its cause are diagnosed.',
        'skinergy.step.4.title' => 'Treatment plan',
        'skinergy.step.4.text' => 'The treatment is planned and explained to you.',
        'hair_regain.step.1.title' => 'Counselling',
        'hair_regain.step.1.text' => 'Our hair experts examine your hair, counsel you and suggest the best possible options.',
        'hair_regain.step.2.title' => 'Trial',
        'hair_regain.step.2.text' => 'Our experienced team helps you with a trial.',
        'hair_regain.step.3.title' => 'Treatment',
        'hair_regain.step.3.text' => 'Treatment with advanced technology and affordable wigs, for a natural look.',
        'program.bride-and-bridegroom.subtitle' => 'A six-month program for the bride and the bridegroom.',
        'program.bride-and-bridegroom.intro' => 'Skin, hair, weight, Panchakarma, cosmetic, yoga and spiritual care, brought together in one six-month program.',
        'program.womens-health.subtitle' => 'Physical and emotional support for menopausal women.',
        'program.womens-health.intro' => 'Support for menopausal women at the physical and emotional level, with care for beauty, gut health and bone health.',
        'program.weight-loss.subtitle' => 'A systematic plan for weight loss.',
        'program.weight-loss.intro' => 'A systematic plan that covers digestion, diet, exercise, body cleansing, the mind and stress.',
    ];

    /** Question groups that were researched as a whole (SQL LIKE patterns). */
    public const HIDDEN_FAQ_SECTIONS = ['service-%', 'program-%', 'hair-regain-%'];

    /** The only questions kept in the other groups: client text, or how to use the website. */
    public const KEPT_FAQS = [
        'What are the types of wigs?', 'How long does a wig last?', 'Is it safe to wear a wig?', 'Can I wear a wig on my own?', 'Is a consultation needed before buying a wig or patch?',
        'Do I need an appointment?', 'Is my appointment confirmed when I submit the form?', 'Where is the clinic located?', 'What is Panchabhoutik Chikitsa?', 'What happens at the first consultation?',
        'How is it different from other Ayurvedic treatment?', 'What is Udar Parikshan?', 'What should I bring with me?', 'Can I take it along with my other medicines?', 'How do I join a special yoga batch?',
        'What happens at the first Skinergy visit?', 'Will I need lifestyle changes?', 'How do I book a Skinergy appointment?', 'Do you offer Cash on Delivery?', 'How long does delivery take?',
    ];

    public function run(?string $changedBefore = self::CUTOFF): void
    {
        $before = Carbon::parse($changedBefore);

        foreach (ServiceSeeder::treatments() as $treatment) {
            $this->unchangedSince(Service::where('slug', $treatment['slug']), $before)->get()
                ->each(fn (Service $service) => $service->update(collect($treatment)->only(['short_description', 'description', 'helpful_for', 'meta_description'])->all()));
        }

        // Each block is saved on its own so that the cached website content is refreshed.
        $this->unchangedSince(ContentBlock::where('type', '!=', 'image'), $before)->get()
            ->each(function (ContentBlock $block): void {
                if (isset(self::TEXTS[$block->key])) {
                    $block->update(['value' => self::TEXTS[$block->key]]);
                } elseif (Str::is(str_replace('%', '*', self::EMPTIED_BLOCKS), $block->key)) {
                    $block->update(['value' => '']);
                }
            });

        $this->unchangedSince(Faq::where('is_published', true), $before)->get()
            ->filter(fn (Faq $faq): bool => Str::is(str_replace('%', '*', self::HIDDEN_FAQ_SECTIONS), $faq->section) || ! in_array($faq->question, self::KEPT_FAQS, true))
            ->each(fn (Faq $faq) => $faq->update(['is_published' => false]));

        $this->unchangedSince(BlogPost::query(), $before)->get()->each(function (BlogPost $post): void {
            $post->update(['body' => str_replace(
                ['Panchakarma is the classical Ayurvedic system of purification and rejuvenation. At Arogya Mantra, every Panchakarma plan is decided by the doctor after a consultation.', ' carried out under medical supervision'],
                [self::TEXTS['panchakarma.intro'], ''],
                $post->body,
            )]);
        });
    }

    private function unchangedSince(Builder $query, Carbon $before): Builder
    {
        return $query->where('updated_at', '<', $before);
    }
}
