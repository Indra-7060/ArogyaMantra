<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Questions and answers for every treatment page and for the department pages that had very few (Admin → FAQs).
 * General information in our own words, flagged as "sample" so the doctor can find and review it.
 * Only adds questions that do not exist yet, so it never overwrites staff edits and is safe to run on the live site.
 */
class TreatmentFaqsSeeder extends Seeder
{
    /** @var array<string, list<array{0: string, 1: string}>> department page section => [question, answer] */
    public const PAGES = [
        'panchakarma' => [
            ['How long does a Panchakarma course take?', 'It depends on the therapy. A relaxing therapy such as Shirodhara is given as a set of sittings, while Vaman or Virechan needs several days of preparation, the main day and some days of recovery diet. The doctor gives you the full schedule before you begin.'],
            ['Do I need all five procedures?', 'No. Most people need only the procedures that suit their condition, strength and digestion. Some people are advised only supportive therapies such as Abhyanga, Swedan or Shirodhara.'],
            ['What should I eat during Panchakarma?', 'Warm, light and freshly cooked food is usually advised, with cold, fried and heavy food avoided. After Vaman or Virechan, food is built up step by step (Samsarjana Krama), starting with thin rice gruel.'],
            ['Can I go to work during the treatment?', 'After therapies such as Abhyanga or Nasya many people return to light work. On the day of Vaman or Virechan, and during recovery, you will need rest. Ask the doctor when you plan your dates.'],
            ['Should I stop my regular medicines before Panchakarma?', 'No, not on your own. Bring your prescriptions and reports to the consultation, and the doctor will advise you.'],
        ],
        'panchabhoutik' => [
            ['How is it different from other Ayurvedic treatment?', 'It is Ayurveda, seen mainly through the five elements. The body, the illness and the medicine are all understood in terms of these elements, with special attention to Agni (digestion) and with medicines in the minimum dosage.'],
            ['What happens at the first consultation?', 'The doctor takes a detailed history, assesses your Prakriti (body constitution) and examines the pulse (Naadi Pariksha). The treatment, diet and daily routine are then explained to you.'],
            ['What should I bring with me?', 'Bring recent test reports, prescriptions and a list of all the medicines and supplements you take. A short note of when your complaint began and what makes it better or worse also helps.'],
            ['Can I take it along with my other medicines?', 'Tell the doctor about everything you take. Do not stop or change medicines prescribed by another doctor on your own.'],
            ['How soon will I feel a difference?', 'This differs with the condition, how long you have had it and how closely the diet and routine are followed. The doctor reviews your progress at follow-up visits.'],
        ],
        'yoga' => [
            ['How is yoga therapy different from a regular yoga class?', 'A regular class usually teaches the same practice to everyone. Yoga therapy starts with your health concern, and the postures, breathing and relaxation are chosen and adapted for it.'],
            ['I have never done yoga and I am not flexible. Can I join?', 'Yes. Flexibility is not needed to begin. Movements start gently and can be made easier with a wall, chair or cushion.'],
            ['What should I wear and bring?', 'Wear loose, comfortable clothes and carry a yoga mat, a small towel and water. Ask our team if you are not sure about anything when they call you with the batch details.'],
            ['Can I eat before a session?', 'Practise on an empty stomach or a few hours after a meal. If you have diabetes or feel weak when you do not eat, ask the doctor what to do before you join.'],
            ['Can yoga replace my medicines?', 'No. Yoga supports your treatment and does not replace it. Please continue your prescribed medicines and discuss any change with your doctor.'],
            ['Can I practise during my periods?', 'Gentle stretches, breathing and rest are comfortable for many women. Avoid strenuous or inverted postures on heavy days, and rest if you feel unwell.'],
        ],
        'hair-regain-patches' => [
            ['What is the difference between a hair patch and a wig?', 'A patch or topper covers only the thin or bald area and blends with your own hair. A wig covers the whole head and suits people with extensive hair loss.'],
            ['Will other people notice that I am wearing a patch?', 'A patch that is matched to your colour, texture and density, and then cut to blend with your own hair, is meant to look natural. You can see the look at your trial before you decide.'],
            ['Do I have to shave my head for a patch?', 'Not the whole head. For a bonded patch, the hair under the base is usually trimmed or shaved. Clip-on patches and toppers need your own hair around the area, so it is kept.'],
            ['How often does a patch need maintenance?', 'A fixed patch is usually cleaned and refitted every one to four weeks, depending on the base, the adhesive and how much you sweat. Clip-in pieces are taken off daily and washed about every one to two weeks.'],
        ],
        'hair-regain-bonding' => [
            ['Which is better, bonding or clipping?', 'Bonding suits people who want the hair system to stay on for some weeks. Clipping suits people who prefer to remove it every night and have enough hair of their own to hold the clips.'],
            ['Is hair bonding a surgery?', 'No. The hair system is fixed on the surface of the scalp with tape or a skin-safe adhesive. There are no cuts or stitches.'],
            ['Can I change from bonding to clipping later?', 'In many cases, yes, if the base and your own hair allow it. Our hair experts will check both and advise you.'],
            ['Does it stop natural hair from growing?', 'A clean, well-fitted system does not treat hair loss, and it is not meant to stop hair growth either. Pulling on your own hair or leaving the scalp unclean can cause problems, so regular care matters.'],
        ],
        'hair-regain-extensions' => [
            ['Which type of extension is right for me?', 'Clip-ins are handy for occasional use. Tape-in, micro-ring and bonded extensions stay on for some weeks and need refitting. The choice depends on how thick your hair is and how often you want to wear them.'],
            ['Are extensions suitable for thinning hair?', 'They can add fullness in mild thinning if your hair is strong enough to carry the weight. If the hair is weak or the loss is significant, a topper or patch is usually kinder.'],
            ['Can I colour or heat-style my extensions?', 'Human hair extensions can usually be styled with low heat and a heat protectant. Synthetic hair can be damaged by heat. Ask us before colouring any extension.'],
            ['Can I swim or exercise with extensions?', 'Light exercise is usually fine with the hair tied loosely. Chlorine and salt water can dry the hair and loosen the attachments, so take clip-ins out and ask us about the other types.'],
        ],
        'hair-regain-loss' => [
            ['How do I know why I am losing hair?', 'The pattern, your history and an examination of the scalp give the first clues. The doctor may suggest blood tests, for example for iron or thyroid levels, to look for an underlying cause.'],
            ['Can lost hair grow back?', 'It depends on the cause. Shedding after illness or stress often recovers, while pattern hair loss needs ongoing care. Where follicles are no longer active, a non-surgical hair system can restore the look.'],
            ['How long before I see a change?', 'Hair grows slowly, so any treatment usually needs several months before a change can be judged. The doctor will review your progress along the way.'],
            ['Can I use a hair patch while my hair loss is being treated?', 'Often, yes. The scalp should be healthy and the attachment gentle. Tell the doctor and our hair experts so that both are planned together.'],
        ],
    ];

    /** @var array<string, list<array{0: string, 1: string}>> service slug => [question, answer] */
    public const SERVICES = [
        // Skinergy: facilities
        'panchakarma-treatments' => [
            ['Which season is best for Panchakarma?', 'Ayurveda links certain therapies with certain seasons, for example Vaman with spring. When it is needed for a health problem, the doctor decides the timing according to your condition.'],
            ['Is Panchakarma the same as an oil massage?', 'No. Massage (Abhyanga) is only one part of the preparation. Panchakarma is a planned course with preparation, a main procedure and a recovery stage.'],
            ['Will I feel weak afterwards?', 'Some tiredness is common after the main cleansing procedures. Rest and a step-by-step diet help digestion and strength return.'],
        ],
        'raktamokshan' => [
            ['How much blood is removed?', 'Only a small, controlled amount. The doctor decides how much according to your condition and strength, and checks your general health first.'],
            ['Is Raktamokshan painful?', 'Most people feel a brief prick and mild discomfort at the site. Tell the doctor if you feel dizzy or uneasy at any time.'],
            ['Can I take it if I am on blood thinners?', 'It is generally avoided while taking blood thinners. Do not stop them on your own. Tell the doctor, who will suggest other options.'],
        ],
        'jalouka-leech-therapy' => [
            ['Are the leeches used again for another patient?', 'No. Each leech is used for one patient only.'],
            ['Does leech therapy hurt?', 'You may feel a small pinch or tingling when the leech attaches. After that, most people feel little.'],
            ['Is it normal for the spot to ooze afterwards?', 'Yes, some oozing for a few hours is expected, so a dressing is applied. Contact the clinic if the bleeding is heavy or does not stop.'],
        ],
        'chemical-peels' => [
            ['Will my skin peel visibly?', 'With superficial peels you may see light flaking for a few days, and sometimes hardly any. Do not pull the flakes; let them come off on their own.'],
            ['Can I have a peel before a function or wedding?', 'Do not plan a first peel just before an important event. Leave enough time for your skin to settle, and tell the doctor your date.'],
            ['Can peels be done in summer?', 'They can be, if you can protect your skin well. Daily sunscreen and avoiding strong sun are essential after a peel in any season.'],
        ],
        'tca-cross' => [
            ['Is TCA CROSS the same as a chemical peel?', 'No. A peel treats the whole area. In TCA CROSS the acid is placed only inside individual narrow, deep scars.'],
            ['How long do the scabs last?', 'Small scabs usually fall off within about a week. Do not pick them, as this can leave marks.'],
            ['Will the scars go away completely?', 'Deep scars rarely disappear completely. The aim is to make them shallower and less noticeable over a few sessions.'],
        ],
        'derma-pen' => [
            ['Does derma pen treatment hurt?', 'A numbing cream is applied first. Most people feel vibration with mild prickling, a little more over bony areas.'],
            ['When can I go back to work?', 'Many people return the next day. The skin can look red, like mild sunburn, for one to three days.'],
            ['Can I use a derma roller at home instead?', 'It is not advised. Home rollers are difficult to keep sterile and can injure the skin or spread infection.'],
        ],
        'mesotherapy' => [
            ['What is placed into the skin or scalp?', 'The doctor chooses the solution for your concern. It may contain vitamins, amino acids, hyaluronic acid or peptides. Tell the doctor about any allergies first.'],
            ['Is mesotherapy the same as PRP?', 'No. PRP is prepared from your own blood. Mesotherapy uses a ready solution chosen by the doctor.'],
            ['Is there any downtime?', 'Usually very little. Small bumps, redness or minor bruises at the injection points settle in a few days.'],
        ],
        'prp' => [
            ['How much blood is taken for PRP?', 'Only a small sample from the arm, similar to a routine blood test. It is processed and used for you alone.'],
            ['When will I notice a change in my hair?', 'Hair grows slowly, so changes usually take a few months to notice. Results vary from person to person.'],
            ['When can I wash my hair after PRP?', 'Wait for the time advised by the doctor at your session, and then use a mild shampoo without rubbing the scalp hard.'],
        ],
        'gfc' => [
            ['What is the difference between GFC and PRP?', 'Both are prepared from your own blood. PRP contains the platelets themselves, while in GFC the platelets release their growth factors into a cell-free solution before it is injected.'],
            ['Is GFC better than PRP?', 'There is not enough research yet to say so. The doctor will explain which option suits your hair loss and why.'],
            ['Can women take GFC treatment?', 'Yes. Women with early to moderate thinning may be considered after the cause is checked. It is usually avoided during pregnancy.'],
        ],
        'exosomes' => [
            ['Are exosomes an approved treatment?', 'This is a new field and products are not yet standardised. No exosome product has US FDA approval for skin or hair treatment. The doctor will discuss this openly with you.'],
            ['Do exosomes contain living cells?', 'No. They are tiny particles released by cells, not cells themselves.'],
            ['Can I have exosomes alone, without another procedure?', 'They are usually applied straight after a procedure such as microneedling, so that the product can enter the skin. The doctor will advise what is appropriate.'],
        ],
        'hair-removal-laser' => [
            ['Is laser hair removal permanent?', 'It gives a long-lasting reduction rather than complete removal. Some fine hair may remain, and occasional touch-up sessions are common.'],
            ['Is it safe for Indian skin?', 'It can be used on brown skin with suitable devices and careful settings. Darker skin is more prone to pigment change, so an assessment and sun protection matter.'],
            ['Can I wax between sessions?', 'No. Waxing, threading and plucking remove the root that the laser needs to target. Shaving is fine.'],
        ],
        'co2-laser' => [
            ['How many days of rest will I need?', 'Plan for several days to about a week of redness and flaking, depending on the settings and the area treated.'],
            ['Is the treatment painful?', 'A numbing cream is applied before the session. You may feel heat and prickling, and the skin feels like sunburn for some time afterwards.'],
            ['Why is sun protection so important afterwards?', 'Healing skin darkens easily, especially brown skin. Strict sun protection for several weeks lowers the risk of dark patches.'],
        ],
        'microneedling-radiofrequency' => [
            ['How is it different from a derma pen?', 'A derma pen uses needles alone. Microneedling radiofrequency also delivers heat through the needle tips into the deeper skin, so it is often considered for scars with mild looseness.'],
            ['Who should not have this treatment?', 'It is usually avoided by people with a pacemaker or other implanted electronic device, metal implants in the area, active infection, a tendency to keloids, or during pregnancy.'],
            ['When will I see results?', 'Collagen forms slowly, so improvement builds up over months and not days.'],
        ],
        'hifu' => [
            ['Is HIFU a surgery?', 'No. It uses focused ultrasound from outside the skin. There are no cuts, needles or stitches.'],
            ['When do results appear?', 'Tightening develops gradually over two to three months or more, as new collagen forms.'],
            ['Can HIFU replace a facelift?', 'No. It suits mild to moderate looseness. More advanced sagging may need a surgical opinion.'],
        ],

        // Hair Regain: concerns
        'hair-loss' => [
            ['How much hair fall is normal?', 'Dermatologists often quote about 50 to 100 hairs a day. A clear increase from what is usual for you matters more than counting.'],
            ['Does oiling stop hair loss?', 'Oiling can reduce dryness and breakage, but it does not treat causes such as low iron, thyroid problems or pattern hair loss. Avoid heavy oiling if you have dandruff.'],
            ['Will I need blood tests?', 'Sometimes. The doctor may suggest tests, for example for iron or thyroid levels, if your history points to an underlying cause.'],
        ],
        'male-pattern-baldness' => [
            ['At what age does it start?', 'It can begin any time after puberty. Many men first notice it in their twenties or thirties.'],
            ['Does wearing a helmet or cap cause baldness?', 'No. Pattern baldness comes from genes and hormones. A clean, well-fitting helmet does not cause it, though a dirty or very tight one can irritate the scalp.'],
            ['What can be done if the hair is already gone?', 'Where follicles are no longer active, scalp treatments may not bring hair back. A hair patch, bonding or a clip-on system can restore the look without surgery.'],
        ],
        'female-pattern-hair-loss' => [
            ['Will I become completely bald?', 'This is rare. Female pattern hair loss usually causes thinning over the top of the head, while the front hairline stays.'],
            ['Is it linked with PCOS or menopause?', 'It can be. Hormonal changes may bring it on or make it more noticeable, so the doctor will ask about your cycle and may suggest tests.'],
            ['What can I use for quick coverage?', 'A topper or patch matched to your hair can cover the thin area straight away, while the cause is being looked into.'],
        ],
        'alopecia-areata-hair-regain-concern' => [
            ['Is alopecia areata contagious?', 'No. It cannot spread by touch or by sharing combs, towels or pillows.'],
            ['Will my hair grow back?', 'It can, because the follicles are usually not destroyed. The course is unpredictable, and new patches may appear, so regular review helps.'],
            ['Can I wear a wig or patch over the area?', 'Yes, if the scalp is healthy and the piece is comfortable. We choose gentle bases and avoid pulling on regrowing hair.'],
        ],
        'dandruff' => [
            ['Is dandruff contagious?', 'No. You cannot catch it from another person. Even so, use your own comb and towel, because other scalp infections can spread.'],
            ['Does dandruff cause hair fall?', 'Dandruff itself does not usually cause lasting hair loss, but scratching and inflammation can increase shedding and breakage.'],
            ['Can dandruff be cured permanently?', 'It tends to come and go. Regular scalp care usually keeps it under control.'],
        ],
        'hair-concerns-during-chemotherapy' => [
            ['When should I choose a wig?', 'Before treatment starts, if you can. We can then match your natural colour and style, and you have time to get used to it.'],
            ['Will my hair grow back after chemotherapy?', 'For most people, yes. Hair usually begins to return within a few months after treatment ends, and may feel different at first. Your oncology team can tell you what to expect.'],
            ['Can I take hair treatments during chemotherapy?', 'We do not offer scalp treatments during chemotherapy. They are considered only after your cancer treatment is complete and with your oncologist’s approval.'],
        ],

        // Hair Regain: services
        'hair-bonding' => [
            ['Can I bathe and sleep with a bonded system?', 'Yes, usually. Wait for the time advised after a new bonding before you wet it, and use the shampoo we recommend.'],
            ['How often do I need to come for re-bonding?', 'Usually every one to four weeks, depending on the base, the adhesive, sweat, oil and climate.'],
            ['What if my skin is sensitive to the adhesive?', 'Tell us before the fitting. A small test patch can be done first, and clipping is an option without glue or tape.'],
        ],
        'hair-clipping' => [
            ['Will the clips damage my own hair?', 'Clips that are too tight or always in the same place can pull on the hair. Changing their position slightly and removing the system at night lowers this risk.'],
            ['Can I fix it myself every day?', 'Yes. Our team shows you how to place, blend and remove it at the fitting. It gets easier with a little practice.'],
            ['Who should not choose clipping?', 'It may not suit people with very little hair left around the area, because the clips need hair to hold on to.'],
        ],
        'hair-extensions' => [
            ['How long do extensions stay in?', 'Clip-ins come off daily. Tape-in, micro-ring and bonded extensions are usually refitted every six to eight weeks as your hair grows.'],
            ['Do extensions damage natural hair?', 'They can if they are too heavy, too tight or worn for long without a break. A correct match, gentle removal and rest between sets help protect your hair.'],
            ['How do I sleep with extensions?', 'Dry your hair fully, brush it and tie it in a loose plait. Take clip-ins out before you sleep.'],
        ],
        'patches-toppers-for-women' => [
            ['Is a topper the same as a wig?', 'No. A topper covers only the top or crown and blends with your own hair. A wig covers the whole head.'],
            ['Can I tie my hair with a topper on?', 'Many styles are possible, depending on the size of the base and its length. Tell us how you like to wear your hair so that we can suggest a suitable piece.'],
            ['Can I wear it every day?', 'Yes. Remove clip-in toppers at night, keep the scalp clean and move the clips slightly from time to time.'],
        ],
        'wigs-for-cancer-patients' => [
            ['Which wig is comfortable for a tender scalp?', 'A light wig with a soft, breathable cap is usually preferred. A mono top with a soft lining feels gentle, and a cotton cap can be worn underneath.'],
            ['Should I choose human or synthetic hair?', 'Synthetic wigs are light, hold their style and cost less. Human hair looks and moves most naturally but needs more care. You can try both before deciding.'],
            ['Can a family member come with me?', 'Yes, you are welcome to bring someone you trust. The consultation is private and unhurried.'],
        ],

        // Panchabhoutik Chikitsa
        'digestive-conditions' => [
            ['What is Agni?', 'Agni is the Ayurvedic term for digestive fire, the ability to digest food and turn it into nourishment. Correcting it is central to Panchabhoutik Chikitsa.'],
            ['Will I have to follow a strict diet?', 'Diet is an important part of care, but the advice is based on regular home food. The doctor explains what to reduce, what to add and when to eat.'],
            ['Do I need tests before treatment?', 'Bring any reports you have. The doctor may ask for tests, especially if you have bleeding, weight loss or long-standing pain.'],
        ],
        'womens-health-gynaecological' => [
            ['What is the difference between PCOD and PCOS?', 'In everyday use in India both names describe the same group of problems: irregular cycles, hormonal changes and ovaries with many small follicles. PCOS is the term used in medical guidelines.'],
            ['Can I take Ayurvedic care while planning a pregnancy?', 'Tell the doctor that you are planning a pregnancy or may be pregnant, because some medicines and procedures are avoided then. Continue your check-ups with your gynaecologist.'],
            ['Can yoga help along with treatment?', 'Regular yoga supports activity, sleep and stress relief. Our Yoga for PCOD and Yoga for Menopause batches may be suggested as supportive care.'],
        ],
        'skin-hair-conditions' => [
            ['Why does the doctor ask about digestion for a skin problem?', 'Ayurveda links many skin and hair complaints with weak Agni and disturbed Pitta, so digestion, diet and sleep are part of the assessment.'],
            ['Is this different from treatment at Skinergy?', 'Panchabhoutik Chikitsa works mainly through internal medicines, diet and routine. Skinergy adds skin and hair procedures. The two can be combined where helpful.'],
            ['Should I stop the creams I am using now?', 'Bring them with you and ask first. Some creams, such as steroid creams, should not be stopped suddenly without advice.'],
        ],

        // Panchakarma therapies
        'snehan' => [
            ['Do I have to drink ghee?', 'Only if internal Snehan is planned for you. A small measured dose of medicated ghee or oil is given and adjusted over a few days. External Snehan uses oil on the body only.'],
            ['How many days does internal Snehan take?', 'Classical texts describe about three to seven days. The doctor watches your digestion and other signs to decide when it is enough.'],
            ['Can I take it if I have high cholesterol?', 'Internal Snehan may not suit you. Share your reports, and the doctor will decide.'],
        ],
        'abhyanga' => [
            ['Is Abhyanga the same as a spa massage?', 'No. The oil, pressure and sequence are chosen according to your constitution and concern, and it is often part of a treatment plan.'],
            ['Can I bathe straight after the massage?', 'The oil is usually left on for some time. Swedan or a warm bath follows when the doctor or therapist tells you.'],
            ['How often can it be done?', 'It depends on the purpose. It may be given daily for a set number of days before cleansing, or less often for relaxation.'],
        ],
        'swedan' => [
            ['Is Swedan like a sauna?', 'Both cause sweating, but Swedan usually follows oil massage, may use herbal steam or warm bundles, and is stopped once signs of adequate sweating appear.'],
            ['Can only one painful part be treated?', 'Yes. Local steam or warm herbal bundles can be used for a joint, the back or the neck.'],
            ['Can I take it if I have high blood pressure?', 'It may not be suitable. Tell the doctor about your blood pressure and medicines before the session.'],
        ],
        'shirodhara' => [
            ['How will I feel during Shirodhara?', 'A thin, warm stream flows steadily over the forehead while you lie down with your eyes protected. Many people feel calm or sleepy.'],
            ['Will my hair become oily?', 'Yes, if oil is used. Keep your hair tied loosely, carry a scarf for the way home and wash it when the doctor advises.'],
            ['Is one sitting enough?', 'One sitting may feel relaxing, but it is usually planned as a set of sittings on consecutive days. The doctor decides how many.'],
        ],
        'sarvanga-dhara' => [
            ['How is it different from Shirodhara?', 'In Shirodhara the stream flows over the forehead. In Sarvanga Dhara the warm liquid is poured over the whole body.'],
            ['Is oil always used?', 'No. The doctor may choose medicated oil or a decoction (Kashaya), depending on your condition.'],
            ['What should I do after the session?', 'Rest, keep warm, avoid cold drinks and wind, and bathe in warm water as advised.'],
        ],
        'vaman' => [
            ['Is Vaman safe?', 'It is a planned medical procedure for selected adults with good strength. It is done only after preparation and under direct supervision, with pulse and blood pressure monitored.'],
            ['How many days should I keep free?', 'Allow for several days of preparation, the day of the procedure and some days of recovery diet. The doctor will give you the dates in advance.'],
            ['Can I try it at home?', 'No. Vaman must never be tried at home. Vomiting without preparation and supervision can be harmful.'],
        ],
        'virechan' => [
            ['Is Virechan the same as taking a laxative?', 'No. It comes after several days of preparation with medicated ghee, massage and steam, and is followed by a graded diet. The medicine and dose are chosen by the doctor.'],
            ['Do I need to stay close to a toilet that day?', 'Yes. The bowels clear several times over the day, so stay at home, rest and sip warm water as advised.'],
            ['When can I eat normally again?', 'Food is built up over a few days, from thin rice gruel to light meals and then your usual diet.'],
        ],
        'basti' => [
            ['Is Basti the same as an enema?', 'It is given in a similar way, but it uses medicated decoctions or oils chosen for you, and its aim is to balance Vata and not only to clear the bowels.'],
            ['Is it painful?', 'It is not usually painful. A soft, lubricated nozzle is used, and you may feel mild pressure or an urge to pass stools.'],
            ['Should I come on an empty stomach?', 'It depends on the type. A decoction Basti is usually given on an empty stomach and an oil Basti after a light meal. You will be told before each sitting.'],
        ],
        'rakta-mokshan' => [
            ['Which method will be used for me?', 'The doctor decides after an examination. Leech therapy (Jalouka) is often preferred for a local area because it is gentle. Drawing blood from a vein (Siravedha) is used in selected cases.'],
            ['Do I need a blood test first?', 'The doctor may ask for one, because the procedure is not suitable for people with anaemia or a bleeding disorder.'],
            ['Is it the same as blood donation?', 'No. The amount is small and controlled, and the purpose is treatment. The blood is safely discarded.'],
        ],
        'nasya' => [
            ['Does Nasya burn or sting?', 'You may feel brief warmth, sneezing or watering of the eyes, depending on the medicine. It usually passes quickly.'],
            ['Can I put oil drops in my nose at home?', 'Do so only if the doctor has advised it, with the medicine and number of drops told to you.'],
            ['Is it useful for hair problems?', 'Ayurveda describes Nasya as nourishing for the head and scalp, so it may be advised as supportive care for some hair concerns.'],
        ],

        // Skinergy: skin
        'skin-rejuvenation' => [
            ['Which treatment is best for dull skin?', 'There is no single best option. The doctor looks at your skin type, tanning, texture and routine, and may suggest home care alone or a procedure along with it.'],
            ['At what age can I start?', 'Good cleansing, moisturiser and sunscreen help at any age. Procedures are considered for adults when there is a clear need.'],
            ['How long does the glow last?', 'It depends on your skin, sun exposure and daily care. Sunscreen, sleep and a simple routine help maintain the result.'],
        ],
        'skin-brightening' => [
            ['Will my natural skin colour change?', 'No. The aim is to even out patches and tanning, not to change your natural colour.'],
            ['Why does pigmentation come back?', 'Sun, heat and hormones can trigger it again, especially melasma. Daily sunscreen and follow-up care are part of the treatment.'],
            ['Are fairness creams from the market safe?', 'Some contain steroids or strong bleaching agents that can harm the skin. Show the doctor what you use, and avoid creams without a clear label.'],
        ],
        'acne-treatment' => [
            ['Do oily food and chocolate cause pimples?', 'Food affects people differently. Some studies link sugary, high-glycaemic food and milk with acne in some people. Notice what triggers yours and tell the doctor.'],
            ['Can I use make-up when I have acne?', 'Yes, if it is light and labelled non-comedogenic. Remove it gently before sleeping.'],
            ['How long does acne treatment take?', 'Most treatments need several weeks before a clear change is seen. Keep to the plan and do not stop as soon as the skin looks better.'],
        ],
        'scar-treatment' => [
            ['Can old scars be treated?', 'Yes, older scars can often be improved, although they rarely disappear completely. The type and depth of the scar matter as much as its age.'],
            ['Can scars be treated while I still have pimples?', 'Active acne is usually controlled first, because new pimples can leave new scars and some procedures can irritate them.'],
            ['Why do I need more than one treatment?', 'Most faces have a mix of scar types, and each responds to a different method. The doctor may combine treatments over several sessions.'],
        ],
        'skin-ageing' => [
            ['What is the most useful daily habit?', 'Sun protection. Daily broad-spectrum sunscreen helps slow lines, spots and loss of firmness caused by the sun.'],
            ['Which treatment is used for sagging skin?', 'HIFU and microneedling radiofrequency are often considered for mild to moderate looseness. The doctor checks whether either suits you.'],
            ['Will the results look natural?', 'The aim is gradual, natural-looking improvement over a course of sessions. Discuss your expectations openly at the consultation.'],
        ],
        'mole-skin-tag-wart-removal' => [
            ['Can every mole be removed with a laser?', 'No. Each mole is examined first. A mole that is changing, bleeding or irregular may need a specialist or a biopsy before anything else is done.'],
            ['Will there be a mark afterwards?', 'A small mark is possible and usually fades with time. Do not pick the scab, and protect the area from the sun.'],
            ['Can warts or skin tags come back?', 'Warts can return, because the virus may remain in the skin. A removed skin tag does not usually grow back, but new ones can appear.'],
        ],

        // Skinergy: hair
        'hair-fall' => [
            ['Does washing hair often increase hair fall?', 'No. Washing removes hairs that were already loose. Keeping the scalp clean is part of good care.'],
            ['Why did my hair fall start months after an illness?', 'Fever, surgery, childbirth or stress can push many hairs into the resting phase, and they shed two to three months later. This type often settles over some months.'],
            ['Can a vitamin tablet stop hair fall?', 'Only if a deficiency is the cause. Too much of some supplements can even increase hair fall, so ask the doctor before starting them.'],
        ],
        'hair-greying' => [
            ['Can grey hair turn black again?', 'Greying from age or family history usually does not reverse. If a deficiency or thyroid problem is found, correcting it may help.'],
            ['Does plucking one grey hair bring more?', 'No. But plucking can damage the follicle, so trim it instead.'],
            ['Is hair colour safe for early greying?', 'Most people can use a gentle, ammonia-free colour. Do a patch test each time and stop if you notice itching or a rash.'],
        ],
        'alopecia-areata-skin-hair' => [
            ['Is alopecia areata caused by stress?', 'It is an autoimmune condition. Stress or illness may act as a trigger in some people, but the exact trigger is often unclear.'],
            ['Can it affect the beard or eyebrows?', 'Yes. It can affect the beard, eyebrows, eyelashes and body hair as well as the scalp.'],
            ['Does every patch need treatment?', 'Some small patches regrow on their own, while others need treatment. An early examination helps the doctor decide.'],
        ],
        'baldness' => [
            ['Is baldness inherited only from the mother’s side?', 'No. The genes can come from either side of the family.'],
            ['Can scalp treatment help a completely bald area?', 'Treatments such as PRP and GFC aim to support follicles that are still active. For a long-standing bald area, a hair patch or wig is usually more realistic.'],
            ['Does hair oil or shampoo cure baldness?', 'No oil or shampoo is known to cure pattern hair loss. They help keep the scalp and hair in good condition.'],
        ],

        // Yoga therapy
        'yoga-for-pcod' => [
            ['How often should I practise?', 'Regular practice matters more than long sessions. A short daily practice at home between classes is encouraged, as you are able.'],
            ['Can yoga cure PCOD?', 'Yoga is supportive care and not a cure. It may help with activity, stress and weight, along with diet and the treatment your doctor advises.'],
            ['Can teenage girls join?', 'Girls with PCOD or irregular cycles can usually join. A parent should come along to the first consultation.'],
        ],
        'yoga-for-menopause' => [
            ['Is it safe if I have weak bones?', 'Tell us before you start. Deep forward bends and twists are avoided in osteoporosis, and safer supported postures are chosen.'],
            ['Can yoga help with hot flushes and poor sleep?', 'It may help some women. Studies suggest that regular practice can ease some menopausal symptoms, mainly mood and sleep.'],
            ['I have knee pain. Can I still join?', 'Usually, yes. Many postures can be done with a chair or cushion. Tell us about the pain so that the movements can be adapted.'],
        ],
        'face-yoga' => [
            ['How soon can I expect to see a change?', 'It is gradual. In one small study, women practised for several months before changes were noted. Regular practice matters most.'],
            ['Can face yoga cause wrinkles?', 'Pulling the skin or frowning during the exercises is best avoided. You are taught to move the muscles while keeping the skin relaxed.'],
            ['Can I do it after a facial or other skin procedure?', 'Wait until the skin has healed and the doctor says it is fine, especially after peels, lasers, needling or injectables.'],
        ],
        'yoga-for-weight-loss' => [
            ['Is yoga alone enough to lose weight?', 'Usually not. It works best along with a balanced diet, daily activity and good sleep.'],
            ['How is this batch different from the Weight Loss Program?', 'This is a yoga batch. The Weight Loss Program is a wider plan led by the doctor, covering diet, exercise, routine and Panchakarma where suitable.'],
            ['Can I join if I have back or knee pain?', 'Tell us about it before you start. The postures and pace are adapted, and some movements may be left out.'],
        ],
    ];

    public function run(): void
    {
        foreach (self::PAGES as $section => $faqs) {
            $this->add($section, $faqs);
        }

        foreach (Service::whereIn('slug', array_keys(self::SERVICES))->get() as $service) {
            $this->add($service->faqSection(), self::SERVICES[$service->slug]);
        }
    }

    /** @param  list<array{0: string, 1: string}>  $faqs */
    private function add(string $section, array $faqs): void
    {
        foreach ($faqs as $i => [$question, $answer]) {
            Faq::firstOrCreate(['section' => $section, 'question' => $question], [
                'answer' => $answer, 'sort_order' => 20 + $i, 'is_published' => true, 'is_sample' => true,
            ]);
        }
    }
}
