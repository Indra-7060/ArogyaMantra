<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Faq;
use Illuminate\Database\Seeder;

/**
 * Client changes of 31 December 2026 for the Panchabhoutik Chikitsa page: the founder with his tribute video, and the
 * answer about the first consultation. Existing text blocks are left alone, so it never overwrites staff edits.
 */
class PanchabhoutikFounderSeeder extends Seeder
{
    public const QUESTION = 'What happens at the first consultation?';

    private const EXISTING_ANSWER = 'The doctor takes a detailed history, assesses your Prakriti (body constitution) and examines the pulse (Naadi Pariksha). The treatment, diet and daily routine are then explained to you.';

    private const CLIENT_ADDITION = 'Udar Parikshan is the speciality of Panchabhoutik Chikitsa. Examination of the abdomen and Agni Sanstha is most important.';

    public function run(): void
    {
        $blocks = [
            ['name', 'founder name', 'text', 'Late Shri Atmaram Vaman Datar Shastri'],
            ['text', 'founder text', 'textarea', 'The founder of Panchabhoutik Chikitsa is the late Shri Atmaram Vaman Datar Shastri.'],
            ['video', 'founder video file', 'text', 'videos/datar-shastri-tribute.mp4'],
            ['image', 'founder video cover photo', 'image', 'images/optimized/datar-shastri-tribute.webp'],
        ];
        foreach ($blocks as $i => [$field, $label, $type, $value]) {
            ContentBlock::firstOrCreate(['key' => "panchabhoutik.founder.{$field}"], [
                'group' => 'treatments', 'label' => "Panchabhoutik — {$label}", 'type' => $type, 'value' => $value,
                'is_pending' => false, 'is_demo_image' => false, 'sort_order' => 320 + $i,
            ]);
        }

        $faq = Faq::firstOrNew(['section' => 'panchabhoutik', 'question' => self::QUESTION], ['answer' => self::EXISTING_ANSWER, 'sort_order' => 21, 'is_sample' => false]);
        if (! str_contains($faq->answer, 'Udar Parikshan')) {
            $faq->fill(['answer' => $faq->answer.' '.self::CLIENT_ADDITION, 'is_published' => true])->save();
        }
    }
}
