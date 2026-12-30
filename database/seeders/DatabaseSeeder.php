<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeds the development database. Every temporary record is flagged (is_sample / needs_review /
     * is_pending) so it can be found and replaced from the admin panel. See CLIENT_CONTENT_PENDING.md.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SettingSeeder::class,
            ContentBlockSeeder::class,
            CatalogSeeder::class,
            ServiceSeeder::class,
            TreatmentContentSeeder::class,
            ProductServiceSeeder::class,
            EditableSlidesAndPhotosSeeder::class,
            ClinicGalleryPhotosSeeder::class,
            TreatmentPageDetailsSeeder::class,
            SkinergyHairRegainDetailsSeeder::class,
            ProgramsAndSecondPhoneSeeder::class,
            ProgramDetailsSeeder::class,
            FaqSeeder::class,
            TreatmentFaqsSeeder::class,
            PageGuidesSeeder::class,
            BlogSeeder::class,
            MiscContentSeeder::class,
            DemoImageSeeder::class, // temporary stock photos — see DUMMY_IMAGE_INVENTORY.md
            RealClinicPhotosSeeder::class,
            DistinctPagePhotosSeeder::class,
            GrammarFixesSeeder::class,
        ]);
    }
}
