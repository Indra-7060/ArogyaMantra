<?php

namespace App\Support;

/**
 * Detailed starting copy for the program pages: points for each part, how the program runs, who it is for,
 * daily habits, a safety note and FAQs. Staff edit it under Admin → Website content → Programs and Admin → FAQs
 * (added by ProgramDetailsSeeder). General guidance only: no promised results, prices or named medicines.
 */
class ProgramDetails
{
    /**
     * `points` follows the order of the program's items in Programs::ALL.
     *
     * @var array<string, array{points: list<list<string>>, steps_title: string, steps_text: string, steps: list<array{0: string, 1: string}>, suits: list<string>, habits_title: string, habits: list<string>, note: string, faqs: list<array{0: string, 1: string}>}>
     */
    public const ALL = [
        'bride-and-bridegroom' => [
            'points' => [
                ['Care for pimples, pigmentation and dark circles', 'Skin brightening and rejuvenation treatments', 'A simple home routine for your skin type'],
                ['Care for hair fall, dandruff and early greying', 'Oiling and washing routine for your scalp', 'Patch and wig options at Hair Regain, if you need them'],
                ['A steady approach instead of a crash diet', 'Meals planned around your work and family routine', 'Regular follow-up of your weight and energy'],
                ['Snehan and Swedan as preparation', 'Main therapies only where the doctor finds them suitable', 'Rest and a light diet planned after the therapy'],
                ['Which products suit your skin and which to avoid', 'Trying products well before the wedding day', 'Removing make-up and caring for your skin after functions'],
                ['Asanas and Pranayama for everyday practice', 'Relaxation for better rest during a busy time', 'Space to talk about stress and new beginnings'],
            ],
            'steps_title' => 'How your six months can be planned',
            'steps_text' => 'An example of how the program can run. The doctor sets the actual order and timing around your needs and your wedding date.',
            'steps' => [
                ['Month 1 — Understand', 'Consultation, skin and hair assessment, and a look at your diet, sleep and routine. Your plan is prepared.'],
                ['Months 2–3 — Prepare', 'Diet and yoga become a habit. Panchakarma is planned in this period if the doctor advises it.'],
                ['Months 4–5 — Care', 'Skin and hair treatments continue, with cosmetic counselling and regular follow-up.'],
                ['Month 6 — Get ready', 'Gentle care, rest and relaxation. Nothing new is tried on the skin just before the wedding.'],
            ],
            'suits' => ['Brides and bridegrooms, together or individually', 'Couples whose wedding is about six months away', 'Anyone with skin, hair or weight concerns before the wedding', 'Those feeling tired or stressed by the preparations'],
            'habits_title' => 'Simple habits until the wedding',
            'habits' => ['Sleep and wake at regular times', 'Eat fresh, home-cooked meals at fixed times', 'Drink enough water through the day', 'Protect your skin from strong sun', 'Avoid testing many new products together', 'Keep a few quiet minutes for yourself every day'],
            'note' => 'Tell the doctor about any allergies, medicines, skin conditions or pregnancy before you begin. Results differ from person to person.',
            'faqs' => [
                ['When should we start the Bride & Bridegroom Program?', 'The program is planned over six months, so it is best to meet the doctor about six months before the wedding. If your date is closer, the doctor will tell you what can be done comfortably in the time you have.'],
                ['Can the bride or the bridegroom join alone?', 'Yes. The program is for the bride, the bridegroom or both. Each person gets an individual plan.'],
                ['Is Panchakarma necessary for everyone in the program?', 'No. The doctor decides after a consultation whether Panchakarma suits you, which therapy to choose and when to do it.'],
                ['Can treatments be done in the last week before the wedding?', 'New treatments and products are best avoided just before the wedding, because skin needs time to settle. The doctor plans the last weeks with gentle care only.'],
                ['Can the program be planned around our work and shopping schedule?', 'Tell us about your timings when you enquire. Our team will discuss suitable appointment dates with you.'],
            ],
        ],
        'womens-health' => [
            'points' => [
                ['Listening to your symptoms, such as hot flushes, poor sleep or mood changes', 'Support for irritability, worry and low energy', 'Guidance for the family on how to help'],
                ['Gentle asanas for flexibility and strength', 'Pranayama and relaxation for calm and sleep', 'Practice you can continue at home after the month'],
                ['Care for dryness, pigmentation and signs of ageing', 'Care for thinning or dry hair', 'Ayurvedic skin and hair products that suit you'],
                ['Help with bloating, acidity and constipation', 'Freshly cooked, easy-to-digest meals', 'Regular meal times and mindful eating'],
                ['Calcium-rich foods such as milk, ragi, sesame and leafy vegetables', 'Walking and strengthening movement', 'Safe time in sunlight for vitamin D'],
            ],
            'steps_title' => 'How the program works',
            'steps_text' => 'Every woman experiences menopause differently, so the program begins by understanding you.',
            'steps' => [
                ['Consultation', 'The doctor discusses your symptoms, menstrual and medical history, medicines, sleep and mood.'],
                ['Your plan', 'Diet, daily routine and yoga are planned for your age, constitution and health.'],
                ['One month of yoga', 'Guided practice builds up gradually, at a pace that is comfortable for you.'],
                ['Review', 'The doctor reviews how you feel and advises what to continue at home.'],
            ],
            'suits' => ['Women approaching menopause, with irregular periods', 'Women going through or past menopause', 'Those troubled by hot flushes, disturbed sleep or mood changes', 'Women who want to look after their digestion and bones'],
            'habits_title' => 'Daily habits that support you',
            'habits' => ['Walk every day and stay active', 'Wear light clothes and keep the bedroom cool', 'Cut down on very spicy food, tea and coffee if they bring on hot flushes', 'Include calcium-rich foods in your meals', 'Keep a fixed time for sleep', 'Share how you feel with someone you trust'],
            'note' => 'See a doctor promptly if you have any bleeding after menopause, very heavy bleeding, or low mood that does not lift. Do not stop any prescribed medicine on your own.',
            'faqs' => [
                ['What is menopause called in Ayurveda?', 'It is called Rajonivritti, which means the natural end of menstruation. Ayurveda sees it as a stage of life and not as a disease.'],
                ['I have never done yoga. Can I join?', 'Yes. The practice begins with gentle movements and is adapted to your age, fitness and any joint or health problem you have.'],
                ['Can I join if I still get my periods?', 'Yes. Changes often begin some years before periods stop. The doctor will advise what suits your stage.'],
                ['Can I continue my regular medicines or hormone treatment?', 'Do not stop or change any medicine on your own. Bring your prescriptions and reports to the consultation so that the plan can take them into account.'],
                ['Why is bone health part of the program?', 'Bones can lose strength faster after menopause as oestrogen levels fall. Diet, sunlight and regular weight-bearing exercise help you look after them. The doctor may also advise tests.'],
            ],
        ],
        'weight-loss' => [
            'points' => [
                ['Understanding your appetite, digestion and bowel habits', 'Light, warm and freshly cooked meals to begin', 'Fixed meal times and an early dinner'],
                ['Familiar home food in the right portions', 'Fewer sugary, fried and packaged foods', 'No crash diets and no skipping meals'],
                ['Walking and yoga to begin, increased step by step', 'Strengthening movement to maintain muscle', 'Adapted for knee, back or other health problems'],
                ['Assessment before any therapy is chosen', 'Preparation, main therapy and recovery planned together', 'Diet guidance during and after the therapy'],
                ['Pranayama and meditation for a quieter mind', 'Noticing eating out of boredom or emotion', 'Less screen time, especially at meals and bedtime'],
                ['Regular sleep, as tiredness can increase hunger', 'Short breaks and breathing during the day', 'Realistic goals that do not add pressure'],
            ],
            'steps_title' => 'Your plan, step by step',
            'steps_text' => 'Each step prepares you for the next. The doctor decides the pace and adjusts the plan at follow-up.',
            'steps' => [
                ['Assess', 'Your weight, medical history, constitution, food habits, sleep and stress are discussed.'],
                ['Reset', 'Meal times and food are corrected first, with attention to digestion.'],
                ['Build', 'Exercise, yoga and relaxation are added. Cleansing therapy is planned if it suits you.'],
                ['Maintain', 'Regular follow-up helps turn the changes into habits you can keep.'],
            ],
            'suits' => ['Adults who want to lose weight in a steady way', 'Those who regain weight after stopping a diet', 'People with long sitting hours or irregular meals', 'Those whose weight is linked with stress or poor sleep'],
            'habits_title' => 'Small changes that help',
            'habits' => ['Eat slowly and stop before you feel too full', 'Fill a good part of your plate with vegetables', 'Finish dinner early', 'Take a short walk after meals', 'Replace sugary drinks with water', 'Keep a simple record of food and activity'],
            'note' => 'Tell the doctor if you have diabetes, thyroid, heart or kidney disease, are pregnant or breastfeeding, or take regular medicines. Results differ from person to person.',
            'faqs' => [
                ['How much weight will I lose?', 'This differs from person to person, so we do not promise a number. The aim is steady, healthy change. The doctor will discuss a realistic goal with you.'],
                ['Will I have to stop eating rice or chapati?', 'Not necessarily. The plan is based on regular home food, with changes in quantity, timing and combination to suit you.'],
                ['Is Panchakarma compulsory for weight loss?', 'No. It is advised only when the doctor finds it suitable for you. Diet, exercise and routine remain the base of the plan.'],
                ['Can I join if I have thyroid problems or diabetes?', 'Please tell the doctor and bring your reports and prescriptions. The plan has to take your condition into account, and you should not stop your medicines on your own.'],
                ['How long does the program take?', 'It depends on your goal, your health and how your body responds. The doctor will explain the expected duration at your consultation.'],
            ],
        ],
    ];
}
