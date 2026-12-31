<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Faq;
use Illuminate\Database\Seeder;

/**
 * Client request of 31 December 2026: show "How treatment begins" on the Panchabhoutik Chikitsa page again, with the
 * examination of Agni Sanstha as the fifth step. Only empty fields are filled, so staff edits are kept.
 */
class PanchabhoutikStepsSeeder extends Seeder
{
    /** @var array<int, array{0: string, 1: string}> step number => [title, text] */
    public const STEPS = [
        1 => ['Detailed history', 'Your complaints, past illnesses, diet, sleep and daily routine are discussed in detail.'],
        2 => ['Prakriti & Naadi assessment', 'Your body constitution is assessed and the pulse is examined (Naadi Pariksha).'],
        3 => ['Root-cause treatment plan', 'Medicines are given in the minimum dosage, along with advice on diet and lifestyle.'],
        4 => ['Follow-up', 'Progress is reviewed at follow-up visits and the treatment is adjusted when needed.'],
        5 => ['Examination of Agni Sanstha', 'Agni Sanstha — the digestive fire — is examined, along with the abdomen (Udar Parikshan).'],
    ];

    public function run(): void
    {
        foreach (self::STEPS as $number => [$title, $text]) {
            foreach ([['title', 'text', $title], ['text', 'textarea', $text]] as $i => [$field, $type, $value]) {
                $block = ContentBlock::firstOrNew(['key' => "panchabhoutik.step.{$number}.{$field}"], [
                    'group' => 'treatments', 'label' => "Panchabhoutik — consultation step {$number} {$field}", 'type' => $type,
                    'is_pending' => false, 'is_demo_image' => false, 'sort_order' => 304 + $number * 2 + $i,
                ]);
                if (blank($block->value)) {
                    $block->fill(['value' => $value])->save();
                }
            }
        }

        // The client explained Agni Sanstha as "the digestive fire".
        Faq::where('section', 'panchabhoutik')->where('answer', 'like', '%Agni Sanstha (the digestive system)%')->get()
            ->each(fn (Faq $faq) => $faq->update(['answer' => str_replace('(the digestive system)', '(the digestive fire)', $faq->answer)]));
    }
}
