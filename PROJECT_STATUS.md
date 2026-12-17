# Project Status — Dr. Maisekar's Arogya Mantra Website

_Last updated: 14 Dec 2026 · Environment: local development only (not deployed, not committed, not pushed)_

## Overall

| Area | Status |
| --- | --- |
| Public website (clinic pages, treatments, Skinergy, Hair Regain, gallery, blog, contact) | Built and tested in the browser |
| Shop: categories, products, variants, search, filter, sort | Built and tested |
| Cart, coupon, Cash on Delivery checkout, order confirmation | Built and tested end to end |
| Customer accounts: register, login, password reset, orders, cancel, wishlist | Built and tested (password-reset email delivery not tested) |
| Appointment, wig and contact enquiries | Built and tested. Stored as `new`, never auto-confirmed. |
| SEO: titles, meta, canonical, Open Graph, sitemap, robots, JSON-LD | Built and checked |
| Security: CSRF, validation, rate limits, honeypot, role-based admin, security headers | Built. Key paths tested. |
| Admin panel (17 modules) | Built, covered by 58 feature tests, and checked in the browser on desktop and mobile, including the new image-management screens |
| UI/UX redesign and demo images (Phases 7–8) | Built. All 119 public pages checked in the browser at 390/768/1366 px (and key pages at 1440/375). 58 labelled stock photos in use until client photos arrive. |
| Online payment (Razorpay) | **Integration built; waiting for the client's keys.** Covered by 35 tests with mocked Razorpay responses. **Never run against real Razorpay (no test or live transaction yet).** Switched off until keys are set; COD unaffected. See Phase 10 and `RAZORPAY_SETUP.md`. |
| Real client content and photos | **Pending.** See `CLIENT_CONTENT_PENDING.md`. |
| Deployment / Git commit / push | **Not done.** Not authorised yet. |

---

## Phase 1 — Setup and foundation

**Done**
- Laravel 13 installed into the existing folder. The existing `.git` was preserved: no new repository, no commits, remote untouched.
- MySQL 8.4 database `arogya_mantra` with its own user. Separate `arogya_mantra_test` database for tests.
- Vite 8, Tailwind CSS v4 and Alpine.js. Fonts (Playfair Display for headings, Lato for body text) are self-hosted at build time.
- Brand theme taken from the logo: burgundy (#870706), leaf green, ivory/cream/beige and gold accents.
- `.env` holds all secrets and is git-ignored. `.env.example` contains placeholders only.

**Database:** 6 migration files.
- Users: roles, phone, active flag, soft deletes.
- Catalogue: categories, products, images, variants, inventory movements, wishlist.
- Commerce: coupons, carts, orders, order items, payments, shipments, refunds.
- Enquiries: appointment, wig, contact.
- Content: blog categories and posts, testimonials, gallery, services, FAQs, banners, content blocks, settings.

## Phase 2 — Public website

**Done**
- Home page with 16 sections.
- About and the doctor's profile.
- Panchabhoutik Chikitsa, Panchakarma (10 therapies), Yoga Therapy.
- Individual service pages.
- Skinergy and its sub-pages.
- Hair Regain and its sub-pages (wigs, patches, bonding, extensions, hair-loss treatments).
- Gallery with filter and lightbox, blog, contact, book appointment, four policy pages, custom 404/403/419/429/500/503 pages.
- Navigation: header with dropdowns, mobile slide-in menu, footer.
- All copy comes from the client's docx and lists. Grammar was corrected and superlatives softened. Anything unconfirmed is marked pending in the admin panel.
- The official logo is used unmodified (exact file copy, aspect ratio preserved).

**Tested**
- A browser crawl of all public URLs returned 200 (the 404 test page correctly returned 404).
- Screenshots were checked on desktop at 1366 px and on mobile at 375 px.
- No horizontal overflow on any checked page.
- The mobile menu opens correctly.
- No broken images.

**Fixed during testing**
- Page titles containing `&` or `'` were escaped twice, showing a literal `&amp;`.
- The account orders table overflowed on mobile.

## Phase 3 — Shop and customer features

**Done**
- 14 categories in 4 collections, 20 sample products (8 with variants), search, price filter and sort.
- Product pages with gallery, variants, Product JSON-LD and a visible "Sample price" badge.
- AJAX cart drawer, cart page, coupon, Buy Now.
- Checkout: Cash on Delivery, Indian states, 6-digit PIN and 10-digit mobile validation, terms required.
- Orders run in a database transaction with row locking:
  - stock is reduced and an inventory movement is written;
  - a pending payment record is created;
  - the coupon usage is counted.
- Order confirmation is visible only to the owner, staff, or a holder of the order's secret link.
- Accounts: profile, password change, order history, order detail with progress steps, customer cancellation (restores stock and releases the coupon), wishlist.

**Tested in the browser (local)**

| Test | Result |
| --- | --- |
| Guest COD order (2 × Hair Oil, ₹658) | Order created; payment pending; stock 50 → 48; movement logged; cart emptied |
| Checkout without terms; invalid PIN | Rejected server-side; entered values kept |
| Coupon WELCOME10 below ₹500 | Rejected with a clear message |
| Coupon WELCOME10 on ₹798 | ₹79.80 discount, total ₹778.20 |
| Logged-in COD order with coupon, then cancel | Cancelled; stock 28 → 30 |
| Registration, logout, wrong password, login | Work; the wrong-password message is generic |
| Customer opening `/admin` | 403 |

**Fixed during testing**
- The wishlist heart button sent the product id while products are addressed by slug, so it returned 404 for everyone. It now works.
- A coupon applied to an order stayed counted after the order was cancelled. It is now released.
- The coupon endpoint returned a redirect to JSON callers. It now returns JSON.

**Automated tests:** the full suite is **60 tests, all passing** (343 assertions): 44 admin, 15 storefront and 1 stock unit test. `tests/Feature/StorefrontTest.php` covers:
- pages and titles;
- checkout, confirmation access, validation and online-payment refusal;
- coupon, cancellation, cross-customer order access and wishlist;
- enquiries, consent and honeypot;
- admin protection.

## Phase 4 — Admin panel

**Done:** 93 admin routes, behind `auth` + staff role + per-module permission (`User::PERMISSIONS`).

| Module | What it does |
| --- | --- |
| Dashboard | Counts for orders, revenue, pending orders, new enquiries, low stock. Lists recent orders and enquiries. "Sample content still present" panel. |
| Products | Search and filters. Create/edit with images (alt text, order) and variants. Stock changes are logged. Archive/restore. |
| Categories | Product counts, sort order. Archiving is blocked while published products remain. |
| Inventory | Stock per product and variant, quick adjust with a reason, movement log. Stock never goes below 0. |
| Orders | Filters and detail page. Status changes; cancelling restocks. Record payment, shipment, refunds (capped at the order total). Print view. |
| Customers | Orders and total spent. Activate or deactivate. |
| Coupons | Create/edit/delete. Codes stored in capitals; percent ≤ 100. |
| Enquiries (appointments, wigs, contacts) | Filters, detail page with call/WhatsApp/email buttons, status and internal notes. Nothing is sent to the customer automatically. CSV export (protected against formula injection). |
| Blog posts and categories, Testimonials, Gallery, Services, FAQs, Banners | Full create/edit/delete. Testimonials show on the site only when approved and not sample. Services carry a "pending doctor review" badge. |
| Website content and Settings | Grouped editors with a "pending" flag per item. The cache clears on save. |
| Admin users (super admin only) | Staff create/edit/delete and roles. You cannot demote or delete yourself, and the last super admin is protected. |

**Tested**
- 44 feature tests (`tests/Feature/Admin`). Every admin page loads for a super admin. Role restrictions are enforced (editor, admin, customer, guest). Covered: product, variant and image create/update, inventory adjustments, order status, payment, shipment and refund rules, enquiry status and export, content and settings saves, user-management safeguards.
- In the browser, signed in as the super admin:
  - All 45 admin pages load without errors (list, create, edit and detail pages for every module).
  - Screens checked visually on desktop: dashboard, products, product edit, order detail, enquiry detail, website content, settings.
  - A stock change made through the product form saved and was logged against the admin user. The test value was then reverted.
  - The appointments CSV export downloads with the right columns.
  - On mobile (375 px) the slide-in admin menu works and no admin page is wider than the screen.
  - A guest is redirected to `/admin/login`; a customer gets 403.

**Fixed during the browser check:** screen-reader-only labels inside tables escaped their scroll box and widened the products, services, inventory and users pages on mobile (up to 894 px). Horizontal scroll boxes are now positioning containers.

**Known behaviour:** clearing a product or page slug while editing regenerates it from the name, which changes its URL.

## Phase 5 — Enquiries

**Done**
- Appointment, wig and contact forms with references `APT-`, `WIG-` and `MSG-YYMM-XXXXX`.
- A thank-you page shows the reference. It also states that an appointment request is **not a confirmed appointment**.
- Consent checkbox, honeypot field, rate limit (6 per minute).
- Enquiries are always stored with status `new`. Only staff can change the status.

**Tested:** all three forms submitted in the browser, each stored as `new` with a reference. A honeypot submission was rejected and nothing was stored.

## Phase 6 — SEO and images

- Unique titles and meta descriptions, canonical URLs, Open Graph tags.
- JSON-LD: MedicalClinic on every page, Product on product pages, FAQPage where FAQs appear.
- `sitemap.xml` (114 URLs, cached for 1 hour).
- `robots.txt` disallows everything unless `APP_ENV=production`.
- Images: 26 client photos are cropped and resized to WebP with a basic GD script. **No AI enhancement** was available or performed. See `IMAGE_INVENTORY.md`.

## Phase 7 — UI/UX redesign, demo images, admin image management

**Done**
- **Design:** burgundy, botanical green, ivory and muted gold. New components: full-bleed photo heroes with a scrim, image cards, photo frames, gold and light buttons, a botanical pattern background and a burgundy glow section.
- **Homepage rebuilt:**
  - photo hero, facts band, four speciality image cards, welcome and philosophy;
  - Panchabhoutik with the five elements; the doctor; Panchakarma and Yoga image cards; Skinergy; a dark Hair Regain section;
  - featured products, why choose us, a gallery mosaic, testimonials, a promo banner, the blog, an appointment CTA and a contact block.
- **Page heroes:** every main page has a photo hero (`x-page-hero` with `bg-key`, editable in Admin → Website content). Panchabhoutik, Panchakarma, Yoga, Skinergy, About, Contact and Appointment pages have image sections. Service cards and service pages show photos.
- **Hair Regain:**
  - a dark photo hero and a grid of 11 solution cards, each with its own photo: natural wigs, synthetic wigs, men's patches, women's toppers, extensions, replacement systems, bonding, clipping, restoration, wigs for cancer patients and alopecia;
  - an enquiry banner, a 3-step process, a gallery and the wig enquiry form;
  - the sub-pages have photo heroes.
- **Shop:**
  - the landing page has collection tiles;
  - product cards show a second image on hover, a wishlist heart and a "Demo image" chip;
  - product pages have previous/next arrows, a stock line, and the label "Demo image — not the actual product" on stock photos.
- **Animations:**
  - scroll reveal with stagger, a clip-path image reveal, subtle hero/image parallax (≥768 px only), a slow hero zoom and hover lift/zoom;
  - counters only for real database counts (Panchakarma therapies, Yoga batches, skin and hair services);
  - everything is disabled under `prefers-reduced-motion`; content stays visible without JavaScript.
- **Demo images:**
  - 37 Unsplash/Pexels photos at the time (59 after Phase 8; `DUMMY_IMAGE_INVENTORY.md`), assigned by `DemoImageSeeder` only where no client photo exists;
  - flagged with the new `is_demo_image` column on 7 tables and labelled on the site.
- **Sample testimonials:** shown only while no genuine testimonial is approved and the setting `show_sample_testimonials` is on. They are visibly marked as samples.
- **Admin image management:**
  - thumbnails in the product, service, gallery, banner, blog and category lists, with **Demo**/**Client** badges and a "demo images only" filter;
  - live preview before upload, replacement uploads, a "this is a demo image" checkbox, several product images, and **Make primary** (`admin.products.images.primary`);
  - image content blocks with previews in Website content;
  - a dashboard panel "Demo images still in use". Permissions are unchanged.

**Tested**
- `php artisan test`: **81 tests, 541 assertions, all passing**. These include 7 demo-image tests (the seeder never replaces client photos and is idempotent; labels shown and hidden correctly; sample testimonials can be switched off; all 11 Hair Regain solutions are listed) and 14 admin image tests (badges, filters, upload/replace, make primary, demo flag, permissions).
- `npm run build`: succeeds.
- In the browser, public site:
  - 33 public pages at 1440, 1366, 768, 390 and 375 px: no horizontal scroll and no broken images;
  - the homepage and Hair Regain checked visually at 1366 px; the homepage, mobile menu and a product page checked visually at 390 px;
  - add to cart, the cart drawer and a guest Cash on Delivery checkout: order `AM261214-6ZKGR` was created as a local test order and can be deleted; the order notes say "LOCAL QA TEST ORDER";
  - a guest clicking the wishlist heart is sent to sign in.
- Browser console: no errors except the expected 401 from the guest wishlist call. No new errors in `storage/logs/laravel.log`.
- Database: every image path in products, gallery, services and content blocks exists on disk. 22 client and 10 demo product images; 12 client and 12 demo gallery items.

- In the browser, admin (signed in as the super admin):
  - the dashboard panel "Demo images still in use" shows 100 items by type, and each row links to the filtered list;
  - the Demo/Client filters return the right rows on products (10/10), services (38/0; 14 have no photo), categories (8/1), gallery (12/12), blog (1/2) and banners (0 demo); thumbnails load and none are broken;
  - **Make primary** on Abhyanga Oil moved the chosen photo first, and the shop showed it; the original order was then restored exactly;
  - the upload preview ("New photo · not saved yet", with Clear selection) works on the product and gallery forms; the product form was not saved;
  - on a temporary hidden gallery item: an upload is saved as a client photo; ticking "temporary demo image" flags it as demo; uploading a replacement stores the new file, deletes the old upload and makes it a client photo again; deleting the item removes its file. The item was then deleted, so the gallery is back to 24 items;
  - only files under `images/uploads/` can ever be deleted by the admin; client originals and demo photos are protected;
  - Website content: all 31 demo image blocks show a preview, a replace field and a demo checkbox;
  - at 375 px, 11 admin image screens have no horizontal scroll.

**Not tested in the browser:** the signed-in wishlist toggle (covered by feature tests) and real devices.

**Fixed during the checks:**
- the Hair Regain "Not sure what suits you?" card sat alone on the last row; it is now a full-width banner;
- "Add to cart" wrapped onto two lines at 390 px;
- the Basti service used a turmeric-milk photo; it now uses a neutral herbal-preparation photo;
- a test assumed the test database had no demo images.

---

## Phase 8 — Remaining public redesign and final visual audit (14 Dec 2026)

### 1. Homepage, header and footer (completed, browser-tested)
- Doctor introduction: a framed burgundy portrait card with the initials "VM", the name and "Photograph coming soon", in place of the grey placeholder. No photo of the doctor is invented. The doctor page uses the same card; founder cards on About use a smaller initials badge.
- Navigation: a gold underline grows from the centre on hover and marks the current page (`aria-current="page"`).
- Buttons: a soft light sweep on hover, and the arrow icon nudges forward.
- Mobile menu: items fade in one after another when the menu opens.
- Footer redesigned: burgundy background with a faint botanical pattern; a closing line with Book an Appointment and WhatsApp; logo on an ivory badge (logo file untouched); Clinic, Shop and Visit us columns (two link columns side by side on phones); Cash on Delivery note; policy links and disclaimer.
- Sections slide in from the left or right on desktop (welcome, philosophy, Panchabhoutik, doctor); on phones they use the normal fade-up.
- The consultation banner used on many pages now matches the footer style, with gold and outline buttons.

### 2. Other pages improved (completed, browser-tested)
- Hair Regain sub-pages (`/hair-regain/hair-wigs`, `hair-patches`, `hair-bonding`, `hair-extensions`): each now shows only its own service. Before, wig, patch and bonding services appeared on all three. Each section has a heading, and the catalogue notes that photos are representative and prices are samples.
- Individual treatment pages: the treatment photo is also shown framed beside the text (with its "Representative" label), not only behind the dark header. "Related" became "You may also want to explore".
- Skinergy sub-pages, blog and gallery now have photo headers like the rest of the site. The gallery header uses a client product photo. The Facilities page still shows no equipment photos.
- Shop cards: product names are limited to two lines, so prices and buttons line up.
- About: founder initials badges no longer stretch to the card height.

### 3. Hair Regain image coverage
| Page / item | Photo now |
| --- | --- |
| Hair loss | Consultation with gloved hands and a scalp lamp |
| Male pattern baldness (Hair Regain) | Men's hair system on a lace base |
| Baldness (Skinergy) | Young man checking his hairline |
| Female pattern hair loss | Woman checking her parting in a mirror |
| Alopecia areata (Hair Regain) | Wig styles (unchanged) |
| Alopecia areata (Skinergy) | Scalp care |
| Dandruff | Hands parting hair over a dry, flaky scalp |
| Hair fall | Hands removing fallen hair from a brush |
| Hair concerns during chemotherapy | Calm woman in a soft headscarf |
| Wigs for cancer patients | Wig on a head form (unchanged) |
| Patches and toppers for women | Women's topper (unchanged) |
| Hair bonding / clipping / extensions | Bonding application / clip-in wefts / extensions (unchanged) |
| Natural and synthetic wigs, men's patches, women's toppers, extensions | Solution cards on `/hair-regain` each have their own photo (unchanged) |

No photo shows a real result, a before/after, a branded product or a procedure. All carry the "Representative" label.

### 4. Product image coverage
- 20 products: 10 have client photos (unchanged). The other 10 have one labelled demo photo each, and two now also have a second photo for the hover swap and the product gallery: Men's non-surgical hair patch (hair system on a lace base) and Women's long natural-hair wig (wig being styled on a head form).
- Product categories: the 6 Ayurvedic/skin/hair-care categories still have no image (none is shown); the 8 wig/patch categories have demo photos. Hair Extensions now has its own photo instead of repeating the service photo.
- All product cards use the same 4:5 image ratio.

### 5. Temporary images
- 22 new photos were added (18 Pexels, 4 Unsplash), each with source page, photographer and licence in `DUMMY_IMAGE_INVENTORY.md` rows 38–59. Total: 59 photos, 58 in use. `ayurveda-consultation` is no longer assigned.
- After this change **no two services share a demo photo**. Before, 18 services shared 8 photos.
- `DemoImageSeeder` was updated and re-run on the local database. A fingerprint of all 38 client-photo assignments was taken before and after, and it was identical: no client photo was replaced.
- Weak matches to replace first: Dandruff (a dry scalp, no clinician) and Rakta Mokshan (neem leaves, not the procedure). On the Skin Brightening card the crop cuts off the bowl of face pack.

### 6. Animations (completed, browser-tested)
- Already present: scroll reveal, staggered card reveal, image reveal, card hover lift and image zoom, hero zoom, subtle parallax.
- Added: left/right/zoom reveals (desktop only), the nav underline, the button light sweep and arrow nudge, the staggered mobile menu, and growing gold dashes on footer links.
- `prefers-reduced-motion` turns all of it off: animations become near-instant and reveals start visible. Only transform and opacity are animated.

### 7. Desktop and mobile testing (browser emulation in Chromium; no real devices)
- All 119 public pages (every page in the sitemap plus cart, checkout, login, register, Hair Regain and Skinergy sub-pages) loaded in frames at 390, 768 and 1366 px: no horizontal scroll and no broken images on any of them.
- Inspected by screenshot: home (1440/390), about, doctor, Hair Regain sub-pages, service pages, Panchakarma, Skinergy sub-pages, shop, product detail (1440/390), gallery, checkout (view only), mobile menu and footer (390).
- Shop, signed in:
  - variant selection on the men's wig ("Please choose an option" without one, then Dark Brown added at ₹12,000);
  - the cart drawer and removing an item;
  - wishlist add and remove;
  - the product photo gallery arrows on a phone.

  The cart was left as it was (Amla Murabba × 1). **No order was created.**
- Enquiry forms were not submitted in the browser, so as not to store more enquiries. They are covered by feature tests.

### 8. Remaining broken images or links
- None found. A crawl of 127 pages checked 168 images and 56 filter links. A 404 seen during testing was a wrong address in my own test list (`/appointment`; the real route is `/book-appointment`), and nothing links to it.

**Fixed during the audit:**
- The sideways reveals made pages scroll horizontally on phones. They now apply only on desktop, and the page body clips horizontal overflow.
- The gallery's hidden lightbox image had an empty `src`, so the browser requested the page again. It is now rendered only when the lightbox opens.

### 9. Automated tests
- 82 tests passed (554 assertions), including a new test that each Hair Regain sub-page lists only its own services. `npm run build` succeeds. `laravel.log` has no new errors (the only entry today is from 10:21, during the early build).

### 10. Client-content dependencies
- The doctor's photo (the portrait card stays until it arrives) and Kailash Maisekar's photo and profile.
- Real Hair Regain photos: wigs, patches, toppers, extensions, and the clinic. These matter most.
- Real product photos for the 10 wig, patch, shampoo and hair-colour products, and real prices.
- Clinic, therapy room and equipment photos (the Facilities page deliberately has none).

**Not tested:** real phones and tablets, Safari and Firefox, screen readers, and performance on slow networks.

---

## Phase 9 — Dual transparent logo, transparent navbar, spacing and responsive polish (14 Dec 2026)

### 1. Logo files (originals untouched)
- The client supplied two transparent PNGs: burgundy (1378×1141) and white (1378×1142), both RGBA.
- Byte-identical copies are at `public/images/logo/arogya-mantra-logo-burgundy.png` and `arogya-mantra-logo-white.png`. Their sha256 matches the originals in Downloads.
- Proportional web copies were made with GD, keeping the alpha channel: `-480.png` (about 80 KB) and `-240.png` (about 24 KB) for each colour. No recolouring, cropping, filters or backing plates.
- The old `arogya-mantra-logo.png` (opaque white background) is unchanged. It is still used only for the OG/social image and the schema `image`.

### 2. Logo rule: a dark background gets the white logo; a light one gets burgundy
- New `<x-logo>` component with variants `burgundy`, `white` and `auto`. `auto` stacks both images and CSS shows the one that matches the surface underneath.
- Header (`auto`):
  - white over dark photo heroes;
  - burgundy on light pages (shop, product, cart, checkout, account, blog post, doctor page, policies, 404);
  - white once scrolled, over the translucent burgundy bar.
- Mobile menu panel (light): burgundy.
- Footer (dark burgundy): white. The ivory badge was removed.
- Admin sidebar, admin login, order print header, 500/503 pages, favicons and schema logo: burgundy.

### 3. Navbar
- The header is fixed and transparent over the hero.
  - Text, icons, cart badge and CTA colours come from CSS variables, so the whole header switches between light and dark together.
  - The active page gets an underline; hover is subtle.
- Scrolling past 24px:
  - the utility row collapses;
  - the main row shrinks (88→72px on desktop, 72→64px on mobile);
  - the logo shrinks proportionally;
  - the background fades to `rgb(66 5 4 / .9)` with a blur;
  - the white logo cross-fades in.
- Layout does not shift: `main` is padded by `--header-h`, and photo heroes and page heroes slide underneath.

### 4. Spacing
- `.section` padding: `py-20 lg:py-28` → `py-14 lg:py-20`.
- Matching scale-down of section paddings across 21 public templates:
  - `py-20/24` → `py-14/20`;
  - `py-16/20` → `py-12/16`;
  - CTA band `py-16/24` → `py-12/16`.
- Dark page heroes: `py-20/28` + `min-h 26rem` → `py-14/20` + `min-h 21rem`. Light page heroes: `py-14/20` → `py-10/14`.
- Section heading bottom margin: `mb-12` → `mb-10`.
- Footer statement and column rows: `py-14` → `py-10/12`. Also fixed the duplicated gold dash on the footer eyebrow.
- Measured gaps between consecutive content blocks at 1440px went from 205–290px to about 175–205px. The remaining larger gaps are where two backgrounds meet.

### 5. Other polish
- With no real doctor photo, phones show the text first and a smaller placeholder card (homepage and doctor page). The design is unchanged once a photo is uploaded.
- Cart line items on phones: a compact two-row layout (thumbnail + name, then quantity / total / remove).
- `heading-xl` scaled slightly down (6xl → 3.5rem on desktop).

### 5b. Follow-up polish (after the user's review)
- **Wider content:** `.container-site` is now fluid, up to 1472px, with a gutter of `clamp(1.25rem, 3.5vw, 3rem)`. Side margins at 1440px dropped from about 112px to about 50px.
- **Tighter sections:**
  - `.section` padding is now `py-12 lg:py-16`, with section paddings in the templates reduced one more step;
  - page heroes are shorter, and the homepage hero is lower (660px min height, smaller top and bottom padding);
  - the contact page's map section has no extra padding.
- **Image-reveal bug fixed:** photos with `data-reveal="image"` start fully clipped. The browser counted them as never on screen, so they stayed hidden. That included the homepage Hair Regain main photo and two others. `app.js` now watches the unclipped parent instead.
- **Featured products:** a horizontal scroll-snap rail. Exactly 4 cards show on desktop, 2.2 on tablets and 1.2 on phones; the rest are reached by scrolling sideways.
- **"Why choose" cards:** the large numbers sit fully inside each card (previously clipped at the right edge) and are more visible (gold at 45% opacity).

- **Top contact strip removed** at the user's request: location, phone and user name/sign-in. The header is now one row. The account / sign-in link moved to a user icon beside the wishlist and cart. The phone number and address still appear in the footer, on the Contact page and in the mobile menu.

- **Homepage hero product card removed** at the user's request. The hero is now text over the full background photo. Products are promoted in the "Featured Ayurvedic products" rail further down.

- **Site-wide whitespace pass:** found by automated scans of 34 representative pages at 1440px and 375px:
  - unbalanced two-column layouts;
  - empty vertical bands over 170px (desktop) or 130px (phone).
- **Section padding:** `.section` is now `py-10 lg:py-14`.
- **Doubled padding removed:** a new unlayered CSS rule collapses most of the top padding when two plain-background sections are adjacent.
- **Closing CTA band:** outer padding moved to the bottom only, and the inner box is a bit shorter.
- **FAQ, About and blog post sections:** FAQ top padding reduced; the remaining fixed `py-16` sections on About and the blog post now match the standard.
- **Service pages:**
  - photo and description on the left (8 columns);
  - "Helpful in" and the Consultation card on the right (4 columns), sticky;
  - the columns now end at about the same height, where before the sidebar was much taller than the text.
- **Panchabhoutik:** the intro now runs full width, with the five elements as a row of five tiles instead of a tall side card.
- **Enquiry/booking sections:** the short text column next to a tall form is now sticky. Applies to the Hair Regain pages, Skinergy and Yoga; on Book Appointment it is the "How it works" sidebar.
- **Shop and account sidebars:** both are sticky; the shop sidebar scrolls internally if it is taller than the screen.
- **Homepage:**
  - treatment image cards shortened;
  - the Yoga quote card shortened;
  - the gallery bento now fills its 4×3 grid exactly (the 7th tile spans two columns), so there is no empty slot.
- **Contact:** the map placeholder is shorter (until a real map is set).

- **Framed photos:**
  - The decorative gold outline offset 16px behind every `.photo-frame` looked like a misaligned border, so it was removed site-wide.
  - Follow-up: the outside ring was still cut off by the image-reveal `clip-path` on revealed photos, so edges looked uneven. Now:
    - the shadow sits on the outer `.photo-frame`;
    - the gold hairline is drawn inside the photo's rounded edge (`.photo-frame-inner::after`);
    - every layer shares one radius: 1.5rem on phones, 2rem on desktop.
  - Checked at 1440px and 390px.
  - **Extended to all other rounded photos:**
    - The image-reveal end state is now `clip-path: inset(-3rem)` instead of `inset(0)`, so shadows on revealed photos are never trimmed. The start state hides the photo the same way as before.
    - A new `.photo-edge` utility draws the same inner gold hairline. It is applied to 8 photo boxes: the homepage Skinergy and Hair Regain photos (×3), About, Panchakarma, Panchabhoutik, Skinergy and the light page-hero photo.
    - Corners are 1.5rem on phones and 2rem on desktop.
  - **Mobile sweep (31 pages at 390px):** `.photo-edge` was added to the remaining rounded photo boxes. These are:
    - the homepage gallery tiles and the small overlapping Skinergy product photo, whose white border is now an outside ring, so the photo's edge stays round;
    - the Hair Regain gallery;
    - the Skinergy facility photos;
    - the gallery masonry;
    - the product-page main image.
  - Their old `border-beige` outer borders were replaced, so every photo has the same edge.
  - **Product images:**
    - Product cards: the photo now covers the card's 1px border at the top and sides (`-mx-px -mt-px`, rounded top), so there is no light hairline between photo and card edge.
    - Product-page thumbnails: the gold photo edge, with the active one marked by an outer burgundy ring instead of an inset border.
    - Cart and checkout thumbnails: the gold photo edge.
    - Checkout: the quantity badge is no longer clipped by the thumbnail.
  - **Wishlist:** product cards here showed two buttons stacked in the photo's top-right corner, the card's own heart and the wishlist's remove (×) button. `x-product-card` now takes `:save-button="false"`, which the wishlist uses, so only the remove button shows. Account and order pages have no images.
  - **Blog:**
    - Blog cards, on the blog list, related articles and homepage: the photo now covers the card's 1px border, with no light hairline.
    - Article photo: wrapped in `.photo-edge` with the gold hairline and 1.5rem/2rem corners. It is 16:10 on phones and 16:8 from `sm`. The conflicting `-mt-0 mt-10` was removed.
  - **Homepage contact block:** its outer `border` is now an inset ring, so the photo reaches the box edge.
  - **Tablet check (768px):**
    - The gallery (3 columns, 24 tiles) and the service-page main photo were already flush.
    - Card-top photos in `x-service-card` ("You may also want to explore" and treatment lists), the Panchakarma service cards and the Yoga batch cards had a 1px light gap. These now use `-mx-px -mt-px` and a rounded top.
    - Verified 0px gaps on Shirodhara (3 cards), Panchakarma (10) and Yoga (4).
  - **Homepage and shop at 768px:**
    - All image edges measured flush.
    - Homepage gallery bento fix: the tall tile was the 4th one. That pushed the 2-wide last tile onto a 4th row and left two empty cells, at tablet and desktop. The 3rd tile is now the tall one, plus `md:grid-flow-row-dense`, so 7 tiles fill the 4×3 grid exactly. The phone layout (2 columns) is unchanged.
  - **About and doctor pages at 768px:**
    - Parallax fix (`initParallax` in `app.js`): the shift is now capped at the 4% spare margin that the 1.08 scale leaves (`height × 0.04 − 1`). Before, it could slide a photo's own edge into its frame; the About clinic photo showed a 3px strip on tablet. Measured across the scroll range: the About photo keeps at least 20px of overlap, and the page-header photo never exposes an edge.
    - Doctor portrait card: clean, no change needed.
  - **Panchakarma and Yoga at 768px:** all clean, no change needed.
  - **Skinergy and Hair Regain at 768px:**
    - All image edges were flush.
    - Page galleries now size their columns to the photo count: 1 photo is one centred column, 2 photos are two centred 4:3 tiles, 3 photos are three columns, and 4 or more are four columns. Before, Skinergy's 2 photos sat in a 4-column row with half the row empty.
  - **Blog and contact at 768px:**
    - All image edges were flush, including the contact page header (parallax never exposes an edge).
    - Blog list: `blog.partials.card` takes `wide`. A lone last card in a 2-column row spans the row from `sm` to `xl`, with the photo on the left (flush, rounded on the left) and the text on the right. At `xl` it goes back to a normal card in the 3-column row.
    - Related articles: with fewer than 3 posts, the grid is 2 columns and centred (`max-w-4xl`). Before, 2 narrow cards sat in a 3-column row.
  - **Shop and product pages at 768px:**
    - All image edges were flush, including the main photo, thumbnails and product cards.
    - Product page:
      - Photo and details now sit side by side from `md`; before, that only happened from `lg`. At 768px the photo is 341×426 and "Add to cart" is on the first screen (y≈550–620). Before, a full-width 4:5 photo about 890px tall pushed it below the fold.
      - The image `sizes` hint was updated to match.
    - Related products: an odd last card is hidden on tablet only (`sm:max-lg:hidden`), so there is no lone card. Desktop shows all of them in one row.
    - Category pages with a single product keep the standard left-aligned grid.
  - **Admin at 768px:** the pages were rendered in-process as the existing admin user, read-only GETs with no browser sign-in.
    - Bug: `aspect-*` image boxes without `overflow-hidden` grew to fit tall photos. The admin gallery had uneven card heights, and product photo tiles and banner thumbnails could do the same. Those boxes now clip.
    - Their top/side edges cover the card's 1px border (`-mx-px -mt-px`, rounded top), so they sit flush.
    - Banner thumbnails at `sm+` are absolutely filled (`sm:absolute sm:inset-0`, `min-h-36`), so the photo follows the text height instead of its own.
    - Verified: 24 gallery tiles all 172px tall and flush; 4 product photo tiles all 327px square; banner photo height equals card height.
    - List-table thumbnails (a framed 1px border, even on all sides) and the content/blog image fields were already fine. Tables scroll inside their wrapper, and pages don't overflow.
  - **Admin at phone landscape (844×390):** all photos flush, no page overflow.
    - The product editor's saved-photo grid went to 3 columns from `md` (was `lg`): in landscape, a 2-column tile was 365px tall on a ~330px visible area, hiding its alt-text box. Tiles are now 238px there (213px at 768 portrait, unchanged at desktop).
  - **Admin at tablet landscape (1024×768):** all photos flush, no page overflow.
    - Banners went two-per-row at `lg`, but the 288px sidebar left each card 328px wide. The text column was ~136px, so the photo stretched into a 192×431 strip and the button link was cut off. Banners now stay one per row until `xl` (672px cards, 192×189 photo), and the button link wraps (`break-words`). At 1280/1440 they are two per row as before.
  - **Admin at small tablet (600–700px):** all photos flush, no page overflow.
    - Between 540 and 639px the product editor showed one saved photo per row, as 526px squares at 600px. It now goes two-per-row from 540px (`min-[540px]:grid-cols-2`, was `sm:`), giving 225–263px tiles.
    - 540 rather than 480: at 480 the 195px tiles made the "Primary" and "Client photo" badges overlap. Verified no overlap at 390–768.
  - **Admin at large tablet (iPad Air 820, iPad Pro 11" 834/1194, iPad Pro 12.9" 1366):** all photos flush, no page overflow, nothing upscaled.
    - Bug: on the product editor's primary photo, the absolutely positioned "Primary" (top-left) and status (top-right) badges overlapped whenever a tile was under ~205px. That happens at 1024, 1280 and 1366, where the Publishing panel sits beside the photos. The earlier 1024px check missed it.
    - Fix: both badges now sit in one `flex-wrap justify-between` row (`absolute inset-x-2 top-2`), so on narrow tiles the status badge drops below "Primary". Verified no overlap at 320–1920.
    - The row is `pointer-events-none` with clickable children, so the photo's open-full-size link and the badge tooltip still work.
  - **Admin on ultrawide monitors (2560×1080, 3440×1440, 5120×1440):** photos fine, with the same sizes as 1920 because content is capped at `max-w-7xl`. Nothing upscaled, no overflow.
    - Fix: the top bar was uncapped. Its page title sat at the far left (x=320) and the account controls at the far right, with the content centred ~900px away at 3440.
    - The header row is now `mx-auto max-w-[84rem]` (the content's 80rem plus its `lg:px-8` padding), so title and controls align exactly with the content edges from 1024 to 5120. Phone and tablet header unchanged.
  - **Admin forms (22 create/edit pages + settings/content, checked at 390/768/1440):** no page overflow, no field spilling out of its card, submit buttons reachable. The content page's section tabs are an intentional horizontal scroll strip.
    - Fix: every form field was under 16px (`.form-input` 15.2px; 14 admin fields with `text-sm`/`text-xs` at 14px or less), which makes iOS Safari zoom the page on focus.
    - `.form-input` is now `text-base sm:text-[0.95rem]`, and those overrides are `text-base sm:text-sm` / `sm:text-xs` (products form, categories list, inventory list). Fields are 16px on phones and unchanged from 640px up.
    - This also fixes the public forms (contact, book appointment, login, register), which share `.form-input`.
  - **Admin tables (16 list/detail pages, checked at 390/768/1440):** every table scrolls inside its own box, and no page overflows. At 1440 no table needs sideways scrolling.
    - Fix: two-word column headers ("Total spent", "In stock", "Transaction ID"…) wrapped, and status badges were squeezed. Services' "Pending doctor review" `badge-sample` broke onto three lines in a narrow Status column.
    - `.admin-table th` is now `whitespace-nowrap`, and `.admin-table .badge, .admin-table .badge-sample` too; the table scrolls instead.
    - Tablet (768): Products, Blog and Services hide the Actions column off the right edge. Left as is: each row's name already links to its edit page, and only View/Delete/Archive need a sideways swipe.
  - **Admin buttons (26 pages, checked at 390/768/1440 with icons rendered):** no overlapping, wrapping or off-screen buttons at any size.
    - Fix: several mobile tap targets were small — header Log out (40×28), the icon-only delete buttons on gallery cards, product photo tiles, testimonials and banners (32×32 / 48×32), and the Website content section tabs (32px tall).
    - The buttons are now at least 40×40 on phones (`min-h-10 min-w-10 … sm:min-h-0 sm:min-w-0`) and the tabs 36px (`py-2 sm:py-1.5`). Tablet and desktop are unchanged.
    - Note: the earlier per-size image checks rendered the copies without icons (the app JS was blocked cross-origin from the scratch server). The badge checks were repeated with icons at 390/768/1440: no overlap.
  - **Admin navigation (checked at 390/768/1440):** the drawer (phones and tablets) opens, closes with ✕, the backdrop and Esc, and highlights the current page. The desktop sidebar is fixed with the content offset beside it.
    - Fixes in `admin/layouts/app.blade.php`:
      - The menu list now starts scrolled so the current page is in view; Settings and Admin Users were below the fold at 1440×900 and 1280×720 and on phones.
      - The page behind the open drawer no longer scrolls.
      - The closed drawer's 21 links are skipped by Tab and screen readers (`inert`).
      - Focus moves to ✕ on open and back to the menu button on close; the button reports `aria-expanded`.
      - ✕ is 40×40.
      - Phones get a "View website" link in the drawer footer, since the header hides it below 640px.
  - **Admin modals (checked at 390/768/1440):** the admin has no custom modal windows.
    - All 17 delete/archive/cancel/refund/remove actions ask with the browser's own confirm box, which the device sizes itself. Every destructive form has one.
    - The only overlay is the nav drawer (checked above).
    - The success/error/info message boxes (`admin/partials/flash.blade.php`) wrap long text cleanly at all three sizes and close with ✕.
    - Fix: the ✕ was a bare 16px icon. It is now 40×40 on phones and 32×32 from tablet up, with negative margins so the box height is unchanged.
  - **Admin dashboard (checked at 390/768/1440):** no overflow, clipped text or broken images at any size.
    - Fix: the "Recent activity" and "Before launch" labels overlapped the card below them by 12px at every size. Their `-mb-3` was meant to cancel the list spacing, but Tailwind v4 applies `space-y` as a bottom margin, so it pulled the label into the card. Changed to `mb-3`; all three section labels now sit 12px above their cards.
    - Fix (phones): the 9 number cards were one per row (14 cards stacked before Recent activity). They are now two per row on phones, with the icon above the label and a slightly smaller number. Recent activity moved up from about 1,900px to about 990px down the page. Tablet (2 per row) and desktop (4 per row) are unchanged.
    - Fix: order numbers no longer break mid-ID ("AM261214-" / "OYISL") in the dashboard, Orders and customer-detail tables (`whitespace-nowrap`); the tables scroll sideways instead.
  - Homepage Panchabhoutik and doctor sections: photos now fill their column and the text column is wider (7 of 12), removing the wide empty gutter between photo and text.

### 6. Image proportion findings (reported, not hidden with CSS)
- Wide banners crop very tall photos by 70–78% (`about` clinic interior, `blog` herbs, `gallery`/`contact`/`book-appointment` heroes). The subject stays readable because they are scrimmed backgrounds, but landscape originals would suit better.
- Portrait cards show landscape stock photos at about 50% crop (Hair Regain grid, Skinergy soaps). Acceptable for now; replace them with portrait client photos.
- Already known: the `skin-ubtan-turmeric` crop on the Skin Brightening card is weak.

### 7. Verification
- Automated tests: 83 passed (565 assertions). This includes a new `test_logo_variants_follow_the_background`, and the admin login test now expects the burgundy logo.
- `npm run build`: OK.
- Header logo and overflow check on 22 key pages at 375, 768 and 1440px: all correct, no horizontal overflow.
- Screenshots:
  - homepage top and scrolled at 1440;
  - Panchakarma and cart headers at 1440;
  - homepage, cart and open mobile menu at 390.
- Admin: all 27 parameterless admin GET screens return 200 with the burgundy logo.
- `laravel.log`: no new errors. The only entry today is from a `route:list` console call at 10:21.
- Client originals: 30 files, none modified. The DB client-photo fingerprint is unchanged (38 / `9b07fbad…`).
- **Not tested in this phase:**
  - real devices, Safari or Firefox;
  - placing a new order or submitting forms (deliberately, so no records were created);
  - 1366px screenshots (covered only by the overflow and logo scans at 1440);
  - admin pages at mobile widths.

---

## Phase 10 — Razorpay payment gateway (15 Dec 2026)

**Status: implemented; tested with mocked Razorpay responses only.** The client's keys have not been provided, so **no request has been sent to Razorpay** — not in Test Mode and not in Live Mode. Local `.env` has empty `RAZORPAY_KEY_ID`, `RAZORPAY_KEY_SECRET` and `RAZORPAY_WEBHOOK_SECRET` and `RAZORPAY_MODE=test`. Client instructions: `RAZORPAY_SETUP.md`.

### What was there before
- A `RazorpayGateway` skeleton with a signature check, and `config/payments.php` (key id + secret).
- Checkout refused online payment.
- `payments` and `refunds` tables. COD and manual payment/refund recording in admin.

### Implemented (code complete)
- **Configuration:**
  - Settings: `RAZORPAY_MODE` (`test`/`live`), `RAZORPAY_KEY_ID`, `RAZORPAY_KEY_SECRET`, `RAZORPAY_WEBHOOK_SECRET`. Empty placeholders are in `.env.example`; the local `.env` only gained the two missing keys, both left empty except mode.
  - Online payment is offered only when everything is valid: keys present, and the mode matches the key prefix.
  - Test mode is refused when `APP_ENV=production`.
  - Only the Key ID is sent to the browser.
- **Order creation:**
  - Checkout revalidates the cart and stock and recalculates totals on the server, exactly as for COD, then creates a pending order that reserves the stock.
  - It then creates the Razorpay order server-side, in INR and in paise, and stores the Razorpay order ID on the payment row.
  - The cart is emptied only after Razorpay accepts. If Razorpay fails, the order is cancelled (stock returned) and the cart is kept.
- **Checkout page (`/order/{order}/pay`):**
  - Uses the official Razorpay Checkout with the server-made order ID.
  - Handles success, failure (with a message), closing the window, a slow or blocked script, and retry on the same Razorpay order.
  - Shows a test-mode notice and a "Cancel and return to cart" option (returns stock and puts items back in the cart).
  - Access is limited to the order owner or the order's private token.
- **Server verification:**
  - Checks ownership, that the Razorpay order ID matches the order, and the HMAC signature using the Key Secret.
  - Then **fetches the payment from Razorpay's API** and checks the amount and currency. Only a `captured` payment marks the order paid; an `authorized` one is captured by the server first.
  - Marking paid is idempotent, using row locks and the payment ID.
- **Webhook (`POST /webhooks/razorpay`):**
  - Exempt from CSRF; authenticated by an HMAC of the raw body with the Webhook Secret.
  - Handles `payment.authorized`, `payment.captured`, `payment.failed`, `order.paid` and `refund.created/processed/failed`.
  - Repeat deliveries are ignored, using the `payment_webhook_events` table keyed on `X-Razorpay-Event-Id`.
  - A failure can never overwrite "paid"; mismatched amounts are rejected.
  - Responses: 400 for a bad signature, 503 when the secret is missing, 500 on errors (so Razorpay retries).
- **Failures and edge cases:**
  - Browser-reported failures are stored as notes only; Razorpay-confirmed failures set payment status Failed, and the customer can still retry.
  - A payment that arrives after cancellation, or a duplicate payment, is recorded and flagged in staff notes for a refund.
- **Expiry and stock:**
  - Unpaid online orders hold stock for 30 minutes (`RAZORPAY_PENDING_MINUTES`).
  - `php artisan payments:expire-unpaid` (scheduled every 5 minutes) first asks Razorpay whether a payment went through, then cancels and returns the stock.
  - Customers cannot cancel a paid online order themselves; they must contact the clinic.
- **Admin order page:**
  - A new "Online payment (Razorpay)" panel shows status, amount and currency, internal order, Razorpay order ID, payment ID, paid time, mode, last failure and the failed attempts.
  - A "Check payment with Razorpay" button recovers lost callbacks.
  - No keys are shown.
- **Refunds:**
  - "Refund via Razorpay" calls Razorpay's refund API. It is limited to the captured amount minus refunds already made or pending, and the refund record is written before the call so it cannot be duplicated.
  - Status stays *Pending at Razorpay* until Razorpay confirms it by response, webhook or "Check status". Failures are recorded with Razorpay's reason.
  - Refunds made directly in the Razorpay Dashboard are picked up from the webhook.
  - COD and bank refunds use the separate "Record a refund made outside Razorpay" form, which sends no money.
- **Database:** `2026_12_15_200000_add_razorpay_payment_tracking` is additive: new nullable columns on `orders`, `payments` and `refunds`, plus the new `payment_webhook_events` table. It has been run locally; no existing data was changed.

### Automated tests (mocked)
- `tests/Feature/RazorpayPaymentTest.php`: **35 tests**, all passing.
  - Every Razorpay call is faked with `Http::fake()`, and `Http::preventStrayRequests()` fails any real request.
  - The fake keys are labelled test fixtures.
  - Covered:
    - configuration: missing, present, mode/key mismatch, test mode in production;
    - order creation: success and failure;
    - verification: valid and invalid signature, amount, currency and Razorpay-order mismatch, wrong token, server capture of an authorized payment;
    - failures and retries: failed payment then retry, customer cancel, cancel refused when already paid, duplicate payment;
    - expiry, including a payment found late;
    - webhooks: invalid signature, captured, failed, order.paid, authorized (not paid alone; paid only after server capture), already-paid protection, malformed payload, duplicate, delayed after browser verification, payment after expiry, amount mismatch, missing secret;
    - refunds: pending → processed with an over-refund blocked, refund failure, access control;
    - COD regression.
- Full suite: **118 tests, 804 assertions, all passing** (83 existing + 35 Razorpay). `npm run build` passes.

### Not verified (needs the client's keys)
- **Real Razorpay Test Mode transactions:** not done (no keys).
  - Field names follow Razorpay's published API, but the real responses, the Checkout pop-up, webhook delivery and refunds have not been exercised.
  - The Test Mode checklist is in `RAZORPAY_SETUP.md` § 6.
- **Live payments:** not done and not authorised.
- **Checked here without creating records:**
  - the payment page's "ready" and "online payment unavailable" states, rendered from an unsaved sample order at 390px, with no overflow and no secrets in the HTML;
  - the admin order page and the payment-page redirect and 404, as read-only renders;
  - the local webhook answering 503 (no secret configured).
- **Not checked in the browser:** placing a real online order, because that would create order records and needs real keys.
- **Needed in production:** the Laravel scheduler cron (`RAZORPAY_SETUP.md` § 5) and HTTPS for webhooks.

---

## Not done / known limitations

- **Online payments:** the Razorpay integration is complete in code but **not verified against the real Razorpay API**. Online payment stays switched off until the client's keys are configured. Payments are never simulated. See Phase 10.
- **Emails:** staff notifications go to the `order_notification_email` setting, which is empty, so none are sent yet. Password-reset and notification emails were not tested against a real mail server.
- **Sample data:** all product prices, shipping fees and the WELCOME10 coupon are samples. Products show a "Sample price" badge. **Do not go live with sample prices.** The Product schema would expose them to search engines once indexing is enabled.
- **Not tested:** real devices (only browser emulation), cross-browser beyond Chromium, screen readers, load and performance under traffic, production hosting.
- **Not included yet:** invoice/GST PDF, shipment tracking with couriers, customer email notifications for order status changes, newsletter, multiple languages.
- `public/build` and `storage/` are git-ignored. Run `npm run build`, `php tools/process-images.php` and `php tools/process-demo-images.php` after cloning (see `README.md`).
- **Demo content must be removed before launch:** replace the 58 stock photos in use with client photos and switch off sample testimonials (see `CLIENT_CONTENT_PENDING.md` § 10).
- `resources/images/demo-original/` holds 33 MB of stock originals (59 photos). Decide before the first commit whether they belong in Git or should be kept outside it.

## Pending from the client

See `CLIENT_CONTENT_PENDING.md`. The main items:
- confirm the phone number (taken from a product label);
- email, full address, maps and opening hours;
- doctor photo, and confirmation of qualifications, YCB level and awards;
- Kailash Maisekar's profile;
- real prices, ingredients and photos for every product;
- real wig catalogue;
- approval of 52 service descriptions;
- approval of the legal pages;
- real testimonials with consent;
- real photos to replace the demo stock photos, Hair Regain first;
- Razorpay Test Mode and Live Mode keys and webhook secrets (see `RAZORPAY_SETUP.md` § 1–2).

## Next phase (when authorised)

1. Enter the client content in the admin panel and replace sample prices.
2. Client review of the medical and legal text.
3. Enter the client's Razorpay **test** keys on a staging copy, run the Test Mode checklist in `RAZORPAY_SETUP.md` § 6, then switch to live keys (§ 8).
4. Set up the mail server and hosting.
5. Commit and push to GitHub, only when asked.
6. Production deployment, only when authorised.
