# Client Content Pending

_Last updated: 14 Dec 2026_

The website is built so that it never invents facts. Wherever the client has not supplied or approved
something, the site uses one of these:
- a clearly marked **sample** (products, prices, blog posts, FAQs, coupon);
- an **unpublished** draft (testimonials);
- a **pending** value, editable in the admin panel (settings and content blocks have an `is_pending` flag);
- a neutral **"Photograph coming soon"** placeholder;
- a labelled **demo stock photo** ("Representative image") where a real photo is still needed. See section 10.

Please send the items below. Everything can then be entered or approved in the admin panel, with no code changes.

## 1. Contact and business details (Admin → Settings)

| Item | Current state | Needed |
| --- | --- | --- |
| Phone | `+91 95454 53720` | **Please confirm.** This number was read from the Amla Murabba product label, not supplied directly. |
| WhatsApp number | `9545453720` (same number) | Confirm, or give the correct WhatsApp number |
| Email address | empty (the email link is hidden) | Clinic email |
| Full address and PIN code | only "Hadapsar, Pune, Maharashtra, India" | Full street address and PIN |
| Google Maps link and embed | empty (map section hidden) | Google Business Profile / Maps link |
| Opening hours | empty | Days and timings |
| Facebook / Instagram / YouTube | empty (icons hidden) | Profile URLs, if any |
| Order notification email | empty (no staff emails are sent) | Address that should receive new-order and enquiry alerts |
| Legal business name / GST | not shown | Registered business name; GSTIN if invoices must show it |
| Domain name | not set | The domain the site will use |
| Google Search Console code | empty | Needed after deployment |

## 2. Doctor and founders (Admin → Content)

| Item | Current state | Needed |
| --- | --- | --- |
| Doctor photo | placeholder | Professional portrait of Dr. Vrushali Maisekar |
| Qualification | "Bachelor of Ayurvedic Medicine and Surgery (BAMS)": the docx says "Bachelor in Ayurvedic Medicine" | Confirm the exact degree, university and year |
| Registration number | hidden until filled | Medical council registration number, if it should be shown |
| Yoga qualification | "Yoga Certification Board (YCB) Level 6, Ministry of AYUSH", from the docx | Confirm the exact level/title and year |
| Awards | general sentence only | Award names, years and awarding bodies, or remove the line |
| Teaching and lectures | general sentence ("national and international forums") | Optional: specific institutions or events |
| Experience | KEM Hospital (skin department) and mentors, from the docx | Confirm; add years or roles if wanted |
| "25 years of experience" (Skinergy products note) | taken from the docx, marked pending | Confirm the number |
| Kailash Maisekar profile | "Profile to be provided by the client" | Role, background, photo |

## 3. Hair Regain claims to confirm

- "Over 10 years of experience in ladies' and gents' hair wigs and patches." This is from the docx and is marked pending. Please confirm.
- Real wig, patch and topper products: names, photos, base types, hair types, sizes and prices. The 8 wig/patch items in the shop are **samples**, and the chemotherapy and alopecia wigs are set to "price on request".

## 4. Shop products (Admin → Products): all 20 are samples

Every product is published with a visible **"Sample price"** badge. The products were identified from the client's photos.

For **each product** we need:
- Final price (and sale price, if any).
- Pack size or weight.
- Stock quantity.
- Description and usage directions.
- **Ingredients.** None were invented. The only ingredients shown are for Amla Murabba, read from its label: Amla, Ginger, Crystal Sugar, Cardamom, Clove. The label also gives "Best before 10 months".
- Shelf life.
- Licence numbers (AYUSH manufacturing licence / FSSAI) where the law requires them on a product listing.
- Any cautions or contraindications.

Products: Abhyanga Oil, Hair Oil (Keshya Tail), Chyawanprash, Amla Murabba, Hair Care Shampoo (Shikakai), Anti-Dandruff Shampoo, Hair Colour, Natural Handmade Soap, Sugandhi Utane, Chandan Facepack, Kumkumadi Cream, Ubtan Powder (Shubh Dipavali edition), plus 8 sample wig/patch/extension items.

Also missing:
- **Photos** for Anti-Dandruff Shampoo, Hair Colour, and all wig/patch items.
- **Gift hampers:** they appear in the photos and video. Should they be sold, and at what price and with what contents?
- **Rasavaidya × Arogya Mantra:** a co-brand label appears on the Ubtan pack. Please confirm how it should be credited.

## 5. Shop policies and payments

| Item | Current state | Needed |
| --- | --- | --- |
| Shipping fee | sample: ₹60 flat, free above ₹999 | Real shipping charges and delivery areas |
| Cash on Delivery | enabled | Confirm COD is offered; any limits |
| Online payment | **disabled** (no credentials) | Razorpay (or other) live account keys. The integration must then be completed and tested before it is switched on. |
| Coupon `WELCOME10` | sample (10% off above ₹500) | Keep, change or delete |
| Privacy, Terms, Shipping, Refund pages | drafts, marked pending | Client review, ideally by a legal adviser, before going live |

## 6. Services and treatments (Admin → Services): 52 entries, all "needs review"

The service lists come from the docx and the Skinergy and Facilities lists the client sent:
- Panchakarma: 10
- Panchabhoutik: 3
- Yoga: 4
- Skin: 6
- Skin and hair: 4
- Facilities: 14
- Hair Regain: 6 concerns and 5 services

The short descriptions were written in plain, non-promotional language from the client's own wording. **Each needs to be checked by the doctor** for medical accuracy. Durations and prices are not shown anywhere and should be added only if wanted.

## 7. Content marked as sample or unpublished

| Content | State | Needed |
| --- | --- | --- |
| Testimonials | 3 samples, **not approved**, so the database entries are not shown. For the demo, the homepage shows three clearly labelled placeholders ("Sample Patient A/B/C", with the notice "Sample placeholders … not real patient reviews"). | Real patient testimonials with written consent. As soon as one is approved, the placeholders disappear. **Before launch, switch off Admin → Settings → "Show clearly labelled SAMPLE testimonials".** |
| Blog | 3 sample posts, labelled sample | Approve, edit or replace; add an author name |
| FAQs | 16 total, 8 of them samples | Review the samples; the wig FAQs come from the client |
| Before/after results | none | Only genuine cases with written consent, if wanted at all |

## 8. Wording that was softened

To avoid misleading claims, which matter especially for medical services, some phrases from the docx were toned down or removed:

| Docx wording | Website wording |
| --- | --- |
| "Best ayurvedic doctor in Hadapsar" | not used as a claim. The page title is "Ayurvedic Clinic in Hadapsar, Pune". |
| "One of the best medical centre and one of the most prestigious clinics in Hadapsar" | "a multispeciality Ayurvedic clinic in Hadapsar, Pune" |
| "Provides you with best hair wigs in Pune" | "Hair Wigs in Pune — Hair Regain Clinic" |
| Spelling and grammar | corrected throughout (for example "Ayurved" → "Ayurveda", "Bachlor" → "Bachelor") |

If the client wants any of the original wording restored, it can be edited in Admin → Content.

## 9. Photos still needed

See `IMAGE_INVENTORY.md` → "Photos the website still needs": doctor, founders, clinic exterior and interiors, therapy rooms, Yoga sessions, Skinergy equipment, real wig products, and two product photos.

## 10. Demo stock photos to replace before launch

59 stock photos (Unsplash/Pexels; 58 in use) are used temporarily wherever a client photo is missing: homepage sections, page heroes, 38 services (each with its own photo), 10 shop products (8 wig/patch products, shampoo, hair colour; 2 of them with a second photo), the 8 wig categories, 12 gallery items and 1 blog post. Each one is labelled on the site and has a **Demo** badge in the admin panel. The admin dashboard lists where they are still in use. The full list with sources is in `DUMMY_IMAGE_INVENTORY.md`.

The most important photos to request:
1. **Hair Regain:** the clinic's real wigs, patches, toppers and extensions, plus the studio (11 solution cards, the hero and 8 shop products use stock photos).
2. **Products:** Anti-Dandruff Shampoo and Hair Colour packshots. Their current photos are unbranded stock and say "Demo image — not the actual product".
3. **Dr. Vrushali Maisekar:** a professional portrait. The site shows "Photograph coming soon"; no stock photo is used for her.
4. Clinic exterior, reception, consultation and Panchakarma rooms; Skinergy room and equipment; Yoga sessions (with consent).

