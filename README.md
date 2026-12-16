# Dr. Maisekar's Arogya Mantra — Website

The website and online shop for **Dr. Maisekar's Arogya Mantra – Multispeciality Clinic**, Hadapsar, Pune.
It covers the clinic (Ayurveda, Panchabhoutik Chikitsa, Panchakarma, Yoga, Skinergy, Hair Regain), an online
shop with cart, checkout and orders, appointment/wig/contact enquiries, a blog, and a staff admin panel.

> Status: local development build. **Not deployed.** See `PROJECT_STATUS.md` for what is done and tested,
> `CLIENT_CONTENT_PENDING.md` for what the client still needs to supply, and `IMAGE_INVENTORY.md` for images.

## Stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel 13, PHP 8.3+ (developed on PHP 8.6) |
| Views | Blade, Tailwind CSS v4, Alpine.js (+ collapse plugin) |
| Icons | Lucide |
| Database | MySQL 8 (Eloquent ORM, migrations, seeders) |
| Build | Vite 8 (`laravel-vite-plugin`, self-hosted Cormorant Garamond + Jost fonts) |

No React, Next.js, Node/Express backend or MongoDB is used. Node is only needed to build CSS/JS assets.

## Local setup

Requirements: PHP 8.3+ with `pdo_mysql`, `gd` (with WebP), `mbstring`, `intl`; Composer 2; MySQL 8; Node 20+.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create the database and a user, then fill `DB_*` in `.env`:

```sql
CREATE DATABASE arogya_mantra CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'arogya'@'localhost' IDENTIFIED BY 'choose-a-strong-password';
GRANT ALL PRIVILEGES ON arogya_mantra.* TO 'arogya'@'localhost';
```

Set the first super admin in `.env` (used only by the seeder):

```dotenv
ADMIN_EMAIL=admin@arogyamantra.test
ADMIN_PASSWORD=choose-a-strong-password
```

Then build everything:

```bash
php artisan storage:link
php tools/process-images.php        # client photos → WebP (originals untouched)
php tools/process-demo-images.php   # temporary demo stock photos → WebP
php artisan migrate --seed
npm run build
php artisan serve
```

- Website: http://127.0.0.1:8000
- Admin panel: http://127.0.0.1:8000/admin/login (sign in with `ADMIN_EMAIL` / `ADMIN_PASSWORD`)

`php tools/process-images.php` copies the client photos from `images/` into `storage/app/public/images/original/`
(copies only — the originals are never changed) and writes resized WebP versions to
`storage/app/public/images/optimized/`. It must be run on every fresh checkout because `storage/` is not committed.

`php tools/process-demo-images.php` converts the temporary stock photos in `resources/images/demo-original/`
(see `DUMMY_IMAGE_INVENTORY.md`) to `storage/app/public/images/demo/`. Run it **before** seeding: the
`DemoImageSeeder` only assigns a demo photo if its file exists, and it never replaces a client photo. If you seeded
first, run `php artisan db:seed --class=DemoImageSeeder` afterwards (it is safe to repeat).

### Demo content switches (turn off before launch)

- **Demo stock photos** are labelled "Representative image" on the site and show a **Demo** badge in the admin panel.
  Replace them by uploading real photos; the dashboard lists where they are still used.
- **Sample testimonials:** Admin → Settings → "Show clearly labelled SAMPLE testimonials". While it is on and no
  genuine testimonial is approved, the homepage shows three placeholders marked as samples. Switch it off before launch.

For development with hot reload run `npm run dev` alongside `php artisan serve`.

### Tests

Feature tests use a separate MySQL database so they never touch development data:

```sql
CREATE DATABASE arogya_mantra_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON arogya_mantra_test.* TO 'arogya'@'localhost';
```

```bash
php artisan test
```

## Credentials and secrets

- All credentials live only in `.env`, which is git-ignored. `.env.example` contains placeholders only.
- The seeded super admin password is whatever you put in `ADMIN_PASSWORD`. Change it after first login.
- **Payments:** only Cash on Delivery is active. Online payment (Razorpay) stays hidden until real
  `RAZORPAY_KEY_ID` / `RAZORPAY_KEY_SECRET` are provided **and** the gateway integration is completed and tested.
  No payment is ever simulated as successful.

## Roles

| Role | Access |
| --- | --- |
| `customer` | Shop, own account, orders and wishlist. No admin access. |
| `editor` | Admin content modules (pages, services, blog, FAQs, gallery, testimonials, banners) and enquiries. |
| `admin` | Everything an editor has, plus shop modules (products, categories, orders, coupons, inventory, customers) and settings. |
| `super_admin` | Everything, including staff user management. |

## Useful commands

```bash
php artisan migrate:fresh --seed   # rebuild the database with sample data (destroys local data)
php artisan optimize:clear         # clear config/route/view caches
php artisan view:cache             # compile all Blade views (quick template check)
php artisan route:list --except-vendor
```

## Project layout (main parts)

```
app/Http/Controllers/          public site, shop, cart, checkout, enquiries, account, auth
app/Http/Controllers/Admin/    admin panel modules
app/Models/                    Eloquent models (catalogue, commerce, enquiries, content)
app/Services/                  CartService, OrderService, Payments/
app/Support/helpers.php        setting(), content(), money(), media_url() …
database/migrations/           schema
database/seeders/              client content, sample catalogue, services, FAQs, blog
resources/views/               Blade templates (layouts, partials, components, pages, shop, account, admin)
resources/css/app.css          Tailwind v4 theme (brand colours, typography, components)
resources/js/app.js            Alpine stores (cart drawer, toasts), wishlist, reveal animations
images/                        untouched client originals (never edited)
public/images/logo/            exact, unmodified copy of the official logo
tools/process-images.php       non-AI image pipeline (crop/resize/WebP)
```

## Deployment

Production deployment has **not** been done and is not authorised yet. When it is, at minimum:
set `APP_ENV=production`, `APP_DEBUG=false`, the real `APP_URL`, real mail settings, run
`composer install --no-dev --optimize-autoloader`, `npm run build`, `php artisan migrate --force`,
`php artisan storage:link`, `php tools/process-images.php`, `php artisan optimize`, and configure HTTPS.
`robots.txt` blocks all crawlers unless `APP_ENV=production`.
