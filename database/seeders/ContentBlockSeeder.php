<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

/**
 * Editable website copy. Text is based on the client's document "arogyamantra website.docx",
 * with spelling and grammar corrected and superlative claims ("best", "most prestigious") softened.
 * Blocks marked pending need client/doctor approval — see CLIENT_CONTENT_PENDING.md.
 */
class ContentBlockSeeder extends Seeder
{
    public function run(): void
    {
        $blocks = [
            // ---------------- HOME ----------------
            ['home', 'home.hero.eyebrow', 'Hero — small heading', 'text', "Dr. Maisekar's Arogya Mantra · Hadapsar, Pune", false],
            ['home', 'home.hero.title', 'Hero — headline', 'text', 'Ancient Wisdom. Modern Wellness.', false],
            ['home', 'home.hero.subtitle', 'Hero — introduction', 'textarea', 'A multispeciality Ayurvedic clinic where every patient receives individual care — blending the age-old wisdom of Ayurveda with modern science for health, skin and hair.', false],
            ['home', 'home.intro.title', 'Clinic introduction — heading', 'text', 'Healthier, happier and more complete — with the wisdom of Ayurveda', false],
            ['home', 'home.intro.body', 'Clinic introduction — text', 'textarea', "Arogya Mantra Multispeciality Clinic in Hadapsar, Pune, is led by Dr. Vrushali Maisekar. Each patient is given individual care with attention to detail, in a comfortable, well-equipped clinic.\n\nBlending ancient knowledge with modern science is what makes Arogya Mantra stand apart. Let us work together to make our lives healthier, happier and more complete with the age-old wisdom of Ayurveda.", false],
            ['home', 'home.doctor.summary', 'About Dr. Vrushali — homepage summary', 'textarea', 'Dr. Vrushali Maisekar is the primary consultant and pioneer of Arogya Mantra. She has practised under respected gurus of Ayurveda — the late A. V. Datar Shastri and Dr. Vivek Haldavnekar — and has worked in the skin department of KEM Hospital, Pune. She is actively involved in teaching and delivers lectures at national and international forums.', true],
            ['home', 'home.cta.title', 'Appointment banner — heading', 'text', 'Begin your journey to balanced health', false],
            ['home', 'home.cta.body', 'Appointment banner — text', 'textarea', 'Share a few details and our team will call you to understand your concern and schedule a consultation with Dr. Vrushali Maisekar.', false],

            // ---------------- WHY CHOOSE ----------------
            ['home', 'why.1.title', 'Why choose us — point 1 title', 'text', 'Doctor-founded organisation', false],
            ['home', 'why.1.body', 'Why choose us — point 1 text', 'textarea', 'Every treatment plan is guided by Dr. Vrushali Maisekar, a qualified Ayurvedic doctor.', false],
            ['home', 'why.2.title', 'Why choose us — point 2 title', 'text', 'Customised treatment for every individual', false],
            ['home', 'why.2.body', 'Why choose us — point 2 text', 'textarea', 'Assessment of your constitution (Prakriti), digestion (Agni) and root cause comes before any treatment.', false],
            ['home', 'why.3.title', 'Why choose us — point 3 title', 'text', 'Ancient knowledge, modern science', false],
            ['home', 'why.3.body', 'Why choose us — point 3 text', 'textarea', 'Classical Ayurveda and Panchakarma alongside well-equipped, modern skin and hair care facilities.', false],
            ['home', 'why.4.title', 'Why choose us — point 4 title', 'text', 'A tested brand for holistic health and hair care', false],
            ['home', 'why.4.body', 'Why choose us — point 4 text', 'textarea', 'Our own Ayurvedic preparations, and a dedicated Hair Regain clinic for wigs, patches and hair solutions.', false],

            // ---------------- ABOUT ----------------
            ['about', 'about.clinic.title', 'About the clinic — heading', 'text', 'About Arogya Mantra Multispeciality Clinic', false],
            ['about', 'about.clinic.body', 'About the clinic — text', 'textarea', "Arogya Mantra is a multispeciality Ayurvedic clinic in Hadapsar, Pune. The primary consultant and pioneer of the clinic is Dr. Vrushali Maisekar.\n\nEach patient at Arogya Mantra is given individual care with attention to detail, and our comfortable, well-equipped clinic is a place patients like to return to.\n\nBlending ancient knowledge with modern science is what makes Arogya Mantra stand apart. Let us work together to make our lives healthier, happier and more complete with the age-old wisdom of Ayurveda.", false],
            ['about', 'about.approach.title', 'Our approach — heading', 'text', 'Our Approach', false],
            ['about', 'about.approach.body', 'Our approach — text', 'textarea', "At Arogya Mantra, we believe in treating body, mind and soul as a whole.\n\n- A detailed history and assessment of your constitution (Prakriti Parikshan)\n- Naadi Pariksha (pulse examination)\n- Attention to Agni — digestion — which is pivotal to health\n- Identifying and treating the root cause, not only the symptoms\n- Minimum, carefully chosen medication\n- Relevant lifestyle changes for holistic, positive and long-term improvement", false],
            ['about', 'about.philosophy', 'Clinic philosophy (quote)', 'textarea', 'Each patient is given individual care with attention to detail. Blending ancient knowledge with modern science is what makes Arogya Mantra stand apart.', false],
            ['about', 'about.founders.intro', 'Founders — introduction', 'textarea', 'Arogya Mantra is a doctor-founded organisation, built by Dr. Vrushali Maisekar and Kailash Maisekar.', false],
            ['about', 'about.founders.vrushali', 'Founders — Dr. Vrushali Maisekar', 'textarea', 'Dr. Vrushali is an Ayurvedic doctor who has worked extensively in the field of Ayurveda, especially with hair patients. She runs a hair clinic where patients with male pattern baldness, female pattern hair loss or certain types of alopecia, and those undergoing chemotherapy, are advised on non-surgical options such as wig fitting.', true],
            ['about', 'about.founders.kailash', 'Founders — Kailash Maisekar', 'textarea', 'Co-founder of Arogya Mantra. (Profile to be provided by the client.)', true],

            // ---------------- DOCTOR ----------------
            ['doctor', 'doctor.name', 'Doctor — name', 'text', 'Dr. Vrushali Kailash Maisekar', false],
            ['doctor', 'doctor.title', 'Doctor — title line', 'text', 'Ayurvedic Consultant · Yoga Therapist · Founder, Arogya Mantra', true],
            ['doctor', 'doctor.photo', 'Doctor — photograph (upload)', 'image', '', true],
            ['doctor', 'doctor.intro', 'Doctor — introduction', 'textarea', 'Dr. Vrushali Maisekar is the primary consultant and pioneer of Arogya Mantra Multispeciality Clinic, Hadapsar. Her practice combines Panchabhoutik Chikitsa, Panchakarma, yoga therapy and Ayurvedic skin and hair care.', false],
            ['doctor', 'doctor.education', 'Educational background', 'textarea', 'Bachelor of Ayurvedic Medicine and Surgery (BAMS).', true],
            ['doctor', 'doctor.mentors', 'Mentors', 'textarea', 'She has practised under respected and learned gurus of Ayurveda — the late Vaidya A. V. Datar Shastri, who pioneered Panchabhoutik Chikitsa, and Dr. Vivek Haldavnekar.', false],
            ['doctor', 'doctor.experience', 'Professional experience', 'textarea', "She has worked in the skin department of KEM Hospital, Pune.\n\nWith long experience in Ayurvedic skin, hair and wellness care, she has specially prepared Arogya Mantra's own range of Ayurvedic products.", true],
            ['doctor', 'doctor.yoga', 'Yoga expertise', 'textarea', 'Dr. Vrushali specialises in yoga therapy. She has cleared the Yoga Certification Board (YCB) Level 6 examination conducted under the Ministry of AYUSH.', true],
            ['doctor', 'doctor.teaching', 'Teaching and lectures', 'textarea', 'She is actively involved in teaching and delivers lectures at national and international forums.', true],
            ['doctor', 'doctor.awards', 'Awards and achievements', 'textarea', 'She has received various awards for her presentations and her contribution towards Ayurveda. (Award names, years and awarding bodies to be provided by the client.)', true],
            ['doctor', 'doctor.registration', 'Registration number (shown only when filled)', 'text', '', true],

            // ---------------- TREATMENT PAGES ----------------
            ['treatments', 'panchabhoutik.intro', 'Panchabhoutik Chikitsa — introduction', 'textarea', "Panchabhoutik Chikitsa is a branch of Ayurveda that takes the five basic elements — Prithvi, Jal, Agni, Vayu and Akash (Earth, Water, Fire, Air and Space) — as the basis of treatment. It is a method pioneered by the late Vaidya A. V. Datar Shastri.\n\nIt is a simplified way of treating patients with the minimum dosage of medicine.", false],
            ['treatments', 'panchabhoutik.agni', 'Panchabhoutik — Agni & digestion', 'textarea', 'Agni — digestion — plays a vital role in maintaining the harmony and health of the body. Hence, treating Agni is pivotal to treating every patient and is the crux of Panchabhoutik Chikitsa.', false],
            ['treatments', 'panchabhoutik.assessment', 'Panchabhoutik — assessment', 'textarea', 'Constitution assessment (Prakriti Parikshan), Naadi Pariksha (pulse examination) and treating the root cause are other important aspects of Panchabhoutik Chikitsa.', false],
            ['treatments', 'panchakarma.intro', 'Panchakarma — introduction', 'textarea', 'Panchakarma is the classical Ayurvedic system of purification and rejuvenation. Preparatory therapies such as Snehan and Swedan are followed, where appropriate, by cleansing procedures. Every Panchakarma plan is decided by the doctor after a consultation.', true],
            ['treatments', 'yoga.intro', 'Yoga Therapy — introduction', 'textarea', "At Arogya Mantra, we believe in treating body, mind and soul as a whole. Yoga teaches the balance of every aspect of life.\n\nDr. Vrushali specialises in yoga therapy and conducts special batches designed around specific health needs.", false],
            ['treatments', 'yoga.philosophy', 'Yoga — philosophy text', 'textarea', '"Yoga Samatvam Uchyate" — Yoga is balance: equanimity of mind. (Bhagavad Gita 2.48)', false],

            // ---------------- SKINERGY / HAIR REGAIN ----------------
            ['skinergy', 'skinergy.tagline', 'Skinergy — tagline', 'text', 'The Soundarya Mantra', false],
            ['skinergy', 'skinergy.intro', 'Skinergy — introduction', 'textarea', "At Skinergy, we address skin and cosmetology concerns such as pimples, pigmentation, under-eye dark circles, skin sagging, hair loss and dandruff.\n\nThe clinic is equipped with a range of modern and Ayurvedic equipment. A detailed history, a skin analysis and a precise diagnosis of the problem and its cause come first. The treatment is then planned and explained to the patient.\n\nRelevant changes in lifestyle bring holistic, positive and long-term improvement in the health and beauty of an individual.", false],
            ['skinergy', 'skinergy.products', 'Skinergy — products note', 'textarea', 'Drawing on 25 years of experience, Dr. Vrushali has specially prepared Ayurvedic products to cater to the needs of skin, hair and overall wellness.', true],
            ['hair-regain', 'hair_regain.intro', 'Hair Regain — introduction', 'textarea', "Hair Regain Clinic deals with various hair-related problems — hair loss, balding in men and women, alopecia areata and dandruff.\n\nWe have over 10 years of experience with men's and women's hair wigs and patches, a wide range of pocket-friendly wigs and a customer-oriented approach. Our hair experts examine your hair, counsel you and suggest the best possible options for a natural look.", true],
            ['hair-regain', 'hair_regain.motto', 'Hair Regain — motto', 'textarea', 'Our motto is happy, satisfied and carefree customers, with a natural look for every client. Our experienced team helps you through counselling, trial and fitting, using advanced techniques and affordable wigs.', false],
            ['hair-regain', 'hair_regain.why', 'Hair Regain — why choose a wig (one per line)', 'textarea', "Quick makeover\nPainless — no scars, no stitches, no medicines\nNo side effects from medication\nPocket-friendly\nEasy to maintain\nNo restrictions on lifestyle", false],

            // ---------------- LEGAL (drafts) ----------------
            ['legal', 'legal.privacy', 'Privacy policy', 'textarea', "DRAFT — to be reviewed and approved by the clinic before launch.\n\n## Information we collect\nWhen you book an appointment, send an enquiry or place an order, we collect the details you provide, such as your name, phone number, email address, delivery address and the message you send us.\n\n## How we use it\nWe use your information only to respond to your enquiry, arrange consultations, process and deliver orders, and meet legal obligations. We do not sell your personal information.\n\n## Health information\nAny health details you share are treated as confidential and are used only for your care.\n\n## Contact\nFor any privacy questions, please contact the clinic.", true],
            ['legal', 'legal.terms', 'Terms and conditions', 'textarea', "DRAFT — to be reviewed and approved by the clinic before launch.\n\nInformation on this website is for general awareness and is not a substitute for a personal consultation. Treatment decisions are made only after a consultation with the doctor.\n\nProduct prices, availability and offers may change without notice. Orders are subject to acceptance and availability.", true],
            ['legal', 'legal.shipping', 'Shipping policy', 'textarea', "DRAFT — awaiting the clinic's shipping policy.\n\nDelivery areas, timelines and charges will be published here once confirmed.", true],
            ['legal', 'legal.refund', 'Return and refund policy', 'textarea', "DRAFT — awaiting the clinic's return and refund policy.\n\nThe conditions for returns, replacements and refunds will be published here once confirmed.", true],
            ['legal', 'legal.disclaimer', 'Medical disclaimer (footer)', 'textarea', 'Information on this website is for general awareness only and is not a substitute for a personal medical consultation. Results vary from person to person.', false],
        ];

        foreach ($blocks as $i => [$group, $key, $label, $type, $value, $pending]) {
            ContentBlock::updateOrCreate(['key' => $key], compact('group', 'label', 'type', 'value') + ['is_pending' => $pending, 'sort_order' => $i]);
        }
    }
}
