<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

/**
 * Client request of 31 December 2026: show these questions on the Panchabhoutik Chikitsa page again, as in the client's
 * photo, with Udar Parikshan as a question of its own (written from the client's text). The first consultation answer is handled by PanchabhoutikFounderSeeder. Answers that staff changed are kept.
 */
class PanchabhoutikQuestionsSeeder extends Seeder
{
    /** @var array<string, array{0: int, 1: string}> question => [order, answer] */
    public const QUESTIONS = [
        'How is it different from other Ayurvedic treatment?' => [20, 'It is Ayurveda, seen mainly through the five elements. The body, the illness and the medicine are all understood in terms of these elements, with special attention to Agni (digestion) and with medicines in the minimum dosage.'],
        'What is Udar Parikshan?' => [22, 'Udar Parikshan is the examination of the abdomen, and it is the speciality of Panchabhoutik Chikitsa. Examination of the abdomen and Agni Sanstha (the digestive system) is most important, because Agni — digestion — plays a vital role in maintaining the harmony and health of the body. Treating Agni is pivotal to treating every patient. Prakriti Parikshan (constitution assessment), Naadi Pariksha (pulse examination) and treating the root cause are the other important aspects of Panchabhoutik Chikitsa.'],
        'What should I bring with me?' => [23, 'Bring recent test reports, prescriptions and a list of all the medicines and supplements you take. A short note of when your complaint began and what makes it better or worse also helps.'],
        'Can I take it along with my other medicines?' => [24, 'Tell the doctor about everything you take. Do not stop or change medicines prescribed by another doctor on your own.'],
    ];

    public function run(): void
    {
        foreach (self::QUESTIONS as $question => [$order, $answer]) {
            Faq::firstOrNew(['section' => 'panchabhoutik', 'question' => $question], ['answer' => $answer, 'sort_order' => $order, 'is_sample' => false])
                ->fill(['sort_order' => $order, 'is_published' => true])->save();
        }
    }
}
