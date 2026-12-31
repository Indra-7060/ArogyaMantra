<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Text for the skin treatment pages (client request of 31 December 2026): what it is, its reasons and its prevention. The acne,
 * scar and skin ageing pages also list the treatments the client named; the other pages name none, because no list was given.
 * Only the earlier short text is replaced, so staff edits are kept.
 */
class SkinTreatmentDetailsSeeder extends Seeder
{
    public const ACNE = <<<'TEXT'
        Acne appears when the pores of the skin get blocked with oil and dead skin cells. It shows as blackheads, whiteheads, pimples or painful lumps on the face, chest, shoulders or back. It is common in the teenage years, but adults can have it too, and it can leave marks and scars.

        At Skinergy Clinic, acne and acne scars are treated with both Ayurvedic and modern treatments. The doctor examines your skin first and then suggests the treatment that suits you.

        ## Reasons for acne

        Hormonal changes in the teenage years, around periods or with PCOD can make the skin produce more oil. Bacteria on the skin, family history, stress, some medicines, and oily or heavy cosmetics can also cause acne or make it worse. In some people, sugary food and dairy products play a part.

        ## Prevention

        Wash your face gently twice a day and after sweating. Use light, oil-free products and a sunscreen, and remove make-up before you sleep. Do not squeeze or scratch pimples, because this can leave scars. Eat balanced food, sleep well and manage stress.

        ## Ayurvedic treatments

        - **Bloodletting (Raktamokshan):** Impure blood is let out through a vein.
        - **Leech therapy (Jalouka):** Leeches are placed on the affected skin to draw out a small amount of blood.
        - **Oral medicine:** Ayurvedic medicines are taken by mouth, as prescribed by the doctor.
        - **Lepa therapy:** A herbal paste (lepa) is applied to the affected skin.

        ## Modern treatments

        - **Chemical peels:** A peeling solution is applied to the skin so that its outer layer sheds.
        - **Lasers:** Focused light is used to treat the affected skin.
        - **Subcision for scars:** A fine needle is used under the scar to release the bands that pull the skin down.
        - **TCA CROSS:** A small amount of TCA solution is placed inside narrow, deep acne scars.
        - **MNRF for scars:** Microneedling Radiofrequency uses fine needles to deliver heat into the scarred skin.

        Relevant changes in lifestyle bring holistic, positive and long-term improvement in the health and beauty of an individual.
        TEXT;

    public const SCARS = <<<'TEXT'
        A scar is a mark that stays after the skin heals from a wound or deep inflammation. Some scars are sunken, like the small pits left by acne, and some are raised and thick. Scars often become lighter with time, but they may not go away completely. Treatment aims to make them look and feel smoother.

        At Skinergy Clinic, the doctor examines your skin first and then suggests the treatment that suits you.

        ## Reasons for scars

        Scars can form after acne, injuries, burns, surgery, chickenpox or other skin infections. Squeezing pimples, picking at scabs, slow healing and a family tendency to thick scars increase the chance of scarring.

        ## Prevention

        Treat acne early and do not squeeze or scratch pimples. Keep wounds clean and covered, and do not pull off scabs. Protect healing skin from the sun, because sunlight can make scars darker. If a wound is deep, infected or slow to heal, see a doctor.

        ## Treatments for scars

        - **Lepa treatment:** A herbal paste (lepa) is applied to the affected skin.
        - **Chemical peels:** A peeling solution is applied to the skin so that its outer layer sheds.
        - **Subcision:** A fine needle is used under the scar to release the bands that pull the skin down.
        - **CO2 laser:** A carbon dioxide laser is used to resurface the scarred skin.
        - **MNRF:** Microneedling Radiofrequency uses fine needles to deliver heat into the scarred skin.
        - **TCA CROSS:** A small amount of TCA solution is placed inside narrow, deep scars.
        - **PRP:** Platelet-rich plasma is prepared from your own blood and used on the scarred skin.
        - **Vampire facial:** PRP is applied to the face along with microneedling.
        - **GFC:** Growth Factor Concentrate is prepared from your own blood and used on the scarred skin.
        - **Exosomes:** An exosome preparation is used on the scarred skin, as advised by the doctor.

        ## Your treatment plan

        A treatment plan is prepared at the consultation with realistic expectations.

        Relevant changes in lifestyle bring holistic, positive and long-term improvement in the health and beauty of an individual.
        TEXT;

    public const AGEING = <<<'TEXT'
        Skin ageing is a natural process. With time the skin becomes thinner and drier and loses some of its firmness, so fine lines, wrinkles, sagging and uneven skin tone begin to show. It cannot be stopped completely, but good care can slow down the early signs.

        ## Reasons for skin ageing

        With age, the skin makes less collagen and elastin, which keep it firm and elastic. Family history and hormonal changes, such as menopause, also play a part. Too much sun, smoking, pollution, stress, lack of sleep and an unbalanced diet can make the skin age earlier.

        ## Prevention

        Protect your skin from strong sun and use a sunscreen every day. Keep the skin clean and moisturised, eat fresh and balanced food, drink enough water, sleep well, exercise regularly and manage stress. Avoid smoking and limit alcohol.

        ## Treatments offered

        - **Anti-ageing facials:** Facials that cleanse, massage and moisturise the skin.
        - **Peels:** A peeling solution is applied to the skin so that its outer layer sheds.
        - **Vampire facials:** Platelet-rich plasma (PRP), prepared from your own blood, is applied to the face along with microneedling.
        - **HIFU:** High-Intensity Focused Ultrasound delivers heat to the deeper layers of the skin.
        - **Natural fillers:** Fillers are used to add volume to lines and hollow areas of the face.
        - **Face yoga:** Exercises for the muscles of the face.
        - **Lifestyle modifications:** Advice on sleep, stress, exercise and daily routine.
        - **Dietary changes:** Advice on food that suits your body and your skin.

        Relevant changes in lifestyle bring holistic, positive and long-term improvement in the health and beauty of an individual.
        TEXT;

    public const REJUVENATION = <<<'TEXT'
        Skin rejuvenation means care that helps dull, tired or uneven skin look fresher and smoother. It is for people who notice dryness, roughness, open pores, fine lines or a loss of natural glow.

        ## Reasons for dull and tired skin

        New skin cells form more slowly with age, so the surface can look dull and rough. Too much sun, pollution, dryness, smoking, stress, lack of sleep and an unbalanced diet can add to this. Harsh products can also make the skin dry and rough.

        ## Prevention

        Clean your skin gently, moisturise it daily and use a sunscreen. Drink enough water, eat fresh fruit and vegetables, sleep well and exercise regularly. Avoid smoking, harsh scrubs and frequent changes of skin products.

        ## Treatment

        The doctor examines your skin first and then suggests the treatment that suits you.

        Relevant changes in lifestyle bring holistic, positive and long-term improvement in the health and beauty of an individual.
        TEXT;

    public const BRIGHTENING = <<<'TEXT'
        Skin brightening is care for dullness, dark spots, tanning and uneven skin tone. The aim is healthy, even-looking skin. It is not meant to change your natural skin colour.

        ## Reasons for dullness and uneven skin tone

        Too much sun is one of the most common reasons for tanning and dark spots. Marks left by acne or injuries, hormonal changes such as those in pregnancy (melasma), some medicines, friction and family history can also make some areas darker.

        ## Prevention

        Use a sunscreen every day and cover your skin in strong sun. Treat acne early and do not scratch or squeeze it. Avoid harsh scrubs, and do not use fairness or steroid creams without a doctor's advice, because they can harm the skin.

        ## Treatment

        The doctor examines your skin first, looks for the cause and then suggests the treatment that suits you.

        Relevant changes in lifestyle bring holistic, positive and long-term improvement in the health and beauty of an individual.
        TEXT;

    public const MOLES = <<<'TEXT'
        Moles are small, usually brown or black spots formed by a group of pigment cells. Skin tags are soft, small growths that hang from the skin, often on the neck, underarms or eyelids. Warts are rough growths caused by a virus. Most are harmless, but people may want them removed because they catch on clothes, hurt, spread or affect how the skin looks.

        ## Reasons for moles, skin tags and warts

        Moles are linked to family history and exposure to the sun. Skin tags are more common where the skin rubs together, with increasing age, weight gain, diabetes and pregnancy. Warts are caused by the human papillomavirus (HPV), which spreads by touch and by sharing personal items.

        ## Prevention

        Moles and skin tags cannot always be prevented, but protecting the skin from the sun and keeping a healthy weight can help. To avoid warts, do not share towels or razors, wear slippers in shared wet areas, and do not pick or scratch a wart. Do not try to cut or burn a growth at home.

        ## When to see a doctor

        See a doctor soon if a mole changes in size, shape or colour, or if it itches, bleeds or does not heal. It needs to be examined before any removal.

        ## Treatment

        The doctor examines the growth first and then suggests a suitable way to remove it.

        Relevant changes in lifestyle bring holistic, positive and long-term improvement in the health and beauty of an individual.
        TEXT;

    /**
     * The before and after photo on the acne page comes from another clinic, so its caption says so. The page hides the photo
     * when the caption is empty, and the cards, which have no caption, show the client's acne photo.
     *
     * @var array<string, array{0: string, 1: string, 2: string}> content key => [label, type, value]
     */
    public const ACNE_PHOTO = [
        'service.acne-treatment.photo' => ['Acne Treatment page — before and after photo', 'image', 'images/optimized/acne-before-after-phi-clinic.webp'],
        'service.acne-treatment.photo_caption' => ['Acne Treatment page — photo caption (whose photo it is)', 'textarea', 'Example of acne before and after treatment. Photo: Phi Clinic. The person shown is not a patient of Arogya Mantra.'],
    ];

    public function run(): void
    {
        $order = (int) ContentBlock::where('group', 'skinergy')->max('sort_order');
        foreach (self::ACNE_PHOTO as $key => [$label, $type, $value]) {
            ContentBlock::firstOrCreate(['key' => $key], [
                'group' => 'skinergy', 'label' => $label, 'type' => $type, 'value' => $value,
                'is_pending' => false, 'is_demo_image' => false, 'sort_order' => ++$order,
            ]);
        }

        Service::where('slug', 'acne-treatment')->where('image', 'images/optimized/acne-close-up.webp')->first()
            ?->update(['image' => 'images/optimized/acne-treatment.webp']);

        $pages = [
            'skin-rejuvenation' => ['Skin Rejuvenation', self::REJUVENATION, 'Skin rejuvenation at Skinergy Clinic, Hadapsar, Pune: reasons for dull and tired skin, prevention and treatment.'],
            'skin-brightening' => ['Skin Brightening', self::BRIGHTENING, 'Skin brightening at Skinergy Clinic, Hadapsar, Pune: reasons for dullness, dark spots and uneven skin tone, prevention and treatment.'],
            'mole-skin-tag-wart-removal' => ['Mole, Skin Tag & Wart Removal', self::MOLES, 'Mole, skin tag and wart removal at Skinergy Clinic, Hadapsar, Pune: reasons, prevention and when to see a doctor.'],
            'acne-treatment' => ['Acne Treatment', self::ACNE, 'Ayurvedic and modern acne treatments at Skinergy Clinic, Hadapsar, Pune: Raktamokshan, leech therapy, lepa, chemical peels, lasers, TCA CROSS and MNRF.'],
            'scar-treatment' => ['Scar Treatment', self::SCARS, 'Scar treatment at Skinergy Clinic, Hadapsar, Pune: lepa, chemical peels, subcision, CO2 laser, MNRF, TCA CROSS, PRP, GFC and exosomes.'],
            'skin-ageing' => ['Skin Ageing', self::AGEING, 'Skin ageing: reasons, prevention and treatments at Skinergy Clinic, Hadapsar, Pune, including facials, peels, HIFU, fillers and face yoga.'],
        ];

        foreach ($pages as $slug => [$name, $description, $metaDescription]) {
            Service::where('slug', $slug)
                ->where('description', 'like', "{$name} is one of the treatments offered at Skinergy Clinic.%")->first()
                ?->update(['description' => $description, 'meta_description' => $metaDescription]);
        }
    }
}
