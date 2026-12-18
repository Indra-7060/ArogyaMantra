<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

/**
 * Adds the extra explanatory sections on the Panchabhoutik Chikitsa, Panchakarma and Yoga Therapy pages
 * as editable blocks under Admin → Website content → Treatments. Only adds blocks that do not exist yet,
 * so it never overwrites staff edits and is safe to run on the live site.
 */
class TreatmentPageDetailsSeeder extends Seeder
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> key, label, type, value */
    public const BLOCKS = [
        ['panchabhoutik.glance', 'Panchabhoutik — "At a glance" points (one per line starting with "- ")', 'textarea', "- Based on the five elements — Prithvi, Jal, Agni, Vayu and Akash\n- Attention to Agni (digestion) and the root cause of the illness\n- Assessment through Prakriti Parikshan and Naadi Pariksha\n- A minimum dosage of medicines, with guidance on diet and daily routine"],
        ['panchabhoutik.element.prithvi', 'Panchabhoutik — Prithvi (Earth) meaning', 'text', 'Structure and stability — bones, muscles and tissues.'],
        ['panchabhoutik.element.jal', 'Panchabhoutik — Jal (Water) meaning', 'text', 'Fluidity and cohesion — blood, lymph and body fluids.'],
        ['panchabhoutik.element.agni', 'Panchabhoutik — Agni (Fire) meaning', 'text', 'Transformation — digestion, metabolism and body heat.'],
        ['panchabhoutik.element.vayu', 'Panchabhoutik — Vayu (Air) meaning', 'text', 'Movement — breathing, circulation and nerve impulses.'],
        ['panchabhoutik.element.akash', 'Panchabhoutik — Akash (Space) meaning', 'text', 'Space — the channels and cavities of the body.'],
        ['panchabhoutik.step.1.title', 'Panchabhoutik — consultation step 1 title', 'text', 'Detailed history'],
        ['panchabhoutik.step.1.text', 'Panchabhoutik — consultation step 1 text', 'textarea', 'Your complaints, past illnesses, diet, sleep and daily routine are discussed in detail.'],
        ['panchabhoutik.step.2.title', 'Panchabhoutik — consultation step 2 title', 'text', 'Prakriti & Naadi assessment'],
        ['panchabhoutik.step.2.text', 'Panchabhoutik — consultation step 2 text', 'textarea', 'Your body constitution is assessed and the pulse is examined (Naadi Pariksha).'],
        ['panchabhoutik.step.3.title', 'Panchabhoutik — consultation step 3 title', 'text', 'Root-cause treatment plan'],
        ['panchabhoutik.step.3.text', 'Panchabhoutik — consultation step 3 text', 'textarea', 'Medicines are given in a minimum dosage, along with advice on diet and lifestyle.'],
        ['panchabhoutik.step.4.title', 'Panchabhoutik — consultation step 4 title', 'text', 'Follow-up'],
        ['panchabhoutik.step.4.text', 'Panchabhoutik — consultation step 4 text', 'textarea', 'Progress is reviewed at follow-up visits and the treatment is adjusted when needed.'],
        ['panchakarma.meaning', 'Panchakarma — "What is Panchakarma" text', 'textarea', "Panchakarma means “five actions” — the five classical Ayurvedic procedures (Vamana, Virechana, Basti, Nasya and Raktamokshana) that help the body eliminate accumulated doshas.\n\nIt is carried out in three stages: preparation, the main procedure and recovery. Which procedures you need, and for how long, is decided by the doctor after a consultation."],
        ['panchakarma.stage.1.title', 'Panchakarma — stage 1 title', 'text', 'Purvakarma — preparation'],
        ['panchakarma.stage.1.text', 'Panchakarma — stage 1 text', 'textarea', 'Snehana (oleation, such as Abhyanga massage) and Swedana (herbal steam) loosen the doshas and prepare the body for cleansing.'],
        ['panchakarma.stage.2.title', 'Panchakarma — stage 2 title', 'text', 'Pradhanakarma — main procedure'],
        ['panchakarma.stage.2.text', 'Panchakarma — stage 2 text', 'textarea', 'The main cleansing therapy — Vamana, Virechana, Basti, Nasya or Raktamokshana — chosen by the doctor for your condition.'],
        ['panchakarma.stage.3.title', 'Panchakarma — stage 3 title', 'text', 'Paschatkarma — recovery'],
        ['panchakarma.stage.3.text', 'Panchakarma — stage 3 text', 'textarea', 'A gradual return to normal food (Samsarjana Krama) and rest help digestion recover and the body regain strength.'],
        ['yoga.part.1.title', 'Yoga — session part 1 title', 'text', 'Asanas'],
        ['yoga.part.1.text', 'Yoga — session part 1 text', 'textarea', 'Postures that build strength, flexibility and good posture, adapted to your age and condition.'],
        ['yoga.part.2.title', 'Yoga — session part 2 title', 'text', 'Pranayama'],
        ['yoga.part.2.text', 'Yoga — session part 2 text', 'textarea', 'Breathing practices that steady the breath and help calm the mind.'],
        ['yoga.part.3.title', 'Yoga — session part 3 title', 'text', 'Meditation & relaxation'],
        ['yoga.part.3.text', 'Yoga — session part 3 text', 'textarea', 'Dhyana and guided relaxation to release tension and improve focus.'],
    ];

    public function run(): void
    {
        $order = 300;

        foreach (self::BLOCKS as [$key, $label, $type, $value]) {
            ContentBlock::firstOrCreate(['key' => $key], [
                'group' => 'treatments', 'label' => $label, 'type' => $type, 'value' => $value,
                'is_pending' => false, 'is_demo_image' => false, 'sort_order' => $order++,
            ]);
        }
    }
}
