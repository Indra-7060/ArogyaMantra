<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Faq;
use Illuminate\Database\Seeder;

/**
 * The treatment steps of Skinergy and Hair Regain (Admin → Website content) and one Skinergy FAQ. Only adds what does not
 * exist yet, so it never overwrites staff edits and is safe to run on the live site.
 */
class SkinergyHairRegainDetailsSeeder extends Seeder
{
    /** @var list<array{0: string, 1: string}> */
    public const FAQS = [
        ['How do I book a Skinergy appointment?', 'Use the consultation form on the Skinergy page or call the clinic. Our team will call you to fix a convenient date and time.'],
    ];

    public function run(): void
    {
        $order = 300;
        foreach (['skinergy' => range(1, 4), 'hair_regain' => range(1, 3)] as $clinic => $steps) {
            foreach ($steps as $n) {
                foreach (['title' => 'text', 'text' => 'textarea'] as $field => $type) {
                    $key = "{$clinic}.step.{$n}.{$field}";
                    $this->block($key, str_replace('_', '-', $clinic), ($clinic === 'skinergy' ? 'Skinergy' : 'Hair Regain')." — treatment step {$n} {$field}", $type, ClientTextOnlySeeder::TEXTS[$key], $order++);
                }
            }
        }

        $faqOrder = (int) Faq::where('section', 'skinergy')->max('sort_order');
        foreach (self::FAQS as [$question, $answer]) {
            Faq::firstOrCreate(['section' => 'skinergy', 'question' => $question], [
                'answer' => $answer, 'sort_order' => ++$faqOrder, 'is_published' => true, 'is_sample' => false,
            ]);
        }
    }

    private function block(string $key, string $group, string $label, string $type, string $value, int $sortOrder): void
    {
        ContentBlock::firstOrCreate(['key' => $key], [
            'group' => $group, 'label' => $label, 'type' => $type, 'value' => $value,
            'is_pending' => false, 'is_demo_image' => false, 'sort_order' => $sortOrder,
        ]);
    }
}
