<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Faq;
use Illuminate\Database\Seeder;

/**
 * Extra Skinergy content: treatment steps on the Skinergy sub-pages (Admin → Website content → Skinergy)
 * and more Skinergy FAQs. Only adds what does not
 * exist yet, so it never overwrites staff edits and is safe to run on the live site.
 */
class SkinergyHairRegainDetailsSeeder extends Seeder
{
    /** @var list<array{0: string, 1: string}> */
    public const STEPS = [
        ['Detailed history', 'Your concern, medical history, diet and daily routine are discussed.'],
        ['Skin & hair analysis', 'Your skin or scalp is examined closely to understand the problem.'],
        ['Precise diagnosis', 'The problem and its underlying cause are identified before any treatment.'],
        ['Treatment plan', 'The treatment is planned and explained to you, with lifestyle advice where needed.'],
    ];

    /** @var list<array{0: string, 1: string}> */
    public const FAQS = [
        ['Is a consultation needed before a procedure?', 'Yes. Whether a procedure suits you is decided only after a consultation and a skin or hair assessment by the doctor.'],
        ['How many sessions will I need?', 'It depends on your concern, your skin type and how your skin responds. The doctor explains the plan and the expected number of sessions at your consultation.'],
        ['Can I use Arogya Mantra products along with my treatment?', 'The doctor will tell you which Ayurvedic skin and hair care products suit your skin and your treatment.'],
        ['How do I book a Skinergy appointment?', 'Use the consultation form on the Skinergy page or call the clinic. Our team will call you to fix a convenient date and time.'],
    ];

    public function run(): void
    {
        $order = 300;
        foreach (self::STEPS as $i => [$title, $text]) {
            $n = $i + 1;
            $this->block("skinergy.step.{$n}.title", "Skinergy sub-pages — treatment step {$n} title", 'text', $title, $order++);
            $this->block("skinergy.step.{$n}.text", "Skinergy sub-pages — treatment step {$n} text", 'textarea', $text, $order++);
        }

        $faqOrder = (int) Faq::where('section', 'skinergy')->max('sort_order');
        foreach (self::FAQS as [$question, $answer]) {
            Faq::firstOrCreate(['section' => 'skinergy', 'question' => $question], [
                'answer' => $answer, 'sort_order' => ++$faqOrder, 'is_published' => true, 'is_sample' => false,
            ]);
        }
    }

    private function block(string $key, string $label, string $type, string $value, int $sortOrder): void
    {
        ContentBlock::firstOrCreate(['key' => $key], [
            'group' => 'skinergy', 'label' => $label, 'type' => $type, 'value' => $value,
            'is_pending' => false, 'is_demo_image' => false, 'sort_order' => $sortOrder,
        ]);
    }
}
