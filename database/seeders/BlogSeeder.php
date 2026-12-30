<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Sample articles derived only from the client's own descriptions. Flagged is_sample for doctor review. */
class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $cats = [];
        foreach (['Ayurveda', 'Panchakarma', 'Yoga', 'Skin Care', 'Hair Care', 'Hair Loss', 'Wellness'] as $i => $name) {
            $cats[$name] = BlogCategory::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'sort_order' => $i]);
        }

        $posts = [
            ['Panchakarma', 'Understanding Panchakarma: Snehan, Swedan and the Cleansing Therapies', 'images/optimized/abhyanga-tail-wood.webp',
                'An introduction to the Panchakarma therapies offered at Arogya Mantra — from Snehan and Abhyanga to Basti and Nasya.',
                "Panchakarma is the classical Ayurvedic system of purification and rejuvenation. At Arogya Mantra, every Panchakarma plan is decided by the doctor after a consultation.\n\n## Preparatory therapies\nSnehan is the administration of oils and ghee, externally and internally. Abhyanga — massage with different medicated oils — helps move toxins towards the gut so that they can be eliminated. Swedan, done by steaming or fomentation, usually follows. Both are very pleasing in themselves.\n\n## Dhara therapies\nIn Shirodhara, medicated oils, kashayas, medicated milk or buttermilk are gently poured over the head in a continuous stream. Sarvanga Dhara is similar, with lukewarm kashayam or oils poured over the whole body.\n\n## Cleansing therapies\nVaman, Virechan and Basti are cleansing processes carried out under medical supervision. Basti is considered half of the treatment in Ayurveda. Nasya — medicines given through the nose — is chosen according to the condition of the patient.\n\nTo find out which therapies are suitable for you, book a consultation."],
            ['Ayurveda', 'Agni: Why Digestion Is at the Heart of Panchabhoutik Chikitsa', 'images/optimized/chyawanprash.webp',
                'In Panchabhoutik Chikitsa, treating Agni — digestion — is pivotal to treating every patient.',
                "Panchabhoutik Chikitsa is a branch of Ayurveda that takes the five basic elements — Prithvi, Jal, Agni, Vayu and Akash (Earth, Water, Fire, Air and Space) — as the basis of treatment. It was pioneered by the late Vaidya A. V. Datar Shastri.\n\n## The role of Agni\nAgni — digestion — plays a vital role in maintaining the harmony and health of the body. That is why treating Agni is pivotal to treating every patient and is the crux of Panchabhoutik Chikitsa.\n\n## Assessment first\nConstitution assessment (Prakriti Parikshan), Naadi Pariksha and treating the root cause are other important aspects of this approach, which aims to treat with the minimum dosage of medicine."],
            ['Hair Loss', 'Wigs and Patches: A Non-Surgical Option for Hair Loss', 'images/optimized/hair-oil-batch.webp',
                'Why many people with hair loss, alopecia or chemotherapy-related hair loss choose a wig or patch — and what to expect.',
                "Hair Regain Clinic advises patients with male pattern baldness, female pattern hair loss or certain types of alopecia, and those undergoing chemotherapy, on non-surgical options such as wig fitting.\n\n## Why consider a wig?\n- Quick makeover\n- Painless — no scars, no stitches, no medicines\n- Easy to maintain\n- No restrictions on lifestyle\n\n## Types of wigs\nWigs are made of natural or synthetic hair, on a cotton or synthetic base, and come in different textures and colours.\n\nOur hair experts examine your hair, counsel you and suggest the best possible option for a natural look."],
        ];
        foreach ($posts as $i => [$cat, $title, $image, $excerpt, $body]) {
            BlogPost::updateOrCreate(['slug' => Str::slug($title)], [
                'blog_category_id' => $cats[$cat]->id, 'author_name' => 'Arogya Mantra Team', 'title' => $title, 'excerpt' => $excerpt,
                'body' => $body, 'featured_image' => $image, 'status' => 'published', 'published_at' => now()->subDays(10 - $i * 3),
                'is_sample' => true, 'meta_description' => $excerpt,
            ]);
        }
    }
}
