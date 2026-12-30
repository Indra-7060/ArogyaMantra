<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

/**
 * Adds the "At a glance" points on the Panchabhoutik Chikitsa page
 * as an editable block under Admin → Website content → Treatments. Only adds blocks that do not exist yet,
 * so it never overwrites staff edits and is safe to run on the live site.
 */
class TreatmentPageDetailsSeeder extends Seeder
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> key, label, type, value */
    public const BLOCKS = [
        ['panchabhoutik.glance', 'Panchabhoutik — "At a glance" points (one per line starting with "- ")', 'textarea', "- Based on the five elements — Prithvi, Jal, Agni, Vayu and Akash\n- Attention to Agni (digestion) and the root cause of the illness\n- Assessment through Prakriti Parikshan and Naadi Pariksha\n- The minimum dosage of medicine, with guidance on diet and daily routine"],
    ];

    public function run(): void
    {
        $order = 300;

        foreach (self::BLOCKS as [$key, $label, $type, $value]) {
            ContentBlock::firstOrCreate(['key' => $key], [
                'group' => 'treatments', 'label' => $label, 'type' => $type, 'value' => $value,
                'is_pending' => false, 'is_demo_image' => false, 'sort_order' => $order++,
            ]);
        }
    }
}
