<?php

namespace App\Support;

/**
 * The clinic's packaged programs, as listed by the client. The text here is the starting copy; staff edit it under
 * Admin → Website content → Programs (keys "program.{slug}.…", added by ProgramsAndSecondPhoneSeeder).
 */
class Programs
{
    /**
     * Each item is [title, icon, route name, route parameter]; the route is null when no page covers the topic.
     *
     * @var array<string, array{name: string, badge: string, image: string, items: array<int, array{0: string, 1: string, 2: ?string, 3: ?string}>}>
     */
    public const ALL = [
        'bride-and-bridegroom' => [
            'name' => 'Bride & Bridegroom Program',
            'badge' => '6-month program',
            'subtitle' => 'A six-month program for the bride and the bridegroom.',
            'intro' => 'Skin, hair, weight, Panchakarma, cosmetic, yoga and spiritual care, brought together in one six-month program.',
            'image' => 'images/demo/program-bride-groom.webp',
            'items' => [
                ['Skin care treatments', 'sparkles', 'skinergy.page', 'skin-treatments'],
                ['Hair care & treatments', 'scissors', 'skinergy.page', 'hair-treatments'],
                ['Weight gain or loss', 'scale', null, null],
                ['Panchakarma detoxification', 'leaf', 'treatments.panchakarma', null],
                ['Cosmetic counselling', 'message-circle', null, null],
                ['Yoga & spiritual counselling', 'flower-2', 'treatments.yoga', null],
            ],
        ],
        'womens-health' => [
            'name' => 'Menopausal Woman Support',
            'badge' => '',
            'subtitle' => 'Physical and emotional support for menopausal women.',
            'intro' => 'Support for menopausal women at the physical and emotional level, with care for beauty, gut health and bone health.',
            'image' => 'images/demo/program-menopause-support.webp',
            'items' => [
                // Key 1 is unused since the client dropped the one-month yoga program; the other keys match the saved text.
                0 => ['Menopause support', 'heart', 'services.show', 'yoga-for-menopause'],
                2 => ['Beauty', 'sparkles', 'skinergy.index', null],
                3 => ['Gut health', 'flame', 'treatments.panchabhoutik', null],
                4 => ['Bone health', 'bone', null, null],
            ],
        ],
        'weight-loss' => [
            'name' => 'Weight Loss Program',
            'badge' => 'Systematic plan',
            'subtitle' => 'A systematic plan for weight loss.',
            'intro' => 'A systematic plan that covers digestion, diet, exercise, body cleansing, the mind and stress.',
            'image' => 'images/demo/program-weight-loss-diet.webp',
            'items' => [
                ['Gut resetting', 'flame', 'treatments.panchabhoutik', null],
                ['Dietary management', 'salad', null, null],
                ['Plan for exercise', 'dumbbell', 'services.show', 'yoga-for-weight-loss'],
                ['Body cleansing', 'droplets', 'treatments.panchakarma', null],
                ['Detoxification of the mind', 'wind', 'treatments.yoga', null],
                ['Stress management', 'smile', null, null],
            ],
        ],
    ];

    /**
     * One program with staff edits applied. The extra details (text and points per part, steps, who it is for, daily habits,
     * note) are empty until the clinic adds them in the admin, and the page hides what is empty.
     *
     * @return array{slug: string, name: string, badge: string, subtitle: string, intro: string, image: string, items: list<array{title: string, text: string, points: list<string>, icon: string, url: ?string}>, steps_title: string, steps_text: string, steps: list<array{title: string, text: string}>, suits: list<string>, habits_title: string, habits: list<string>, note: string}
     */
    public static function find(string $slug): array
    {
        $program = self::ALL[$slug];
        $text = fn (string $field, string $default = ''): string => (string) content("program.{$slug}.{$field}", $program[$field] ?? $default);

        return [
            'slug' => $slug,
            'name' => $text('name'), 'badge' => $text('badge'), 'subtitle' => $text('subtitle'),
            'intro' => $text('intro'), 'image' => $text('image'),
            'items' => collect($program['items'])->map(fn (array $item, int $i): array => [
                'title' => $text('item.'.($i + 1).'.title', $item[0]),
                'text' => $text('item.'.($i + 1).'.text'),
                'points' => self::lines($text('item.'.($i + 1).'.points')),
                'icon' => $item[1],
                'url' => $item[2] ? route($item[2], array_filter([$item[3]])) : null,
            ])->values()->all(),
            'steps_title' => $text('steps_title', 'How the program works'), 'steps_text' => $text('steps_text'),
            'steps' => collect(range(1, 4))->map(fn (int $n): array => ['title' => $text("step.{$n}.title"), 'text' => $text("step.{$n}.text")])
                ->filter(fn (array $step): bool => $step['title'] !== '')->values()->all(),
            'suits' => self::lines($text('suits')),
            'habits_title' => $text('habits_title', 'Daily habits'), 'habits' => self::lines($text('habits')),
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
