<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Setting;
use App\Support\Programs;
use Illuminate\Database\Seeder;

/**
 * Client changes of December 2026: a second clinic phone number (Admin → Settings) and the editable text of the
 * three programs (Admin → Website content → Programs). Only adds what does not exist yet, so it never overwrites
 * staff edits and is safe to run on the live site.
 */
class ProgramsAndSecondPhoneSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate(['key' => 'phone_alt'], [
            'group' => 'contact', 'label' => 'Second phone number', 'type' => 'text', 'value' => '+91 70309 13715', 'is_pending' => false,
        ]);

        $order = 1;
        foreach (Programs::ALL as $slug => $program) {
            $fields = [
                ['name', 'name', 'text', $program['name']],
                ['badge', 'duration label', 'text', $program['badge']],
                ['subtitle', 'short description', 'textarea', $program['subtitle']],
                ['intro', 'introduction', 'textarea', $program['intro']],
                ['image', 'photo', 'image', $program['image']],
            ];
            foreach ($program['items'] as $i => [$title, $text]) {
                $n = $i + 1;
                $fields[] = ["item.{$n}.title", "part {$n} title", 'text', $title];
                $fields[] = ["item.{$n}.text", "part {$n} text", 'textarea', $text];
            }

            foreach ($fields as [$field, $label, $type, $value]) {
                ContentBlock::firstOrCreate(['key' => "program.{$slug}.{$field}"], [
                    'group' => 'programs', 'label' => "{$program['name']} — {$label}", 'type' => $type, 'value' => $value,
                    'is_pending' => false, 'is_demo_image' => $type === 'image', 'sort_order' => $order++,
                ]);
            }
        }
    }
}
