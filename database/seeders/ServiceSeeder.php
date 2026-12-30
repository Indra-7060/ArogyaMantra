<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Treatments & services. Panchakarma, Panchabhoutik and Yoga text comes from the client's document.
 * Skinergy services/facilities and Hair Regain items were provided as names only — their descriptions
 * are neutral, non-claim placeholders and every row is flagged needs_review for the doctor's approval.
 */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $assess = ' Suitability, the number of sessions and the exact plan are decided only after a consultation with the doctor.';

        $rows = [
            // ---------- Panchakarma (client text) ----------
            ['panchakarma', 'Snehan', 'Administration of oils and ghee, externally and internally.', "Snehan is the administration of medicated oils and ghee — externally and internally. It prepares the body for further Panchakarma procedures.\n\nIt helps in moving toxins towards the gut, making it easier to eliminate them through the nearest external opening.", 'Preparation for cleansing procedures (Vaman, Virechan)', 'droplet'],
            ['panchakarma', 'Abhyanga', 'Massage with different medicated oils.', "Abhyanga is a massage with different medicated oils, chosen according to the individual.\n\nAlong with Snehan, it helps in moving toxins towards the gut for easier elimination, and is very pleasing in itself.", 'Relaxation; preparation for Panchakarma', 'hand'],
            ['panchakarma', 'Swedan', 'Therapeutic sweating by steaming or fomentation.', "Swedan is done by various methods such as steaming and fomentation. It usually follows Snehan and Abhyanga.\n\nLike Snehan, it is a very pleasing therapy in itself.", 'Preparation for cleansing procedures', 'cloud'],
            ['panchakarma', 'Shirodhara', 'Medicated liquids gently poured over the forehead in a continuous stream.', "In Shirodhara, medicated oils, kashayas (decoctions), medicated milk or buttermilk are gently poured over the head in a continuous stream.\n\nIt is extremely soothing, very pleasing and rejuvenating.", "Sleeplessness\nStress\nHair loss", 'waves'],
            ['panchakarma', 'Sarvanga Dhara', 'Lukewarm medicated decoctions or oils poured over the whole body.', 'Similar to Shirodhara — here lukewarm kashayam (decoction) or medicated oils are poured all over the body.', "Relief from pain\nCertain skin conditions", 'waves'],
            ['panchakarma', 'Vaman', 'A cleansing process of therapeutic emesis, done after Snehan and Swedan.', 'Vaman is a cleansing process. It follows Snehan and Swedan, and involves inducing vomiting after consuming specific medicines, under medical supervision.', "Asthma\nCertain skin conditions", 'sparkles'],
            ['panchakarma', 'Virechan', 'A cleansing process in which doshas are eliminated through the stools.', 'Virechan is a cleansing process in which doshas are removed from the body through stools, by consuming Ayurvedic medicines under medical supervision.', "Certain digestive disorders\nCertain skin diseases", 'leaf'],
            ['panchakarma', 'Basti', 'Ayurvedic medicines given as kashaya or oils through the anal passage.', 'Basti is considered half of the treatment in Ayurveda. It involves administering Ayurvedic medicines in the form of kashaya or oils through the anal passage.', "Various types of pain\nConstipation\nUlcerative colitis", 'flask-conical'],
            ['panchakarma', 'Rakta Mokshan', 'Bloodletting through a vein or with leech therapy (Jalouka).', 'Rakta Mokshan is bloodletting — impure blood is let out through a vein or with the help of leech therapy (Jalouka).', "Pimples\nSkin disorders\nPain relief\nPoisoning", 'heart-pulse'],
            ['panchakarma', 'Nasya', 'Ayurvedic medicines administered through the nose.', "Nasya means administering Ayurvedic medicines through the nose. Ayurveda considers the nose an easy gateway to the head (Shira).\n\nDifferent types of Nasya are chosen according to the condition of the patient.", "Hair fall and hair-related problems\nHeadache\nChronic cold\nStress\nGeneral wellness", 'wind'],

            // ---------- Panchabhoutik conditions (client text) ----------
            ['panchabhoutik', 'Digestive Conditions', 'Constipation, acidity, colitis, liver disorders, piles and fissure.', 'Treating Agni — digestion — is the crux of Panchabhoutik Chikitsa.', "Constipation\nAcidity\nColitis\nLiver disorders\nPiles\nFissure", 'salad'],
            ['panchabhoutik', "Women's Health (Gynaecological)", 'Irregular menses, excessive menstrual flow, PCOD and infertility.', 'Gynaecological conditions treated at Arogya Mantra.', "Irregular menstruation\nExcessive menstrual flow\nPCOD\nInfertility", 'flower-2'],
            ['panchabhoutik', 'Skin & Hair Conditions', 'Pimples, allergies, eczema, psoriasis, hair loss and premature greying.', 'Skin and hair conditions treated at Arogya Mantra.', "Pimples\nAllergies\nEczema\nPsoriasis\nHair loss\nPremature greying", 'sparkle'],

            // ---------- Yoga batches (client text: batch names) ----------
            ['yoga', 'Yoga for PCOD', 'A special yoga batch for women with PCOD.', 'A special yoga batch conducted by Dr. Vrushali Maisekar for women with PCOD. Batch timings and duration will be shared on enquiry.', null, 'flower'],
            ['yoga', 'Yoga for Menopause', 'A special yoga batch for women during menopause.', 'A special yoga batch for women going through menopause. Batch timings and duration will be shared on enquiry.', null, 'moon'],
            ['yoga', 'Face Yoga', 'A special face yoga batch.', 'A special face yoga batch. Batch timings and duration will be shared on enquiry.', null, 'smile'],
            ['yoga', 'Yoga for Weight Loss', 'A special yoga batch focused on weight management.', 'A special yoga batch for weight loss. Batch timings and duration will be shared on enquiry.', null, 'activity'],

            // ---------- Skinergy services (names from client; neutral descriptions) ----------
            ['skin', 'Skin Rejuvenation', 'Treatments to refresh dull, tired-looking skin.', 'Skin rejuvenation at Skinergy begins with a detailed history and skin analysis.'.$assess, null, 'sparkles'],
            ['skin', 'Skin Brightening', 'Care for uneven tone and pigmentation.', 'Skin brightening care for concerns such as pigmentation and uneven tone.'.$assess, null, 'sun'],
            ['skin', 'Acne Treatment', 'Assessment and treatment for pimples and acne.', 'Acne treatment begins with identifying the cause through history and skin analysis.'.$assess, null, 'scan-face'],
            ['skin', 'Scar Treatment', 'Treatment options for acne and other scars.', 'Scar treatment options are chosen according to the type and depth of the scar.'.$assess, null, 'eraser'],
            ['skin', 'Skin Ageing', 'Care for fine lines, sagging and signs of ageing.', 'Care for signs of skin ageing such as fine lines and skin sagging.'.$assess, null, 'hourglass'],
            ['skin', 'Mole, Skin Tag & Wart Removal', 'Removal of moles, skin tags and warts.', 'Removal of moles, skin tags and warts after examination by the doctor.'.$assess, null, 'circle-dot'],
            ['skin-hair', 'Hair Fall', 'Assessment and treatment of hair fall.', 'Hair fall treatment begins with understanding its cause.'.$assess, null, 'droplets'],
            ['skin-hair', 'Hair Greying', 'Care for premature greying of hair.', 'Care for premature greying of hair.'.$assess, null, 'palette'],
            ['skin-hair', 'Alopecia Areata', 'Treatment for patchy hair loss (alopecia areata).', 'Assessment and treatment for alopecia areata.'.$assess, null, 'circle-dashed'],
            ['skin-hair', 'Baldness', 'Treatment options for male and female pattern hair loss.', 'Treatment options for baldness, including male and female pattern hair loss.'.$assess, null, 'user-round'],

            // ---------- Skinergy facilities (names from client) ----------
            ['facility', 'Panchakarma Treatments', 'Classical Ayurvedic purification therapies.', 'Classical Panchakarma therapies are available at the clinic. See our Panchakarma page for details.', null, 'leaf'],
            ['facility', 'Raktamokshan', 'Ayurvedic bloodletting therapy.', 'Raktamokshan (bloodletting) is a classical Ayurvedic procedure.'.$assess, null, 'heart-pulse'],
            ['facility', 'Jalouka (Leech Therapy)', 'Leech therapy — a method of Raktamokshan.', 'Jalouka is a classical form of Raktamokshan using medicinal leeches.'.$assess, null, 'bug'],
            ['facility', 'Chemical Peels', 'Controlled exfoliating peels for the skin.', 'Chemical peels involve the controlled application of a peeling solution to the skin.'.$assess, null, 'layers'],
            ['facility', 'TCA CROSS', 'A focused technique used for certain types of scars.', 'TCA CROSS is a focused technique used for certain types of scars.'.$assess, null, 'crosshair'],
            ['facility', 'Derma Pen', 'Microneedling with a derma pen device.', 'Derma pen is a microneedling device.'.$assess, null, 'pen-tool'],
            ['facility', 'Mesotherapy', 'Delivery of active solutions into the skin or scalp.', 'Mesotherapy delivers active solutions into the skin or scalp.'.$assess, null, 'syringe'],
            ['facility', 'PRP', 'Platelet-rich plasma therapy for skin and hair.', 'PRP (platelet-rich plasma) therapy uses a preparation from the patient\'s own blood.'.$assess, null, 'test-tube'],
            ['facility', 'GFC', 'Growth factor concentrate therapy.', 'GFC (growth factor concentrate) therapy.'.$assess, null, 'test-tubes'],
            ['facility', 'Exosomes', 'Exosome-based skin and hair therapy.', 'Exosome-based therapy for skin and hair.'.$assess, null, 'atom'],
            ['facility', 'Hair Removal Laser', 'Laser hair reduction.', 'Laser hair removal for unwanted hair.'.$assess, null, 'zap'],
            ['facility', 'CO2 Laser', 'Fractional CO2 laser procedures.', 'CO2 laser procedures for selected skin concerns.'.$assess, null, 'zap'],
            ['facility', 'Microneedling Radiofrequency', 'Microneedling combined with radiofrequency (MNRF).', 'Microneedling radiofrequency (MNRF) combines microneedling with radiofrequency energy.'.$assess, null, 'radio'],
            ['facility', 'HIFU', 'High-intensity focused ultrasound.', 'HIFU (high-intensity focused ultrasound) for selected skin concerns.'.$assess, null, 'audio-waveform'],

            // ---------- Hair Regain ----------
            ['hair-regain-concern', 'Hair Loss', 'Understanding and managing hair loss.', 'Hair Regain Clinic deals with various hair-related problems, including hair loss.', null, 'droplets'],
            ['hair-regain-concern', 'Male Pattern Baldness', 'Non-surgical options for men.', 'Patients with male pattern baldness are advised on non-surgical options such as hair patches and wig fitting.', null, 'user-round'],
            ['hair-regain-concern', 'Female Pattern Hair Loss', 'Non-surgical options for women.', 'Patients with female pattern hair loss are advised on options such as patches and toppers.', null, 'user-round'],
            ['hair-regain-concern', 'Alopecia Areata', 'Support and solutions for alopecia.', 'Assessment and wig solutions for alopecia.', null, 'circle-dashed'],
            ['hair-regain-concern', 'Dandruff', 'Care for dandruff and scalp concerns.', 'Assessment and care for dandruff.', null, 'snowflake'],
            ['hair-regain-concern', 'Hair Concerns During Chemotherapy', 'Comfortable wigs for patients undergoing chemotherapy.', 'Patients undergoing chemotherapy are counselled about comfortable wig options with care and sensitivity.', null, 'ribbon'],
            ['hair-regain-service', 'Hair Bonding', 'Hair bonding service.', 'Hair bonding is a non-surgical method of attaching a hair system.'.$assess, null, 'link'],
            ['hair-regain-service', 'Hair Clipping', 'Clip-on hair systems.', 'Hair clipping uses clips to attach a hair system, allowing it to be removed easily.'.$assess, null, 'paperclip'],
            ['hair-regain-service', 'Hair Extensions', 'Extensions for length and volume.', 'Hair extensions add length and volume.'.$assess, null, 'scissors'],
            ['hair-regain-service', 'Patches & Toppers for Women', 'Patches and toppers for thinning hair.', 'Patches and toppers for women with thinning hair.'.$assess, null, 'sparkle'],
            ['hair-regain-service', 'Wigs for Cancer Patients', 'Wigs for patients undergoing cancer treatment.', 'Wigs for patients undergoing cancer treatment, chosen with comfort in mind.'.$assess, null, 'ribbon'],
        ];

        foreach ($rows as $i => [$section, $name, $short, $desc, $helpful, $icon]) {
            Service::updateOrCreate(['slug' => Str::slug($name === 'Alopecia Areata' ? "{$name} {$section}" : $name)], [
                'section' => $section, 'name' => $name, 'short_description' => $short, 'description' => $desc,
                'helpful_for' => $helpful, 'icon' => $icon, 'sort_order' => $i, 'is_published' => true,
                'needs_review' => true, 'meta_description' => $short,
            ]);
        }
    }
}
