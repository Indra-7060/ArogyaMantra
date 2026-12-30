<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

/**
 * The guide sections (heading, introduction and three lists) of the Yoga Therapy, Skinergy and Hair Regain pages, and the
 * visit steps of each department, as editable blocks (Admin → Website content). Only adds blocks that do not exist yet, so it
 * is safe to run on the live site. Also spells the Panchakarma therapies the way the clinic does (Vaman, not Vamana), but
 * only where the text is still exactly as it was first added.
 */
class PageGuidesSeeder extends Seeder
{
    /**
     * @var array<string, array{group: string, name: string, heading: string, intro: string, lists: list<array{0: string, 1: list<string>}>}>
     */
    public const GUIDES = [
        'yoga.guide' => [
            'group' => 'treatments', 'name' => 'Yoga — guide',
            'heading' => 'What is yoga therapy?',
            'intro' => 'Yoga therapy uses postures, breathing and relaxation as supportive care for a particular health need. Your health, age and comfort are understood first, and the practice is adapted to you rather than the other way round.',
            'lists' => [
                ['How it may help', ['Better strength, flexibility and balance', 'Less stiffness in the back, neck and joints', 'A calmer mind and better sleep', 'Support for weight and hormonal health', 'More energy through the day', 'A steady habit of exercise']],
                ['Who can join', ['Beginners, at any level of fitness', 'Women with PCOD or irregular cycles', 'Women before, during or after menopause', 'Adults who want to manage their weight', 'People with long sitting hours or stress', 'Anyone who wants to learn face yoga']],
                ['Before your first session', ['Tell us about surgery, pregnancy, blood pressure or joint pain', 'Come on an empty stomach or a few hours after a meal', 'Wear loose, comfortable clothes', 'Move within your comfort and never force a posture', 'Rest if you feel unwell', 'Continue your prescribed medicines']],
            ],
        ],
        'skinergy.skin_treatments.guide' => [
            'group' => 'skinergy', 'name' => 'Skin Treatments — guide',
            'heading' => 'Getting the best from your skin treatment',
            'intro' => 'Good results come from the right diagnosis, a treatment that suits your skin type and simple care at home. These points help before, during and after any skin treatment.',
            'lists' => [
                ['Before you come', ['Note when the problem began and what makes it worse', 'Bring the creams and medicines you use, or their names', 'Tell us about allergies, cold sores or raised scars', 'Tell us if you are pregnant or breastfeeding', 'Avoid bleaching or waxing just before your visit']],
                ['During your treatment', ['One change at a time, so that your skin can adjust', 'Procedures only after an assessment', 'Extra care to avoid dark patches on Indian skin', 'Ayurvedic care and diet advice where helpful', 'Progress checked at follow-up visits']],
                ['Everyday skin care', ['Mild cleanser twice a day', 'Moisturiser to suit your skin type', 'Broad-spectrum sunscreen every morning', 'No picking, scrubbing or steroid creams', 'Regular sleep, water and fresh food']],
            ],
        ],
        'skinergy.hair_treatments.guide' => [
            'group' => 'skinergy', 'name' => 'Hair Treatments — guide',
            'heading' => 'Finding the cause comes first',
            'intro' => 'Hair fall, greying and bald patches can look alike but have different causes. The treatment is planned only after the scalp, your health and your routine have been looked at.',
            'lists' => [
                ['What we look at', ['The pattern of thinning and the health of the scalp', 'Recent illness, fever, surgery or childbirth', 'Diet, sleep and stress', 'Periods, thyroid and family history', 'Medicines and hair products you use']],
                ['How we may help', ['Advice on food, routine and hair care', 'Blood tests when they are needed', 'Ayurvedic care such as Nasya or Shirodhara', 'Scalp treatments such as PRP, GFC or mesotherapy', 'Hair Regain options for advanced hair loss']],
                ['Good hair habits', ['Wash regularly with a mild shampoo', 'Be gentle with wet hair', 'Eat enough protein and iron', 'Avoid tight hairstyles and frequent heat', 'Give any treatment several months to work']],
            ],
        ],
        'skinergy.facilities.guide' => [
            'group' => 'skinergy', 'name' => 'Advanced Facilities — guide',
            'heading' => 'Before and after a procedure',
            'intro' => 'Every procedure has its own instructions, given on its page and at the clinic. These points apply to most of them.',
            'lists' => [
                ['Tell the doctor first', ['Pregnancy or breastfeeding', 'Blood thinners or a bleeding disorder', 'Diabetes, heart disease or a pacemaker', 'Cold sores, active infection or keloids', 'Allergies and all medicines you take']],
                ['On the day', ['Eat a light meal unless told otherwise', 'Come with a clean face or scalp', 'Keep some extra time and do not rush', 'Ask about anything that is not clear', 'Tell us at once if something hurts']],
                ['Afterwards', ['Follow the written or spoken advice you are given', 'Protect treated skin from the sun', 'Avoid heavy exercise and hot baths for a short time', 'Do not pick scabs or flakes', 'Call the clinic about fever, pus, spreading redness or severe pain']],
            ],
        ],
        'hair_regain.hair_loss.guide' => [
            'group' => 'hair-regain', 'name' => 'Hair Loss Treatments — guide',
            'heading' => 'Understanding your options',
            'intro' => 'Some types of hair loss can be treated and others cannot. We explain which group yours belongs to, so that you can choose with clear expectations.',
            'lists' => [
                ['When treatment may help', ['Recent shedding after illness or stress', 'Early or moderate pattern thinning', 'Low iron, thyroid or hormonal causes', 'Dandruff and other scalp problems', 'Some patches of alopecia areata']],
                ['When a hair system may suit', ['A bald area where follicles are no longer active', 'Extensive or long-standing hair loss', 'Hair loss during cancer treatment', 'When you want coverage straight away', 'When you prefer not to have procedures']],
                ['See a doctor soon if', ['Hair falls suddenly or in clumps', 'Round bald patches appear', 'The scalp is red, painful or scaly', 'Eyebrows or eyelashes are affected', 'You also have tiredness, weight change or irregular periods']],
            ],
        ],
        'hair_regain.wigs.guide' => [
            'group' => 'hair-regain', 'name' => 'Hair Wigs — guide',
            'heading' => 'Choosing and caring for a wig',
            'intro' => 'A wig covers the whole head and can be worn and removed whenever you like. The right one feels light, fits securely and looks like your own hair.',
            'lists' => [
                ['Natural or synthetic hair', ['Natural hair looks and moves most naturally', 'Natural hair can be styled, with care', 'Synthetic hair holds its style after washing', 'Synthetic hair is lighter on the budget', 'Synthetic hair can be damaged by heat']],
                ['How to choose', ['Match the colour to your own hair or eyebrows', 'Have your head measured for a snug fit', 'Pick a breathable base for long hours of wear', 'Choose a soft lining for a tender scalp', 'Try a few lengths and styles before deciding']],
                ['Care at home', ['Brush gently from the ends upwards', 'Wash every one to two weeks with a mild wig shampoo', 'Dry it naturally on a stand', 'Keep synthetic wigs away from heat', 'Keep your scalp clean and dry underneath']],
            ],
        ],
        'hair_regain.patches.guide' => [
            'group' => 'hair-regain', 'name' => 'Hair Patches — guide',
            'heading' => 'Choosing and caring for a patch',
            'intro' => 'A hair patch or topper covers only the thin or bald area and blends with your own hair. It is matched to your colour, texture and density, without surgery.',
            'lists' => [
                ['Types of base', ['Lace: airy with a very natural hairline, but delicate', 'Mono: soft, breathable and lasts reasonably well', 'Skin or poly: easy to clean with a secure hold, but less breathable', 'The size is measured to cover the thin area', 'The base is chosen for your scalp and routine']],
                ['Ways to wear it', ['Fixed with tape or a skin-safe adhesive for some weeks', 'Clipped on and taken off every night', 'Toppers for women with thinning on the crown', 'Patches for men with a bald crown or receding front', 'Cut and styled to blend with your own hair']],
                ['Care and maintenance', ['Clean and refit fixed patches every one to four weeks', 'Wash clip-in pieces about every one to two weeks', 'Use the shampoo and conditioner advised', 'Keep the scalp clean and free of soreness', 'Expect to replace a patch after some months of wear']],
            ],
        ],
        'hair_regain.bonding.guide' => [
            'group' => 'hair-regain', 'name' => 'Bonding & Clipping — guide',
            'heading' => 'Bonding or clipping: which suits you?',
            'intro' => 'Both methods hold a hair patch in place without surgery. The difference is how long it stays on and how you look after it.',
            'lists' => [
                ['Choose bonding if', ['You want it to stay on day and night', 'You exercise or travel often', 'You have little hair around the area for clips', 'You can visit for regular re-bonding', 'Your skin accepts tape or adhesive']],
                ['Choose clipping if', ['You prefer to remove it every night', 'You want no glue or tape on the skin', 'You have enough hair around the area for clips', 'You need coverage only on some days', 'You like to clean and handle it yourself']],
                ['Good care for both', ['Keep the scalp clean and dry', 'Avoid harsh heat and strong products', 'Do not wear it on broken or infected skin', 'Come for re-bonding or clip repair on time', 'Tell us about itching, rash or soreness']],
            ],
        ],
        'hair_regain.extensions.guide' => [
            'group' => 'hair-regain', 'name' => 'Hair Extensions — guide',
            'heading' => 'Choosing and caring for extensions',
            'intro' => 'Extensions add length and fullness to the hair you have. The type should suit the strength of your hair, how often you will wear them and the care you can give.',
            'lists' => [
                ['Types of extensions', ['Clip-in: worn for the day and removed at night', 'Tape-in: thin wefts placed around a section of hair', 'Micro-ring: small strands fixed with tiny rings, without glue', 'Bonded: strands fixed with a keratin-based tip', 'In human or synthetic hair']],
                ['They suit you if', ['Your own hair is healthy and strong', 'You want more length or volume', 'You have mild thinning or uneven layers', 'You can follow gentle daily care', 'Your scalp has no active infection or soreness']],
                ['Care and maintenance', ['Refit fixed types about every six to eight weeks', 'Brush gently from the ends upwards', 'Keep conditioner away from the attachments', 'Dry fully and tie loosely at night', 'Take a break between sets']],
            ],
        ],
    ];

    /** @var array<string, array{group: string, name: string, steps: list<array{0: string, 1: string}>}> */
    public const STEPS = [
        'panchakarma' => ['group' => 'treatments', 'name' => 'Panchakarma', 'steps' => [
            ['Consultation', 'Your complaint, digestion, strength, medicines and reports are discussed, and the doctor decides whether the therapy suits you.'],
            ['Preparation', 'You are told what to eat, what to avoid and how many days to keep free. Preparatory therapies are planned where needed.'],
            ['Therapy', 'The therapy is given under the doctor’s supervision, with attention to your comfort throughout.'],
            ['Rest & follow-up', 'You receive advice on food, bathing and rest, and your progress is reviewed.'],
        ]],
        'yoga' => ['group' => 'treatments', 'name' => 'Yoga', 'steps' => [
            ['Enquiry', 'Tell us which batch interests you. Our team calls you with the timings and details.'],
            ['Health discussion', 'Your health, medicines and any pain or surgery are discussed, so that the practice is safe for you.'],
            ['Guided sessions', 'Postures, breathing and relaxation are taught step by step and adapted to your comfort.'],
            ['Practice at home', 'You learn a short practice to continue at home, and it is adjusted as you progress.'],
        ]],
        'hair_regain' => ['group' => 'hair-regain', 'name' => 'Hair Regain', 'steps' => [
            ['Counselling', 'Our hair experts examine your hair and scalp and counsel you on the options.'],
            ['Trial & fitting', 'Try the options, and get a wig, patch or topper fitted for a natural look.'],
            ['Aftercare', 'Guidance on maintenance so your hair system lasts longer.'],
        ]],
    ];

    /** @var array<string, array{0: string, 1: string}> key => [text as first added, text with the clinic's spelling] */
    public const SPELLINGS = [
        'panchakarma.meaning' => [
            "Panchakarma means “five actions” — the five classical Ayurvedic procedures (Vamana, Virechana, Basti, Nasya and Raktamokshana) that help the body eliminate accumulated doshas.\n\nIt is carried out in three stages: preparation, the main procedure and recovery. Which procedures you need, and for how long, is decided by the doctor after a consultation.",
            "Panchakarma means “five actions” — the five classical Ayurvedic procedures (Vaman, Virechan, Basti, Nasya and Rakta Mokshan) that help the body eliminate accumulated doshas.\n\nIt is carried out in three stages: preparation, the main procedure and recovery. Which procedures you need, and for how long, is decided by the doctor after a consultation.",
        ],
        'panchakarma.stage.1.text' => [
            'Snehana (oleation, such as Abhyanga massage) and Swedana (herbal steam) loosen the doshas and prepare the body for cleansing.',
            'Snehan (oleation, such as Abhyanga massage) and Swedan (herbal steam) loosen the doshas and prepare the body for cleansing.',
        ],
        'panchakarma.stage.2.text' => [
            'The main cleansing therapy — Vamana, Virechana, Basti, Nasya or Raktamokshana — chosen by the doctor for your condition.',
            'The main cleansing therapy — Vaman, Virechan, Basti, Nasya or Rakta Mokshan — chosen by the doctor for your condition.',
        ],
    ];

    public function run(): void
    {
        $order = 400;
        $add = function (string $key, string $group, string $label, string $type, string $value) use (&$order): void {
            ContentBlock::firstOrCreate(['key' => $key], [
                'group' => $group, 'label' => $label, 'type' => $type, 'value' => $value,
                'is_pending' => false, 'is_demo_image' => false, 'sort_order' => $order++,
            ]);
        };

        foreach (self::GUIDES as $prefix => $guide) {
            $add("{$prefix}.heading", $guide['group'], "{$guide['name']} heading", 'text', $guide['heading']);
            $add("{$prefix}.intro", $guide['group'], "{$guide['name']} introduction", 'textarea', $guide['intro']);
            foreach ($guide['lists'] as $i => [$title, $points]) {
                $n = $i + 1;
                $add("{$prefix}.{$n}.title", $guide['group'], "{$guide['name']} list {$n} title", 'text', $title);
                $add("{$prefix}.{$n}.points", $guide['group'], "{$guide['name']} list {$n} points (one per line)", 'textarea', implode("\n", $points));
            }
        }

        foreach (self::STEPS as $prefix => $department) {
            foreach ($department['steps'] as $i => [$title, $text]) {
                $n = $i + 1;
                $add("{$prefix}.step.{$n}.title", $department['group'], "{$department['name']} — visit step {$n} title", 'text', $title);
                $add("{$prefix}.step.{$n}.text", $department['group'], "{$department['name']} — visit step {$n} text", 'textarea', $text);
            }
        }

        foreach (self::SPELLINGS as $key => [$from, $to]) {
            ContentBlock::where('key', $key)->get()
                ->filter(fn (ContentBlock $block): bool => str_replace("\r\n", "\n", (string) $block->value) === $from)
                ->each(fn (ContentBlock $block) => $block->update(['value' => $to]));
        }
    }
}
