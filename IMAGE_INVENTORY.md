# Image Inventory

_Last updated: 14 Dec 2026_

## Summary

| | |
| --- | --- |
| Client files received | 29 JPEG photos + 1 MP4 video (folder `images/`, 7.7 MB) |
| Official logo | `public/images/logo/arogya-mantra-logo.png`, an exact byte-for-byte copy (SHA-256 verified) |
| Used on the website | 26 photos, served as optimized WebP |
| Not used | 3 photos + 1 video (reasons below) |
| Website derivatives | 52 WebP files (26 × large up to 1200 px, 26 × small up to 600 px), 2.2 MB total |
| Temporary demo (stock) photos | 59 separate Unsplash/Pexels photos (58 in use), kept apart from the client files. See `DUMMY_IMAGE_INVENTORY.md` and the section below. |

### No AI enhancement was performed

No AI image-enhancement, upscaling, generation or retouching tool was available or used in this project.
The only processing applied is a **basic, programmatic PHP GD pipeline** (`tools/process-images.php`):

1. crop to a set aspect ratio around a chosen centre point,
2. resize down to a 1200 px and a 600 px version,
3. a mild brightness/contrast adjustment on some images,
4. light sharpening,
5. export as WebP (quality 82).

No content was added, removed, replaced or altered. No products, packaging, people, clinic interiors,
treatments or results were generated or faked.

### Original files are protected

- `images/`: the client originals. These are never modified. The SHA-256 of all files was checked before and after processing and was identical.
- `storage/app/public/images/original/`: working copies of the originals. These are the files the pipeline reads.
- `storage/app/public/images/optimized/`: the WebP files used by the website.
- `storage/app/public/images/enhanced/`: empty. Reserved for genuinely enhanced versions if real enhancement is done later.
- `storage/app/public/images/generated/`: empty. No generated images exist.
- `storage/app/public/images/uploads/`: images uploaded through the admin panel.

### The logo is unmodified

The official logo is used exactly as supplied:
- no recolouring, redrawing, filters, cropping or text changes;
- displayed with `width: auto` so its original aspect ratio is always preserved.

## Per-file inventory

All originals are JPEG phone photos (WhatsApp exports dated 14 Dec 2026), unless noted otherwise.

| # | Original file | Size (px) | File size | Subject | Website file | Used for | Processing |
| --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | WhatsApp Image … 13.22.53 (1).jpeg | 899×1599 | 93 KB | Sugandhi Utane pack | `sugandhi-utane` | Shop: Sugandhi Utane | crop, resize, WebP |
| 2 | … 13.22.53 (2).jpeg | 899×1599 | 44 KB | Chandan Facepack | `chandan-facepack` | Shop: Chandan Facepack; Gallery | crop, resize, WebP |
| 3 | … 13.22.53.jpeg | 899×1599 | 55 KB | Abhyanga Tail bottle | `abhyanga-tail` | Shop: Abhyanga Oil; About page | crop, resize, WebP |
| 4 | … 13.22.54 (1).jpeg | 899×1599 | 77 KB | Chyawanprash jar | `chyawanprash` | Shop: Chyawanprash; Gallery; Panchabhoutik page; Blog | crop, resize, WebP |
| 5 | … 13.22.54.jpeg | 899×1599 | 64 KB | Amla Murabba jar (label shows phone and ingredients) | `amla-murabba` | Shop: Amla Murabba | crop, resize, WebP |
| 6 | … 13.22.55.jpeg | 899×1599 | 68 KB | Keshya Tail hair oil | `keshya-tail` | Shop: Hair Oil | crop, resize, WebP |
| 7 | … 13.22.56 (1).jpeg | 899×1599 | 71 KB | Shikakai shampoo | `shikakai-shampoo` | Shop: Shikakai Shampoo; Gallery | crop, resize, WebP |
| 8 | … 13.22.56 (2).jpeg | 899×1599 | 82 KB | Handmade soaps | `handmade-soaps` | Shop: Natural Handmade Soap | crop, resize, WebP |
| 9 | … 13.22.56.jpeg | 899×1599 | 85 KB | Keshya Tail with box | `keshya-tail-box` | Shop: Hair Oil; Gallery; Homepage | crop, resize, WebP |
| 10 | … 13.22.57 (1).jpeg | 899×1599 | 80 KB | Ubtan Powder (Shubh Dipavali) | `ubtan-powder` | Shop: Ubtan Powder | crop, resize, WebP |
| 11 | … 13.22.57 (2).jpeg | 899×1599 | 56 KB | Kumkumadi cream | `kumkumadi-cream` | Shop: Kumkumadi Cream; Gallery; Homepage; Skinergy | crop, resize, WebP |
| 12 | … 13.22.57.jpeg | 899×1599 | 102 KB | Ubtan Powder (second view) | `ubtan-powder-2` | Shop: Ubtan Powder | crop, resize, WebP |
| 13 | … 13.22.58 (1).jpeg | 1448×1086 | 218 KB | Amla Murabba promotional photo | `amla-murabba-promo` | Shop: Amla Murabba; Gallery; Shop banner | crop, resize, WebP |
| 14 | … 13.22.58 3.29.34 PM.jpeg ¹ | 899×1599 | 55 KB | Chandan Facepack (top view) | `chandan-facepack-top` | Shop: Chandan Facepack | crop, resize, WebP |
| 15 | … 13.22.58.jpeg | 718×1599 | 112 KB | Promotional mock-up (appears AI-styled) | — | **Not used** | — |
| 16 | … 13.22.59.jpeg | 718×1599 | 127 KB | Phone screenshot of a promotional mock-up | — | **Not used** | — |
| 17 | … 13.23.02 (1).jpeg | 899×1599 | 118 KB | Abhyanga oil, several bottles | `abhyanga-oil-batch` | Shop: Abhyanga Oil | crop, resize, WebP |
| 18 | … 13.23.02 (2).jpeg | 1600×1200 | 214 KB | Wooden bowls, product unclear | — | **Not used** | — |
| 19 | … 13.23.02.jpeg | 1599×899 | 126 KB | Hair oil, several bottles | `hair-oil-batch` | Shop: Hair Oil; Blog | crop, resize, WebP |
| 20 | … 13.23.03 (1).jpeg | 900×1600 | 61 KB | Keshya Tail on wood | `keshya-tail-wood` | Shop: Hair Oil | crop, resize, WebP |
| 21 | … 13.23.03 (2).jpeg | 900×1600 | 77 KB | Abhyanga Tail on wood | `abhyanga-tail-wood` | Shop: Abhyanga Oil; Gallery; Homepage; Panchakarma page; Blog | crop, resize, WebP |
| 22 | … 13.23.03.jpeg | 1600×900 | 140 KB | Colourful handmade soaps | `natural-soaps-colourful` | Shop: Handmade Soap; Gallery | crop, resize, WebP |
| 23 | … 13.23.04 (1).jpeg | 899×1599 | 60 KB | Abhyanga oil (classic label) | `abhyanga-oil-classic` | Shop: Abhyanga Oil | crop, resize, WebP |
| 24 | … 13.23.04.jpeg | 899×1599 | 61 KB | Hair oil (classic label) | `hair-oil-classic` | Shop: Hair Oil | crop, resize, WebP |
| 25 | … 13.23.05 (1).jpeg | 1600×900 | 141 KB | Gift hamper with diya | `gift-hamper-lit` | Gallery | crop, resize, WebP |
| 26 | … 13.23.05 (2).jpeg | 1599×899 | 136 KB | Gift kit products | `gift-kit-products` | Gallery | crop, resize, WebP |
| 27 | … 13.23.05.jpeg | 899×1599 | 92 KB | Amla Murabba jar | `amla-murabba-jar` | Shop: Amla Murabba; Homepage | crop, resize, WebP |
| 28 | … 13.23.06 (1).jpeg | 1600×900 | 102 KB | Gift hamper on table | `gift-hamper-table` | Gallery | crop, resize, WebP |
| 29 | … 13.23.06.jpeg | 900×1600 | 155 KB | Gift hamper, top view | `gift-hamper-top` | Gallery; Homepage gift-hamper banner | crop, resize, WebP |
| 30 | WhatsApp Video … 13.23.05.mp4 | 848×478, ~20 s | 4.8 MB | Gift hamper unveiling | — | **Not used** | — |

¹ The original filename contains a non-standard space character (U+202F). The file itself was not renamed. The pipeline finds it with a wildcard match.

Each website file exists in two sizes: `{name}.webp` (up to 1200 px) and `{name}-sm.webp` (up to 600 px). Pages serve them with `srcset`.

## Why some files are not used

- **#15 and #16** are styled promotional mock-ups; #16 is a phone screenshot of one. They look AI-styled and are not real product photos, so using them could misrepresent the products.
- **#18**: the product in the wooden bowls cannot be identified.
- **Video**: it could be added to the gift-hamper section later if the client wants. It needs to be compressed first; it was not edited.

## Temporary demo (stock) photos

So the website can be shown to the client before real photography exists, 59 royalty-free stock photos (28 Unsplash, 31 Pexels; 58 in use) are used **where no client photo exists**. They are documented one by one, with source URL, photographer and licence, in `DUMMY_IMAGE_INVENTORY.md`.

- They are stored separately: originals in `resources/images/demo-original/`, website versions in `storage/app/public/images/demo/`.
- No client file in `images/`, `storage/app/public/images/original/` or `storage/app/public/images/optimized/` was overwritten, edited, renamed or deleted. The logo was not touched.
- Every demo photo is flagged `is_demo_image = true` in the database. The public site labels it "Representative image" (products: "Demo image — not the actual product"), and the admin panel shows a **Demo** badge.
- Where a client photo exists, it is always used instead. The demo-image seeder never replaces a client photo.
- They are not shown as Arogya Mantra products, the clinic, the doctor or patients. The doctor section still shows "Photograph coming soon"; no stock photo is used for any person connected with the clinic.

## Photos the website still needs

None of the following were supplied. Until they arrive, the pages show either a neutral "Photograph coming soon" placeholder (doctor, founders) or a labelled demo stock photo (everything else). Nothing was invented or AI-generated.

| Needed photo | Where it goes |
| --- | --- |
| Dr. Vrushali Maisekar portrait (professional) | Homepage doctor section, About, Doctor profile |
| Kailash Maisekar portrait | About — Founders |
| Clinic exterior and signage | Homepage, About, Contact |
| Clinic interiors: reception, consultation room, Panchakarma room | About, Treatments, Gallery |
| Panchakarma and Yoga sessions (only with patient consent) | Panchakarma, Yoga |
| Skinergy treatment rooms and equipment | Skinergy pages |
| Hair Regain: wigs, patches, toppers (real products) | Hair Regain pages, wig products in the shop |
| Anti-Dandruff Shampoo and Hair Colour product photos | Shop |
| Before/after photos (only if genuine, with written consent) | Not used until supplied and approved |

## Replacing images later

In the admin panel, upload a new image to the product, service, gallery item, banner, blog post, category or image content block (Admin → Website content). Uploads are stored in `storage/app/public/images/uploads/` and are automatically recorded as client photos, which removes the demo label. Products can hold several images; use **Make primary** to choose the main one.

To change the crop of an existing original:
1. edit its entry in `tools/process-images.php`;
2. re-run `php tools/process-images.php`.
