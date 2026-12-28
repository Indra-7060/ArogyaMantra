<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Faq;
use App\Support\ProgramDetails;
use App\Support\Programs;
use Illuminate\Database\Seeder;

/**
 * Editable details of the three programs (Admin → Website content → Programs) and their FAQs (Admin → FAQs).
 * Only adds what does not exist yet, so it never overwrites staff edits and is safe to run on the live site.
 */
class ProgramDetailsSeeder extends Seeder
{
    public function run(): void
    {
        $order = 100;
        foreach (ProgramDetails::ALL as $slug => $details) {
            $fields = [];
            foreach ($details['points'] as $i => $points) {
                $fields[] = ['item.'.($i + 1).'.points', 'part '.($i + 1).' points (one per line)', 'textarea', implode("\n", $points)];
            }
            $fields[] = ['steps_title', 'steps heading', 'text', $details['steps_title']];
            $fields[] = ['steps_text', 'steps introduction', 'textarea', $details['steps_text']];
            foreach ($details['steps'] as $i => [$title, $text]) {
                $fields[] = ['step.'.($i + 1).'.title', 'step '.($i + 1).' title', 'text', $title];
                $fields[] = ['step.'.($i + 1).'.text', 'step '.($i + 1).' text', 'textarea', $text];
            }
            $fields[] = ['suits', 'who it is for (one per line)', 'textarea', implode("\n", $details['suits'])];
            $fields[] = ['habits_title', 'habits heading', 'text', $details['habits_title']];
            $fields[] = ['habits', 'habits (one per line)', 'textarea', implode("\n", $details['habits'])];
            $fields[] = ['note', 'safety note', 'textarea', $details['note']];

            foreach ($fields as [$field, $label, $type, $value]) {
                ContentBlock::firstOrCreate(['key' => "program.{$slug}.{$field}"], [
                    'group' => 'programs', 'label' => Programs::ALL[$slug]['name']." — {$label}", 'type' => $type, 'value' => $value,
                    'is_pending' => false, 'is_demo_image' => false, 'sort_order' => $order++,
                ]);
            }

            foreach ($details['faqs'] as $i => [$question, $answer]) {
                Faq::firstOrCreate(['section' => "program-{$slug}", 'question' => $question], [
                    'answer' => $answer, 'sort_order' => $i + 1, 'is_published' => true, 'is_sample' => false,
                ]);
            }
        }
    }
}
