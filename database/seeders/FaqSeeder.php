<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        // [section, question, answer, is_sample]  — hair-regain FAQs are the client's own text.
        $rows = [
            ['hair-regain', 'What are the types of wigs?', 'Wigs are made of natural or synthetic hair. The base of the wig can be cotton or a synthetic material. The colour and texture of hair come in varying forms — soft silky hair, wavy hair and different colours.', false],
            ['hair-regain', 'How long does a wig last?', 'The life of a wig depends on the quality of the material used, and on how it is handled and maintained. Well-maintained wigs last longer.', false],
            ['hair-regain', 'Is it safe to wear a wig?', 'Yes, it is safe to wear a wig provided you do not have any skin problem or allergy. Our experts can guide you about it.', false],
            ['hair-regain', 'Can I wear a wig on my own?', 'Women can usually wear a wig on their own. Men may require help with certain methods of application.', false],
            ['hair-regain', 'Is a consultation needed before buying a wig or patch?', 'We recommend a consultation so our hair experts can examine, counsel and suggest the option that gives you the most natural look.', true],

            ['general', 'Do I need an appointment?', 'Yes. Please send an appointment request online or call the clinic. Our team will call you to confirm a suitable date and time.', true],
            ['general', 'Is my appointment confirmed when I submit the form?', 'No. Submitting the form sends us an enquiry. Your appointment is confirmed only when our team calls or messages you to confirm the date and time.', false],
            ['general', 'Where is the clinic located?', 'Arogya Mantra is located in Hadapsar, Pune, Maharashtra. The full address and map are on our Contact page.', true],

            ['panchakarma', 'Is Panchakarma suitable for everyone?', 'Panchakarma procedures are planned only after a consultation with the doctor, who decides which therapies are suitable for you.', true],
            ['panchakarma', 'How many sessions are needed?', 'The number and type of sessions depend on your condition and the doctor\'s assessment.', true],
            ['panchabhoutik', 'What is Panchabhoutik Chikitsa?', 'It is a branch of Ayurveda that takes the five basic elements — Earth, Water, Fire, Air and Space — as the basis of treatment, with minimum dosage of medicines. It was pioneered by Late Vaidya A. V. Datar Shastri.', false],
            ['yoga', 'How do I join a special yoga batch?', 'Send an enquiry selecting "Yoga Therapy" and mention the batch you are interested in. Our team will share the timings.', true],
            ['skinergy', 'What happens at the first Skinergy visit?', 'A detailed history, skin analysis and diagnosis of the problem and its cause are done first. The treatment is then planned and explained to you.', false],
            ['skinergy', 'Will I need lifestyle changes?', 'Relevant changes in lifestyle bring a holistic, positive and long-term improvement in health and beauty, so the doctor may suggest some.', false],

            ['shop', 'Do you offer Cash on Delivery?', 'Cash on Delivery is available. Online payment will be enabled soon.', true],
            ['shop', 'How long does delivery take?', 'Delivery timelines will be published in our shipping policy once confirmed by the clinic.', true],
        ];
        foreach ($rows as $i => [$section, $q, $a, $sample]) {
            Faq::updateOrCreate(['section' => $section, 'question' => $q], ['answer' => $a, 'sort_order' => $i, 'is_published' => true, 'is_sample' => $sample]);
        }
    }
}
