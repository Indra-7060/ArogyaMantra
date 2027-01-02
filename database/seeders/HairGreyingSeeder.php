<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Client request of 2 January 2027: text on hair greying, how Ayurveda describes it and its reasons. Only the earlier short text is
 * replaced, so staff edits are kept.
 */
class HairGreyingSeeder extends Seeder
{
    public const TEXT = <<<'TEXT'
        Hair gets its colour from a natural pigment called melanin, which is made in the hair roots. When the roots make less melanin, new hair grows grey or white. Some greying is a normal part of growing older. When it begins at a young age, usually before 25, it is called premature greying.

        ## Hair greying in Ayurveda

        In Ayurveda, greying of hair is called Palitya. According to the classical texts, anger, grief and too much physical exertion increase the heat and Pitta in the body. When this heat and Pitta reach the head, they affect the hair and turn it grey. This is why Ayurveda looks at diet, daily routine, sleep and peace of mind along with the care of the hair.

        ## Reasons for hair greying

        - **Age:** the hair roots slowly make less pigment over the years.
        - **Family history:** if parents turned grey early, their children may too.
        - **Nutrition:** low levels of vitamin B12, iron, copper or protein can be linked with early greying.
        - **Stress:** long-term stress and lack of sleep may play a part.
        - **Smoking:** it is linked with early greying.
        - **Health conditions:** thyroid problems and some autoimmune conditions can also cause greying.

        The doctor takes a detailed history and examines the hair and scalp to understand the reason before suggesting a treatment.
        TEXT;

    private const FIRST_SENTENCE = 'Hair Greying is one of the treatments offered at Skinergy Clinic.';

    public function run(): void
    {
        $service = Service::where('slug', 'hair-greying')->first();
        if ($service && str_starts_with($service->description, self::FIRST_SENTENCE)) {
            $service->update([
                'description' => self::TEXT."\n\n".trim(substr($service->description, strlen(self::FIRST_SENTENCE))),
                'meta_description' => 'Hair greying (Palitya in Ayurveda): what it is, its reasons and care at Skinergy Clinic, Hadapsar, Pune.',
            ]);
        }
    }
}
