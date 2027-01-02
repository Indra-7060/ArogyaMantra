<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Client request of 2 January 2027 for the Baldness page: both photos changed, and text on male pattern hair loss, its grades
 * and the treatment for each grade. The treatments named are ones the clinic already offers. Only the earlier text and photo
 * are replaced, so staff edits are kept.
 */
class BaldnessSeeder extends Seeder
{
    public const TEXT = <<<'TEXT'
        Male pattern hair loss is the most common type of hair loss in men. It usually begins at the temples or on the crown and increases slowly over the years. The hair in these areas becomes thinner and shorter, until some areas have no hair. The hair at the sides and back of the head usually stays.

        ## Reasons for male pattern hair loss

        It is mainly caused by family history and the effect of male hormones on the hair roots. A hormone called DHT makes the sensitive hair roots smaller, so each new hair grows thinner than the one before. It becomes more common with age, but it can also begin in the early twenties.

        ## Grades of male pattern hair loss

        Doctors use the Norwood scale to describe how far the hair loss has progressed. It has seven grades, as shown in the chart at the top of this page.

        - **Grade 1:** Little or no hair loss. The hairline is in its usual place.
        - **Grade 2:** The hairline moves back slightly at the temples.
        - **Grade 3:** The hairline moves back clearly at the temples. In Grade 3 vertex, the hair on the crown also becomes thin.
        - **Grade 4:** The hairline moves back further and there is a bald area on the crown. A band of hair still separates the two.
        - **Grade 5:** Both bald areas become larger and the band of hair between them becomes narrow.
        - **Grade 6:** The band of hair is lost and the two bald areas join.
        - **Grade 7:** Hair remains only at the sides and back of the head.

        ## Treatment according to the grade

        - **Grade 1:** Usually only regular hair care, a balanced diet and observation are needed.
        - **Grades 2 and 3:** The aim is to slow the hair loss and care for the hair that remains. The doctor may suggest medicines, PRP, GFC, mesotherapy, Derma Pen or exosomes.
        - **Grades 4 and 5:** The same treatments may be used for areas where the hair is thin. A hair patch can cover the areas that are already bald.
        - **Grades 6 and 7:** Treatments have little effect where the hair roots are no longer active. A hair patch or wig can give a natural look.

        The doctor examines your hair and scalp, confirms the grade and then suggests the treatment that suits you. Results are different for each person, and treatment works better when it is started early.

        Relevant changes in lifestyle bring holistic, positive and long-term improvement in the health and beauty of an individual.
        TEXT;

    public function run(): void
    {
        $order = (int) ContentBlock::where('group', 'skinergy')->max('sort_order');
        foreach ([
            'service.baldness.header_photo' => ['Baldness page — chart at the top (shown whole)', 'image', 'images/optimized/norwood-scale.webp'],
            'service.baldness.header_photo_alt' => ['Baldness page — description of the chart at the top', 'text', 'Norwood scale: the seven grades of male pattern hair loss'],
        ] as $key => [$label, $type, $value]) {
            ContentBlock::firstOrCreate(['key' => $key], [
                'group' => 'skinergy', 'label' => $label, 'type' => $type, 'value' => $value,
                'is_pending' => false, 'is_demo_image' => false, 'sort_order' => ++$order,
            ]);
        }

        $service = Service::where('slug', 'baldness')->first();
        if ($service && str_starts_with($service->description, 'Baldness is one of the treatments offered at Skinergy Clinic.')) {
            $service->update([
                'description' => self::TEXT,
                'meta_description' => 'Male pattern hair loss: reasons, the seven grades of the Norwood scale and treatment for each grade at Skinergy Clinic, Hadapsar, Pune.',
            ]);
        }
        if ($service?->image === 'images/demo/hair-baldness-hairline.webp') {
            $service->update(['image' => 'images/optimized/male-pattern-hair-loss.webp', 'is_demo_image' => false]);
        }
    }
}
