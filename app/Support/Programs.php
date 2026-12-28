<?php

namespace App\Support;

/**
 * The clinic's packaged programs. The text here is the starting copy; staff edit it under
 * Admin → Website content → Programs (keys "program.{slug}.…", added by ProgramsAndSecondPhoneSeeder).
 */
class Programs
{
    /**
     * Each item is [title, text, icon, route name, route parameter]; the route is null when no page covers the topic.
     *
     * @var array<string, array{name: string, badge: string, subtitle: string, intro: string, image: string, items: list<array{0: string, 1: string, 2: string, 3: ?string, 4: ?string}>}>
     */
    public const ALL = [
        'bride-and-bridegroom' => [
            'name' => 'Bride & Bridegroom Program',
            'badge' => '6-month program',
            'subtitle' => 'Six months of skin, hair, body and mind care for couples preparing for their wedding.',
            'intro' => "The Bride & Bridegroom Program brings the clinic's care together in one plan for the six months before your wedding — for the bride, the bridegroom or both.\n\nIt begins with a consultation. The doctor then decides which parts of the program suit you, and in what order.",
            'image' => 'images/demo/program-bride-groom.webp',
            'items' => [
                ['Skin care treatments', 'Skin analysis and treatments chosen for your skin type and concerns.', 'sparkles', 'skinergy.page', 'skin-treatments'],
                ['Hair care & treatments', 'Assessment of your hair and scalp, with care and treatment as needed.', 'scissors', 'skinergy.page', 'hair-treatments'],
                ['Weight gain or loss', 'Guidance on diet and routine, whether you need to gain weight or lose it.', 'scale', null, null],
                ['Panchakarma detoxification', 'Classical Ayurvedic cleansing therapies, selected by the doctor.', 'leaf', 'treatments.panchakarma', null],
                ['Cosmetic counselling', 'Advice on choosing and using cosmetics that suit your skin.', 'message-circle', null, null],
                ['Yoga & spiritual counselling', 'Yoga practice and counselling to help you stay calm and balanced.', 'flower-2', 'treatments.yoga', null],
            ],
        ],
        'womens-health' => [
            'name' => "Women's Health Program",
            'badge' => '1-month yoga program',
            'subtitle' => 'Physical and emotional support for women during menopause, with a one-month yoga program.',
            'intro' => "Menopause brings changes to both body and mind. This program supports women through it on the physical as well as the emotional level.\n\nA one-month yoga program is combined with attention to beauty, gut health and bone health. The doctor plans your care after a consultation.",
            'image' => 'images/demo/ayurveda-womens-wellness.webp',
            'items' => [
                ['Menopause support', 'Care on the physical and emotional level for women going through menopause.', 'heart', 'services.show', 'yoga-for-menopause'],
                ['One-month yoga program', 'Guided yoga over one month, adapted to your age and condition.', 'flower-2', 'treatments.yoga', null],
                ['Beauty', 'Skin and hair care for the changes that come with this stage of life.', 'sparkles', 'skinergy.index', null],
                ['Gut health', 'Attention to Agni — digestion — with advice on diet and daily routine.', 'flame', 'treatments.panchabhoutik', null],
                ['Bone health', 'Advice on diet, movement and lifestyle that support healthy bones.', 'bone', null, null],
            ],
        ],
        'weight-loss' => [
            'name' => 'Weight Loss Program',
            'badge' => 'Systematic plan',
            'subtitle' => 'A systematic plan covering digestion, diet, exercise, cleansing and stress.',
            'intro' => "Our weight loss program follows a systematic plan instead of a single diet or therapy. It looks at digestion, food, movement and the mind together.\n\nThe doctor first understands your history, constitution and routine, and then plans each part of the program for you.",
            'image' => 'images/demo/yoga-practice.webp',
            'items' => [
                ['Gut resetting', 'Attention to Agni — digestion — as the starting point of the plan.', 'flame', 'treatments.panchabhoutik', null],
                ['Dietary management', 'A practical eating plan based on your constitution and daily routine.', 'salad', null, null],
                ['Plan for exercise', 'Exercise and yoga suited to your age, fitness and health.', 'dumbbell', 'services.show', 'yoga-for-weight-loss'],
                ['Body cleansing', 'Panchakarma cleansing therapies, where the doctor finds them suitable.', 'droplets', 'treatments.panchakarma', null],
                ['Detoxification of mind', 'Pranayama, meditation and relaxation to quieten the mind.', 'wind', 'treatments.yoga', null],
                ['Stress management', 'Simple habits to handle everyday stress during the program.', 'smile', null, null],
            ],
        ],
    ];

    /**
     * One program with staff edits applied.
     *
     * @return array{slug: string, name: string, badge: string, subtitle: string, intro: string, image: string, items: list<array{title: string, text: string, points: list<string>, icon: string, url: ?string}>, steps_title: string, steps_text: string, steps: list<array{title: string, text: string}>, suits: list<string>, habits_title: string, habits: list<string>, note: string}
     */
    public static function find(string $slug): array
    {
        $program = self::ALL[$slug];
        $details = ProgramDetails::ALL[$slug];
        $text = function (string $field, string|array|null $default = null) use ($slug, $program, $details): string {
            $default ??= $program[$field] ?? $details[$field];

            return (string) content("program.{$slug}.{$field}", is_array($default) ? implode("\n", $default) : $default);
        };

        return [
            'slug' => $slug,
            'name' => $text('name'), 'badge' => $text('badge'), 'subtitle' => $text('subtitle'),
            'intro' => $text('intro'), 'image' => $text('image'),
            'items' => collect($program['items'])->map(fn (array $item, int $i): array => [
                'title' => (string) content("program.{$slug}.item.".($i + 1).'.title', $item[0]),
                'text' => (string) content("program.{$slug}.item.".($i + 1).'.text', $item[1]),
                'points' => self::lines($text('item.'.($i + 1).'.points', $details['points'][$i])),
                'icon' => $item[2],
                'url' => $item[3] ? route($item[3], array_filter([$item[4]])) : null,
            ])->all(),
            'steps_title' => $text('steps_title'), 'steps_text' => $text('steps_text'),
            'steps' => collect($details['steps'])->map(fn (array $step, int $i): array => [
                'title' => $text('step.'.($i + 1).'.title', $step[0]),
                'text' => $text('step.'.($i + 1).'.text', $step[1]),
            ])->all(),
            'suits' => self::lines($text('suits')),
            'habits_title' => $text('habits_title'), 'habits' => self::lines($text('habits')),
            'note' => $text('note'),
        ];
    }

    /** @return list<string> */
    private static function lines(string $text): array
    {
        return array_values(array_filter(array_map(trim(...), preg_split('/\R/', $text))));
    }

    /** @return list<array<string, mixed>> */
    public static function all(): array
    {
        return array_map(self::find(...), array_keys(self::ALL));
    }
}
