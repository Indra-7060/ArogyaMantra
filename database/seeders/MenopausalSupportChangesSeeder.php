<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Support\Programs;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Client changes of December 2026: the "Women's Health Program" is now called "Menopausal Woman Support", without the
 * one-month yoga program. Text that staff have already changed is left alone.
 */
class MenopausalSupportChangesSeeder extends Seeder
{
    public const OLD_NAME = "Women's Health Program";

    public function run(): void
    {
        $program = Programs::ALL['womens-health'];
        $changes = [
            'name' => [self::OLD_NAME, $program['name']],
            'badge' => ['1-month yoga program', $program['badge']],
            'intro' => ['Support for menopausal women at the physical and emotional level, with a one-month yoga program and care for beauty, gut health and bone health.', $program['intro']],
        ];

        foreach ($changes as $field => [$old, $new]) {
            ContentBlock::where('key', "program.womens-health.{$field}")->where('value', $old)->first()?->update(['value' => $new]);
        }

        // Part 2 was the one-month yoga program, so its fields no longer show anywhere.
        ContentBlock::where('key', 'like', 'program.womens-health.item.2.%')->get()->each->delete();

        // The labels staff see under Admin → Website content → Programs.
        ContentBlock::where('key', 'like', 'program.womens-health.%')->where('label', 'like', self::OLD_NAME.'%')->get()
            ->each(fn (ContentBlock $block) => $block->update(['label' => Str::replaceFirst(self::OLD_NAME, $program['name'], $block->label)]));
    }
}
