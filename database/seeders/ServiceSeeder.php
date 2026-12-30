<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Treatments & services, using only what the client supplied: the document "arogyamantra website.docx" and the two lists
 * "Skinergy clinic services" and "Facilities". Skinergy treatments and facilities came as names only, so they carry the
 * clinic's own general Skinergy text and no description of the procedure. Do not add researched text here.
 */
class ServiceSeeder extends Seeder
{
    private const CLINICS = ['skin' => 'Skinergy Clinic', 'skin-hair' => 'Skinergy Clinic', 'facility' => 'Skinergy Clinic', 'hair-regain-concern' => 'Hair Regain Clinic', 'hair-regain-service' => 'Hair Regain Clinic'];

    public function run(): void
    {
        foreach (self::treatments() as $i => $treatment) {
            Service::updateOrCreate(['slug' => $treatment['slug']], $treatment + ['sort_order' => $i, 'is_published' => true, 'needs_review' => true]);
        }
    }

    /**
     * @return list<array{section: string, name: string, slug: string, icon: string, short_description: ?string, description: string, helpful_for: ?string, meta_description: string}>
     */
    public static function treatments(): array
    {
        $lifestyle = "\n\nRelevant changes in lifestyle bring holistic, positive and long-term improvement in the health and beauty of an individual.";
        $experts = "\n\nOur hair experts examine your hair, counsel you and suggest the best possible options for a natural look.";
        $batch = "\n\nAt Arogya Mantra, we believe in treating body, mind and soul as a whole. Yoga teaches the balance of every aspect of life.\n\nBatch timings and details will be shared when you enquire.";

        $rows = [
            // ---------- Panchakarma ----------
            ['panchakarma', 'Snehan', 'droplet', 'Administration of oils and ghee, externally and internally.', "Snehan is the administration of oils and ghee, externally and internally.\n\nIt is very pleasing in itself."],
            ['panchakarma', 'Abhyanga', 'hand', 'Massage with different medicated oils.', "Abhyanga is a massage with different medicated oils.\n\nIt helps in moving toxins towards the gut, making it easy to eliminate them from the nearest external opening."],
            ['panchakarma', 'Swedan', 'cloud', 'Done by various methods, such as steaming and fomentation.', "Swedan is done by various methods, such as steaming and fomentation.\n\nIt is very pleasing in itself."],
            ['panchakarma', 'Shirodhara', 'waves', 'Medicated liquids gently poured over the head in a continuous stream.', "In Shirodhara, medicated oils, kashayas, medicated milk or buttermilk are gently poured over the head in a continuous stream.\n\nIt is extremely soothing, very pleasing and rejuvenating.", "Sleeplessness\nStress\nHair loss"],
            ['panchakarma', 'Sarvanga Dhara', 'waves', 'Lukewarm kashayam or oils poured all over the body.', 'Sarvanga Dhara is similar to Shirodhara. Here, lukewarm kashayam or oils are poured all over the body.', "Pain relief\nCertain skin conditions"],
            ['panchakarma', 'Vaman', 'sparkles', 'A cleansing process that follows Snehan and Swedan.', 'Vaman is a cleansing process that follows Snehan and Swedan. It means inducing vomiting after consuming certain medicines.', "Asthma\nCertain skin conditions"],
            ['panchakarma', 'Virechan', 'leaf', 'A cleansing process in which doshas are removed through the stools.', 'Virechan is another cleansing process, in which doshas are removed from the body through the stools by consuming Ayurvedic medicines.', "Certain digestive disorders\nCertain skin diseases"],
            ['panchakarma', 'Basti', 'flask-conical', 'Considered half of the treatment in Ayurveda.', 'Basti is considered half of the treatment in Ayurveda. It includes administering Ayurvedic medicines, in the form of kashaya or oils, through the anal passage.', "Various types of pain\nConstipation\nUlcerative colitis"],
            ['panchakarma', 'Rakta Mokshan', 'heart-pulse', 'Bloodletting through a vein or with leech therapy.', 'Rakta Mokshan is bloodletting. Impure blood is let out through a vein or with the help of leech therapy.', "Pimples\nSkin disorders\nPain relief\nPoisoning"],
            ['panchakarma', 'Nasya', 'wind', 'Ayurvedic medicines administered through the nose.', "Nasya means administering Ayurvedic medicines through the nose. Ayurveda considers the nose an easy gateway to the head (Shira).\n\nDifferent types of Nasya treatment are chosen according to the condition of the patient.", "Hair fall and hair-related problems\nHeadache\nChronic cold\nWellness\nStress"],

            // ---------- Panchabhoutik Chikitsa: conditions ----------
            ['panchabhoutik', 'Digestive Conditions', 'salad', 'Constipation, acidity, colitis, liver disorders, piles and fissure.', 'Agni — digestion — plays a vital role in maintaining the harmony and health of the body. Treating Agni is the crux of Panchabhoutik Chikitsa.', "Constipation\nAcidity\nColitis\nLiver disorders\nPiles\nFissure"],
            ['panchabhoutik', "Women's Health (Gynaecological)", 'flower-2', 'Irregular menses, excessive menstrual flow, PCOD and infertility.', 'Gynaecological conditions treated at Arogya Mantra with Panchabhoutik Chikitsa.', "Irregular menstruation\nExcessive menstrual flow\nPCOD\nInfertility"],
            ['panchabhoutik', 'Skin & Hair Conditions', 'sparkle', 'Pimples, allergies, eczema, psoriasis, hair loss and greying of hair.', 'Skin and hair conditions treated at Arogya Mantra with Panchabhoutik Chikitsa.', "Pimples\nAllergies\nEczema\nPsoriasis\nHair loss\nGreying of hair"],

            // ---------- Yoga therapy: special batches ----------
            ['yoga', 'Yoga for PCOD', 'flower', 'A special yoga batch for PCOD.', 'Arogya Mantra conducts a special batch of yoga sessions for PCOD.'.$batch],
            ['yoga', 'Yoga for Menopause', 'moon', 'A special yoga batch for menopause.', 'Arogya Mantra conducts a special batch of yoga sessions for menopause.'.$batch],
            ['yoga', 'Face Yoga', 'smile', 'A special face yoga batch.', 'Arogya Mantra conducts a special batch of face yoga sessions.'.$batch],
            ['yoga', 'Yoga for Weight Loss', 'activity', 'A special yoga batch for weight loss.', 'Arogya Mantra conducts a special batch of yoga sessions for weight loss.'.$batch],

            // ---------- Skinergy: names from the client's list ----------
            ...array_map(fn (array $item): array => [$item[0], $item[1], $item[2], null, "{$item[1]} is one of the treatments offered at Skinergy Clinic.{$lifestyle}"], [
                ['skin', 'Skin Rejuvenation', 'sparkles'], ['skin', 'Skin Brightening', 'sun'], ['skin', 'Acne Treatment', 'scan-face'],
                ['skin', 'Scar Treatment', 'eraser'], ['skin', 'Skin Ageing', 'hourglass'], ['skin', 'Mole, Skin Tag & Wart Removal', 'circle-dot'],
                ['skin-hair', 'Hair Fall', 'droplets'], ['skin-hair', 'Hair Greying', 'palette'], ['skin-hair', 'Alopecia Areata', 'circle-dashed'], ['skin-hair', 'Baldness', 'user-round'],
            ]),

            // ---------- Skinergy facilities: names from the client's list ----------
            ['facility', 'Panchakarma Treatments', 'leaf', null, 'Panchakarma at Arogya Mantra includes Snehan, Abhyanga, Swedan, Shirodhara, Sarvanga Dhara, Vaman, Virechan, Basti, Rakta Mokshan and Nasya.'],
            ['facility', 'Raktamokshan', 'heart-pulse', 'Bloodletting through a vein or with leech therapy.', 'Raktamokshan is bloodletting. Impure blood is let out through a vein or with the help of leech therapy.', "Pimples\nSkin disorders\nPain relief\nPoisoning"],
            ...array_map(fn (array $item): array => ['facility', $item[0], $item[1], null, "{$item[0]} is one of the facilities available at Skinergy Clinic.{$lifestyle}"], [
                ['Jalouka (Leech Therapy)', 'bug'], ['Chemical Peels', 'layers'], ['TCA CROSS', 'crosshair'], ['Derma Pen', 'pen-tool'], ['Mesotherapy', 'syringe'],
                ['PRP', 'test-tube'], ['GFC', 'test-tubes'], ['Exosomes', 'atom'], ['Hair Removal Laser', 'zap'], ['CO2 Laser', 'zap'],
                ['Microneedling Radiofrequency', 'radio'], ['HIFU', 'audio-waveform'],
            ]),

            // ---------- Hair Regain ----------
            ['hair-regain-concern', 'Hair Loss', 'droplets', null, 'Hair Regain Clinic deals with various hair-related problems, including hair loss.'.$experts],
            ['hair-regain-concern', 'Male Pattern Baldness', 'user-round', null, 'Patients with male pattern baldness are advised on wig fitting, a non-surgical method of treatment.'.$experts],
            ['hair-regain-concern', 'Female Pattern Hair Loss', 'user-round', null, 'Patients with female pattern hair loss are advised on wig fitting, a non-surgical method of treatment.'.$experts],
            ['hair-regain-concern', 'Alopecia Areata', 'circle-dashed', null, 'Patients with certain types of alopecia are advised on wig fitting, a non-surgical method of treatment.'.$experts],
            ['hair-regain-concern', 'Dandruff', 'snowflake', null, 'Hair Regain Clinic deals with various hair-related problems, including dandruff.'],
            ['hair-regain-concern', 'Hair Concerns During Chemotherapy', 'ribbon', null, 'Patients undergoing chemotherapy are advised on wig fitting, a non-surgical method of treatment.'.$experts],
            ...array_map(fn (array $item): array => ['hair-regain-service', $item[0], $item[1], null, "{$item[0]} ".($item[2] ?? 'is')." one of the services at Hair Regain Clinic.{$experts}"], [
                ['Hair Bonding', 'link'], ['Hair Clipping', 'paperclip'], ['Hair Extensions', 'scissors', 'are'],
                ['Patches & Toppers for Women', 'sparkle', 'are'], ['Wigs for Cancer Patients', 'ribbon', 'are'],
            ]),
        ];

        return array_map(function (array $row): array {
            [$section, $name, $icon, $short, $description] = $row;

            return [
                'section' => $section, 'name' => $name, 'slug' => Str::slug($name === 'Alopecia Areata' ? "{$name} {$section}" : $name),
                'icon' => $icon, 'short_description' => $short, 'description' => $description, 'helpful_for' => $row[5] ?? null,
                'meta_description' => trim("{$name} at ".(self::CLINICS[$section] ?? 'Arogya Mantra').", Hadapsar, Pune. {$short}"),
            ];
        }, $rows);
    }
}
