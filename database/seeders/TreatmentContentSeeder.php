<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Detailed treatment page text (what it is, how it is done, benefits, suitability, aftercare, precautions),
 * written from public reference material in original wording. The client's own text for Panchakarma,
 * Panchabhoutik and Yoga is kept verbatim at the start of those descriptions.
 *
 * Updates existing services by slug only. It never creates or deletes services, and it keeps
 * needs_review on so the "being reviewed by the clinic" notice shows until the doctor approves the text.
 *
 * Run on its own with: php artisan db:seed --class=TreatmentContentSeeder
 */
class TreatmentContentSeeder extends Seeder
{
    public const DATA_FILE = __DIR__.'/data/treatment-content.json';

    public function run(): void
    {
        /** @var array<int, array{slug: string, description: string, helpful_for: string, meta_description: string}> $rows */
        $rows = json_decode((string) file_get_contents(self::DATA_FILE), true, flags: JSON_THROW_ON_ERROR);

        foreach ($rows as $row) {
            Service::withTrashed()->where('slug', $row['slug'])->first()?->update([
                'description' => $row['description'],
                'helpful_for' => $row['helpful_for'],
                'meta_description' => $row['meta_description'],
                'needs_review' => true,
            ]);
        }
    }
}
