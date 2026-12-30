<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\ContentBlock;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

/**
 * Grammar corrections of December 2026. Only the known old wording is replaced, wherever it still appears, so staff
 * edits are kept, running it again changes nothing, and it is safe to run on the live site. Client testimonials are
 * left exactly as the clients wrote them.
 */
class GrammarFixesSeeder extends Seeder
{
    /** @var array<string, string> */
    public const REPLACEMENTS = [
        'Late Vaidya A. V.' => 'the late Vaidya A. V.',
        'Late A. V.' => 'the late A. V.',
        'with minimum dosage of medicines' => 'with the minimum dosage of medicine',
        'a minimum dosage of medicines' => 'the minimum dosage of medicine',
        'A minimum dosage of medicines' => 'The minimum dosage of medicine',
        'Medicines are given in a minimum dosage' => 'Medicines are given in the minimum dosage',
        'medicines in a minimum dosage' => 'medicines in the minimum dosage',
        'health of our body. Hence treating Agni' => 'health of the body. Hence, treating Agni',
        'pivotal in treating every patient, and is the crux' => 'pivotal to treating every patient and is the crux',
        'this approach — which aims' => 'this approach, which aims',
        'in Yoga therapy' => 'in yoga therapy',
        ', Yoga therapy' => ', yoga therapy',
        'Yoga is balance, equanimity of mind.' => 'Yoga is balance: equanimity of mind.',
        'At Arogya Mantra we' => 'At Arogya Mantra, we',
        'At Skinergy we' => 'At Skinergy, we',
        'Let us make a united effort to make our lives healthier, happier and complete with the wisdom of age-old Ayurveda.' => 'Let us work together to make our lives healthier, happier and more complete with the age-old wisdom of Ayurveda.',
        'Healthier, happier and complete' => 'Healthier, happier and more complete',
        'and a comfortable, well-equipped infrastructure makes it a place patients like to return to' => 'and our comfortable, well-equipped clinic is a place patients like to return to',
        'female pattern hair loss, certain alopecias, and patients undergoing chemotherapy are advised on' => 'female pattern hair loss or certain types of alopecia, and those undergoing chemotherapy, are advised on',
        'female pattern hair loss, certain alopecias and those undergoing chemotherapy about' => 'female pattern hair loss or certain types of alopecia, and those undergoing chemotherapy, on',
        'wig fixing' => 'wig fitting',
        'A detailed history, skin analysis and precise diagnosis of the problem and its cause are done first.' => 'A detailed history, a skin analysis and a precise diagnosis of the problem and its cause come first.',
        'A detailed history, skin analysis and diagnosis of the problem and its cause are done first.' => 'A detailed history, a skin analysis and a diagnosis of the problem and its cause come first.',
        "experience in ladies' and gents' hair wigs and patches, with a wide range of wigs that are pocket-friendly and a customer-oriented approach" => "experience with men's and women's hair wigs and patches, a wide range of pocket-friendly wigs and a customer-oriented approach",
        'Our hair experts examine, counsel and suggest the best possible options to give you a natural look.' => 'Our hair experts examine your hair, counsel you and suggest the best possible options for a natural look.',
        'Our hair experts examine, counsel and suggest the best possible option to give you a natural look.' => 'Our hair experts examine your hair, counsel you and suggest the best possible option for a natural look.',
        'Our hair experts examine, counsel and suggest the best option to give you a natural look.' => 'Our hair experts examine your hair, counsel you and suggest the best option for a natural look.',
        'so our hair experts can examine, counsel and suggest' => 'so that our hair experts can examine your hair, counsel you and suggest',
        'Our motto: happy, satisfied and carefree customers — imparting a natural look to every client.' => 'Our motto is happy, satisfied and carefree customers, with a natural look for every client.',
        'no scar, no stitches' => 'no scars, no stitches',
        'No side effects of medication' => 'No side effects from medication',
        'The colour and texture of hair come in varying forms — soft silky hair, wavy hair and different colours.' => 'The hair comes in different colours and textures, such as soft, silky or wavy.',
        'Hair colour and texture come in varying forms — soft silky, wavy and different shades.' => 'The hair comes in different shades and textures, such as soft, silky or wavy.',
        'to wear a wig provided you do not have any skin problem or allergy. Our experts can guide you about it.' => 'to wear a wig, provided you do not have a skin problem or allergy. Our experts can advise you.',
        'Wigs can be natural or synthetic hair on' => 'Available in natural or synthetic hair on',
        'A cleansing process where doshas are eliminated through stools.' => 'A cleansing process in which doshas are eliminated through the stools.',
        'To know which therapies are suitable for you, book a consultation.' => 'To find out which therapies are suitable for you, book a consultation.',
        'Detoxification of mind' => 'Detoxification of the mind',
        'Care on the physical and emotional level for' => 'Physical and emotional care for',
        'caring for skin after functions' => 'caring for your skin after functions',
        'Can only the bride or only the bridegroom join?' => 'Can the bride or the bridegroom join alone?',
        'after a consultation and skin or hair assessment' => 'after a consultation and a skin or hair assessment',
        'or place an order we collect' => 'or place an order, we collect',
        'For any privacy questions please contact' => 'For any privacy questions, please contact',
    ];

    public function run(): void
    {
        $textFields = [
            ContentBlock::class => ['value'],
            Faq::class => ['question', 'answer'],
            Service::class => ['short_description', 'description', 'meta_description'],
            Product::class => ['short_description', 'description', 'meta_description'],
            BlogPost::class => ['excerpt', 'body', 'meta_description'],
        ];

        foreach ($textFields as $model => $fields) {
            $model::query()->each(fn (Model $record) => $this->correct($record, $fields));
        }
    }

    /** @param list<string> $fields */
    private function correct(Model $record, array $fields): void
    {
        foreach ($fields as $field) {
            $text = $record->getAttribute($field);
            if (is_string($text) && $text !== '') {
                $record->setAttribute($field, strtr($text, self::REPLACEMENTS));
            }
        }

        if ($record->isDirty()) {
            $record->save();
        }
    }
}
