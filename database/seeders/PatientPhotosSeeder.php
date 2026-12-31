<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

/**
 * Patient photographs sent by the client on 31 December 2026: before and after a skin treatment (Skinergy page) and a patient
 * of the Weight Loss Program. The weight loss "before" photo is empty until the client sends one; the page then shows the pair.
 * The files live in storage/app/public/images/optimized. Existing blocks are left alone, so staff edits are kept.
 */
class PatientPhotosSeeder extends Seeder
{
    /** @var array<string, array{0: string, 1: string, 2: string}> key => [group, label, image] */
    private const PHOTOS = [
        'skinergy.before_after.side.before' => ['skinergy', 'Skinergy — skin treatment, side view, before', 'images/optimized/skin-care-side-before.webp'],
        'skinergy.before_after.side.after' => ['skinergy', 'Skinergy — skin treatment, side view, after', 'images/optimized/skin-care-side-after.webp'],
        'skinergy.before_after.front.before' => ['skinergy', 'Skinergy — skin treatment, front view, before', 'images/optimized/skin-care-front-before.webp'],
        'skinergy.before_after.front.after' => ['skinergy', 'Skinergy — skin treatment, front view, after', 'images/optimized/skin-care-front-after.webp'],
        'program.weight-loss.before_after.full.before' => ['programs', 'Weight Loss Program — patient photo, before (shows "Before" and "After" once added)', ''],
        'program.weight-loss.before_after.full.after' => ['programs', 'Weight Loss Program — patient photo', 'images/optimized/weight-loss-patient.webp'],
    ];

    public function run(): void
    {
        $order = 340;
        foreach (self::PHOTOS as $key => [$group, $label, $image]) {
            ContentBlock::firstOrCreate(['key' => $key], [
                'group' => $group, 'label' => $label, 'type' => 'image', 'value' => $image,
                'is_pending' => false, 'is_demo_image' => false, 'sort_order' => $order++,
            ]);
        }
    }
}
