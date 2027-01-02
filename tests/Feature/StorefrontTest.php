<?php

namespace Tests\Feature;

use App\Models\AppointmentEnquiry;
use App\Models\BlogPost;
use App\Models\ContentBlock;
use App\Models\Coupon;
use App\Models\Faq;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WigEnquiry;
use Database\Seeders\AlopeciaAreataSeeder;
use Database\Seeders\BaldnessSeeder;
use Database\Seeders\ClientTextOnlySeeder;
use Database\Seeders\ClinicAddressAndHoursSeeder;
use Database\Seeders\GrammarFixesSeeder;
use Database\Seeders\HairGreyingSeeder;
use Database\Seeders\HairHeaderPhotosSeeder;
use Database\Seeders\MenopausalSupportChangesSeeder;
use Database\Seeders\PanchabhoutikFounderSeeder;
use Database\Seeders\ProgramsAndSecondPhoneSeeder;
use Database\Seeders\RelevantPhotosSeeder;
use Database\Seeders\SkinergyHairRegainDetailsSeeder;
use Database\Seeders\SkinTreatmentDetailsSeeder;
use Database\Seeders\TherapyPhotosSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\Constraints\SeeInOrder;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function product(): Product
    {
        return Product::published()
            ->where('availability', 'in_stock')
            ->whereDoesntHave('variants')
            ->where('stock_quantity', '>=', 5)
            ->orderByDesc('price')
            ->firstOrFail();
    }

    private function checkoutPayload(array $overrides = []): array
    {
        return array_replace_recursive([
            'customer_name' => 'Test Customer',
            'email' => 'test.customer@example.test',
            'phone' => '9876543210',
            'shipping' => [
                'name' => 'Test Customer',
                'phone' => '9876543210',
                'line1' => '12 Test Lane',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'postcode' => '411028',
            ],
            'billing_same' => '1',
            'payment_method' => 'cod',
            'terms' => '1',
        ], $overrides);
    }

    public function test_public_pages_render(): void
    {
        $paths = [
            '/', '/about', '/about/dr-vrushali-maisekar', '/panchabhoutik-chikitsa', '/programs/bride-and-bridegroom', '/programs/womens-health', '/programs/weight-loss', '/contact', '/treatments/panchakarma',
            '/treatments/yoga-therapy', '/skinergy', '/hair-regain', '/hair-regain/hair-wigs', '/shop', '/blog',
            '/gallery', '/reviews', '/contact', '/book-appointment', '/cart', '/login', '/register', '/sitemap.xml', '/robots.txt',
            '/policies/privacy-policy', '/policies/terms-and-conditions', '/policies/shipping-policy', '/policies/refund-policy',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }

        $product = $this->product();
        $this->get('/shop')->assertDontSee('Sample price');
        $this->get('/product/'.$product->slug)->assertOk()
            ->assertSee(money($product->effective_price))
            ->assertDontSee('Sample price');
        $this->get('/this-page-does-not-exist')->assertNotFound();
    }

    public function test_home_hero_is_a_slideshow_of_clinic_sections(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('aria-roledescription="carousel"', false)
            ->assertSeeInOrder(['Ancient Wisdom.', 'Panchakarma.', 'The Soundarya Mantra.', 'Carefree life.', 'Chikitsa.', 'Prepared by Arogya Mantra.'])
            ->assertSee('aria-label="Previous slide"', false)
            ->assertSee('aria-label="Next slide"', false)
            ->assertSee(route('treatments.panchabhoutik'))
            ->assertSee(route('treatments.panchakarma'))
            ->assertSee(route('skinergy.index'))
            ->assertSee(route('hair-regain.index'))
            ->assertSee(route('shop.index'));
    }

    public function test_clinic_address_and_hours_are_filled_in_without_overwriting_staff_edits(): void
    {
        $address = Setting::updateOrCreate(['key' => 'address_line'], ['group' => 'contact', 'label' => 'Clinic address', 'type' => 'textarea', 'value' => ClinicAddressAndHoursSeeder::OLD_ADDRESS]);
        $hours = Setting::updateOrCreate(['key' => 'opening_hours'], ['group' => 'contact', 'label' => 'Opening hours', 'type' => 'textarea', 'value' => '']);
        $this->seed(ClinicAddressAndHoursSeeder::class);
        $this->get(route('contact'))->assertOk()
            ->assertSee('Arogya Mantra Clinic, City Center, 501')
            ->assertSee('Hair-Related Services: 11 AM – 7 PM')
            ->assertSee('Sunday: Doctor closed, hair services open');

        // The earlier text, which said that the whole clinic is closed on Sunday, is corrected.
        $hours->refresh()->update(['value' => ClinicAddressAndHoursSeeder::OLD_OPENING_HOURS]);
        $this->seed(ClinicAddressAndHoursSeeder::class);
        $this->get(route('contact'))->assertSee('Sunday: Doctor closed, hair services open')->assertDontSee('Sunday: Closed');

        $address->refresh()->update(['value' => 'Edited address']);
        $hours->refresh()->update(['value' => 'Edited hours']);
        $this->seed(ClinicAddressAndHoursSeeder::class);
        $this->get(route('contact'))->assertSee('Edited address')->assertSee('Edited hours');
    }

    public function test_panchabhoutik_page_lists_every_part_of_the_programs(): void
    {
        $this->get(route('treatments.panchabhoutik'))->assertOk()->assertSeeInOrder([
            'Conditions treated at Arogya Mantra',
            'Weight Loss Program', 'Gut resetting', 'Dietary management', 'Plan for exercise', 'Body cleansing', 'Detoxification of the mind', 'Stress management',
            'Menopausal Woman Support', 'Menopause support', 'Beauty', 'Gut health', 'Bone health',
            'Bride & Bridegroom Program', 'Skin care treatments', 'Hair care & treatments', 'Weight gain or loss', 'Panchakarma detoxification', 'Cosmetic counselling', 'Yoga & spiritual counselling',
        ])->assertDontSee('month yoga program');
    }

    public function test_menopausal_support_changes_update_saved_text_but_keep_staff_edits(): void
    {
        ContentBlock::updateOrCreate(['key' => 'program.womens-health.name'], ['group' => 'programs', 'label' => "Women's Health Program — name", 'type' => 'text', 'value' => "Women's Health Program"]);
        ContentBlock::updateOrCreate(['key' => 'program.womens-health.badge'], ['group' => 'programs', 'label' => 'Badge', 'type' => 'text', 'value' => '1-month yoga program']);
        ContentBlock::updateOrCreate(['key' => 'program.womens-health.intro'], ['group' => 'programs', 'label' => 'Intro', 'type' => 'textarea', 'value' => 'Edited by staff']);

        $this->seed(MenopausalSupportChangesSeeder::class);

        $this->get(route('programs.show', 'womens-health'))->assertOk()
            ->assertSeeInOrder(['Menopausal Woman Support', 'Edited by staff', 'Menopause support', 'Beauty', 'Gut health', 'Bone health'])
            ->assertDontSee('month yoga program')->assertDontSee("Women's Health Program");
    }

    public function test_main_menu_lists_treatments_and_programs_and_highlights_one_item(): void
    {
        $programs = ['Bride & Bridegroom Program', 'Menopausal Woman Support', 'Weight Loss Program'];
        $pages = [
            route('treatments.panchabhoutik') => 'Panchabhoutik',
            route('treatments.panchakarma') => 'Panchakarma',
            route('treatments.yoga') => 'Treatments',
            route('programs.show', 'weight-loss') => 'Panchabhoutik',
        ];

        foreach ($pages as $url => $highlighted) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match('/aria-label="Main navigation">(.*?)<\/nav>/s', $html, $menu);
            $this->assertThat(['Panchabhoutik', ...$programs, 'Panchakarma', 'Treatments', 'Panchabhoutik Chikitsa', 'Panchakarma', 'Yoga Therapy', ...$programs, 'Skinergy'], new SeeInOrder(html_entity_decode($menu[1], ENT_QUOTES)));
            preg_match_all('/hdr-nav-link is-active"[^>]*>\s*(?:<span>)?(\w+)/', $menu[1], $active);
            $this->assertSame([$highlighted], $active[1], $url);
        }
    }

    public function test_treatment_page_sections_appear_only_when_staff_fill_them_in(): void
    {
        $this->get(route('treatments.panchakarma'))->assertOk()->assertDontSee('What is Panchakarma?')->assertSee('Virechan');
        $this->get(route('treatments.panchabhoutik'))->assertOk()->assertSee('At a glance')
            ->assertSeeInOrder(['How treatment begins', 'Detailed history', 'Prakriti & Naadi assessment', 'Root-cause treatment plan', 'Follow-up', 'Examination of Agni Sanstha', 'the digestive fire'])
            ->assertDontSee('the digestive system');
        $this->get(route('treatments.yoga'))->assertOk()->assertDontSee('What a yoga therapy session includes')->assertDontSee('What is yoga therapy?');

        foreach (['panchakarma.meaning' => 'Text from the doctor', 'panchakarma.stage.1.title' => 'Stage from the doctor'] as $key => $value) {
            ContentBlock::create(['key' => $key, 'group' => 'treatments', 'label' => $key, 'type' => 'textarea', 'value' => $value]);
        }

        $this->get(route('treatments.panchakarma'))->assertOk()
            ->assertSeeInOrder(['What is Panchakarma?', 'Text from the doctor', 'Stage from the doctor']);
    }

    public function test_panchabhoutik_chikitsa_has_its_own_address_and_the_old_one_redirects(): void
    {
        $this->assertSame(url('/panchabhoutik-chikitsa'), route('treatments.panchabhoutik'));
        $this->get('/treatments/panchabhoutik-chikitsa')->assertStatus(301)->assertRedirect('/panchabhoutik-chikitsa');
    }

    public function test_programs_show_staff_edits_and_accept_enquiries(): void
    {
        $this->seed(ProgramsAndSecondPhoneSeeder::class);
        ContentBlock::where('key', 'program.weight-loss.item.1.title')->firstOrFail()->update(['value' => 'Edited gut step']);
        $this->seed(ProgramsAndSecondPhoneSeeder::class);

        $this->get(route('programs.show', 'weight-loss'))->assertOk()->assertSee('Edited gut step')->assertSee('Stress management');
        $this->get('/programs/unknown')->assertNotFound();

        $this->post(route('appointment.store'), [
            'patient_name' => 'Test Client', 'phone' => '9876543210', 'department' => 'programs', 'treatment' => 'Weight Loss Program', 'consent' => '1',
        ])->assertSessionHasNoErrors()->assertRedirect(route('enquiry.thanks', 'appointment'));
        $this->assertDatabaseHas('appointment_enquiries', ['department' => 'programs', 'treatment' => 'Weight Loss Program']);
    }

    public function test_pages_do_not_repeat_a_photo(): void
    {
        $paths = [
            '/', '/about', '/gallery', '/shop', '/treatments/yoga-therapy', '/skinergy', '/skinergy/skin-treatments', '/skinergy/hair-treatments', '/skinergy/facilities', '/treatments/panchakarma', '/panchabhoutik-chikitsa',
            '/hair-regain', '/hair-regain/hair-loss-treatments', '/hair-regain/hair-wigs', '/hair-regain/hair-patches', '/hair-regain/hair-bonding', '/hair-regain/hair-extensions',
        ];

        $servicePaths = Service::where('is_published', true)->whereNotNull('image')->get()
            ->map(fn (Service $service): string => route('services.show', $service, false));
        $this->assertNotEmpty($servicePaths);

        foreach ([...$paths, ...$servicePaths] as $path) {
            $main = str($this->get($path)->assertOk()->getContent())->between('<main', '</main>');
            // The home product slider repeats its cards on purpose, so that it can loop.
            $main = $main->replaceMatches('#data-slider-copy.*?</section>#s', '');
            $photos = $main->matchAll('#<img[^>]*?\ssrc="[^"]*/images/([^"]+?)(?:-sm)?\.webp#');

            $this->assertNotEmpty($photos);
            $this->assertSame([], $photos->duplicates()->values()->all(), "Repeated photos on {$path}");
        }
    }

    public function test_program_pages_list_the_clients_points_and_show_extra_details_only_when_filled_in(): void
    {
        $this->get(route('programs.show', 'weight-loss'))->assertOk()
            ->assertSeeInOrder(['Gut resetting', 'Dietary management', 'Plan for exercise', 'Body cleansing', 'Detoxification of the mind', 'Stress management'])
            ->assertDontSee('How the program works')->assertDontSee('Who this program is for')->assertDontSee('Please note:');

        foreach (['step.1.title' => 'First step', 'item.1.points' => "Point one\n\nPoint two", 'suits' => 'Adults'] as $field => $value) {
            ContentBlock::create(['key' => "program.weight-loss.{$field}", 'group' => 'programs', 'label' => $field, 'type' => 'textarea', 'value' => $value]);
        }

        $this->get(route('programs.show', 'weight-loss'))->assertOk()
            ->assertSeeInOrder(['Point one', 'Point two', 'How the program works', 'First step', 'Who this program is for', 'Adults'])
            ->assertDontSee('Please note:');
    }

    public function test_both_clinic_phone_numbers_are_shown_and_an_empty_second_number_is_skipped(): void
    {
        $this->seed(ProgramsAndSecondPhoneSeeder::class);
        $this->get(route('contact'))->assertOk()->assertSee('tel:+919545453720', false)->assertSee('tel:+917030913715', false);

        Setting::where('key', 'phone_alt')->firstOrFail()->update(['value' => '']);
        $this->get(route('contact'))->assertOk()->assertSee('tel:+919545453720', false)->assertDontSee('tel:+917030913715', false);
    }

    public function test_internal_client_notes_are_not_shown_to_visitors(): void
    {
        ContentBlock::updateOrCreate(['key' => 'about.founders.kailash'], ['group' => 'about', 'label' => 'Kailash', 'type' => 'textarea', 'value' => 'Co-founder of Arogya Mantra. (Profile to be provided by the client.)']);
        ContentBlock::updateOrCreate(['key' => 'doctor.awards'], ['group' => 'doctor', 'label' => 'Awards', 'type' => 'textarea', 'value' => 'She has received various awards. (Award names to be provided by the client.)']);

        $this->get(route('about'))->assertOk()->assertDontSee('to be provided')->assertSee('built together with Dr. Vrushali Maisekar');
        $this->get(route('about.doctor'))->assertOk()->assertDontSee('to be provided')->assertSee('She has received various awards.');
    }

    public function test_skinergy_pages_show_the_clinics_own_treatment_steps(): void
    {
        $this->seed(SkinergyHairRegainDetailsSeeder::class);

        $this->assertSame(1, Faq::where('question', 'How do I book a Skinergy appointment?')->count());
        $this->get(route('skinergy.page', 'skin-treatments'))->assertOk()
            ->assertSeeInOrder(['How Skinergy treatment works', 'Detailed history', 'Skin analysis', 'Precise diagnosis', 'Treatment plan']);
        $this->get(route('services.show', 'prp'))->assertOk()->assertSee('Precise diagnosis');
        $this->get(route('services.show', 'hair-bonding'))->assertOk()->assertSeeInOrder(['Counselling', 'Trial', 'Treatment with advanced technology']);
    }

    public function test_client_text_clean_up_removes_researched_content_and_keeps_client_text_and_later_staff_edits(): void
    {
        $before = now()->parse(ClientTextOnlySeeder::CUTOFF)->subDay();
        $after = now()->parse(ClientTextOnlySeeder::CUTOFF)->addDay();

        $this->travelTo($before);
        Service::where('slug', 'prp')->firstOrFail()->update(['description' => 'Researched text', 'helpful_for' => 'Researched point']);
        ContentBlock::create(['key' => 'yoga.guide.heading', 'group' => 'treatments', 'label' => 'Guide', 'type' => 'text', 'value' => 'Researched heading']);
        $researched = Faq::create(['section' => Service::where('slug', 'prp')->firstOrFail()->faqSection(), 'question' => 'Researched question?', 'answer' => 'Researched answer']);

        $this->travelTo($after);
        Service::where('slug', 'gfc')->firstOrFail()->update(['description' => 'Written by the doctor']);
        $added = Faq::create(['section' => Service::where('slug', 'gfc')->firstOrFail()->faqSection(), 'question' => 'Question from the doctor?', 'answer' => 'Answer from the doctor']);

        $this->seed(ClientTextOnlySeeder::class);

        $this->get(route('services.show', 'prp'))->assertOk()->assertDontSee('Researched')->assertSee('Skinergy Clinic');
        $this->get(route('treatments.yoga'))->assertOk()->assertDontSee('Researched heading');
        $this->assertFalse($researched->fresh()->is_published);
        $this->assertTrue($added->fresh()->is_published);
        $this->get(route('services.show', 'gfc'))->assertOk()->assertSee('Written by the doctor')->assertSee('Answer from the doctor');
        $this->get(route('hair-regain.index'))->assertOk()->assertSee('How long does a wig last?');
    }

    public function test_hero_slides_and_clinic_photos_follow_admin_website_content(): void
    {
        ContentBlock::where('key', 'home.slide4.title_2')->firstOrFail()->update(['value' => 'Confidence restored.']);
        ContentBlock::where('key', 'about.inside.1.caption')->firstOrFail()->update(['value' => 'Our front desk']);

        $this->get('/')->assertOk()->assertSeeInOrder(['Natural look.', 'Confidence restored.', 'Prepared by Arogya Mantra.']);

        $this->get(route('about'))->assertOk()
            ->assertSeeInOrder(['Our front desk', 'Reception', 'Waiting area']);
    }

    public function test_gallery_shows_the_clinics_own_photos_and_no_stock_photos(): void
    {
        $this->get(route('gallery'))->assertOk()
            ->assertSee('clinic-entrance.webp')->assertSee('clinic-hair-regain-station.webp')->assertDontSee('images/demo/', false);
    }

    public function test_treatment_pages_show_client_text_and_quick_links_only_for_long_descriptions(): void
    {
        $this->get(route('services.show', 'vaman'))->assertOk()
            ->assertSeeInOrder(['Vaman is a cleansing process', 'Helpful in', 'Asthma'])->assertDontSee('On this page');
        $this->get(route('services.show', 'hifu'))->assertOk()->assertDontSee('Helpful in');

        Service::where('slug', 'vaman')->firstOrFail()->update(['description' => "Intro\n\n## What it is\nText\n\n## How it is done\nText\n\n## Aftercare\nText"]);

        $this->get(route('services.show', 'vaman'))->assertOk()->assertSee('On this page')
            ->assertSee('href="#how-it-is-done"', false)->assertSee('<h3 id="how-it-is-done">', false);

        foreach (Service::where('is_published', true)->get() as $service) {
            $this->get(route('services.show', $service))->assertOk();
        }
    }

    public function test_hair_regain_sub_pages_show_only_their_own_services(): void
    {
        $this->get('/hair-regain/hair-bonding')->assertOk()
            ->assertSee(route('services.show', 'hair-bonding'), false)
            ->assertSee(route('services.show', 'hair-clipping'), false)
            ->assertDontSee(route('services.show', 'wigs-for-cancer-patients'), false);

        $this->get('/hair-regain/hair-wigs')->assertOk()
            ->assertSee(route('services.show', 'wigs-for-cancer-patients'), false)
            ->assertDontSee(route('services.show', 'hair-bonding'), false);

        foreach (['hair-loss-treatments', 'hair-patches', 'hair-extensions'] as $page) {
            $this->get('/hair-regain/'.$page)->assertOk();
        }
        foreach (['skin-treatments', 'hair-treatments', 'facilities'] as $page) {
            $this->get('/skinergy/'.$page)->assertOk();
        }
    }

    public function test_treatment_and_product_pages_highlight_the_menu_item_they_belong_to(): void
    {
        $expected = [
            'panchabhoutik' => 'Panchabhoutik Chikitsa', 'panchakarma' => 'Panchakarma', 'yoga' => 'Treatments',
            'skin' => 'Skinergy', 'skin-hair' => 'Skinergy', 'facility' => 'Skinergy',
            'hair-regain-concern' => 'Hair Regain', 'hair-regain-service' => 'Hair Regain', 'hair-regain-product' => 'Hair Regain',
        ];
        foreach (Service::where('is_published', true)->get() as $service) {
            $this->assertSame([$expected[$service->section]], $this->highlightedMenuItems(route('services.show', $service)), $service->slug);
        }

        $this->assertSame(['Shop'], $this->highlightedMenuItems(route('shop.product', Product::published()->firstOrFail())));
        $this->assertSame(['Home'], $this->highlightedMenuItems(route('home')));
        $this->assertSame([], $this->highlightedMenuItems(route('login')));
    }

    /** @return list<string> */
    private function highlightedMenuItems(string $url): array
    {
        preg_match_all('/<a [^>]*class="nav-link hdr-nav-link is-active"[^>]*>(.*?)<\/a>/s', $this->get($url)->assertOk()->getContent(), $links);

        return array_map(fn (string $link): string => trim(strip_tags($link)), $links[1]);
    }

    public function test_logo_variants_follow_the_background(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        // Header: both official variants share one box; CSS shows the one matching the surface.
        $header = substr($html, strpos($html, '<header'), strpos($html, '</header>') - strpos($html, '<header'));
        $this->assertStringContainsString('arogya-mantra-logo-burgundy-480.png', $header);
        $this->assertStringContainsString('arogya-mantra-logo-white-480.png', $header);

        // Dark burgundy footer → white logo only, with no light backing plate.
        $footer = substr($html, strpos($html, '<footer'));
        $this->assertStringContainsString('arogya-mantra-logo-white-480.png', $footer);
        $this->assertStringNotContainsString('arogya-mantra-logo-burgundy', $footer);
        $this->assertStringNotContainsString('bg-ivory p-4', $footer);

        foreach (['burgundy', 'white'] as $variant) {
            $this->assertFileExists(public_path("images/logo/arogya-mantra-logo-$variant.png"));
            $this->assertFileExists(public_path("images/logo/arogya-mantra-logo-$variant-480.png"));
        }
    }

    public function test_page_titles_are_escaped_exactly_once(): void
    {
        $this->get('/skinergy')
            ->assertSee('<title>Skinergy — Skin &amp; Hair Clinic', false)
            ->assertDontSee('&amp;amp;', false);
    }

    public function test_draft_products_are_not_visible(): void
    {
        $product = $this->product();
        $product->update(['status' => 'draft']);

        $this->get('/product/'.$product->slug)->assertNotFound();
    }

    public function test_robots_blocks_crawlers_outside_production(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
    }

    public function test_guest_can_checkout_with_cash_on_delivery(): void
    {
        $product = $this->product();
        $stockBefore = $product->stock_quantity;

        $this->postJson('/cart/add', ['product_id' => $product->id, 'quantity' => 2])->assertOk();

        $response = $this->post('/checkout', $this->checkoutPayload());

        $order = Order::latest('id')->firstOrFail();
        $response->assertRedirect();
        $this->assertSame('pending', $order->status);
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('cod', $order->payment_method);
        $this->assertSame(2, (int) $order->items()->sum('quantity'));
        $this->assertSame('pending', $order->payments()->firstOrFail()->status);
        $this->assertSame($stockBefore - 2, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $product->id, 'change' => -2, 'reference' => $order->order_number]);

        // The cart is emptied after the order is placed.
        $this->getJson('/cart/data')->assertJsonPath('totals.count', 0);
    }

    public function test_checkout_explains_when_online_payment_is_unavailable(): void
    {
        config(['payments.razorpay.key_id' => null, 'payments.razorpay.key_secret' => null]);
        $this->postJson('/cart/add', ['product_id' => $this->product()->id])->assertOk();

        $this->get('/checkout')->assertOk()
            ->assertSee('is not available at the moment — please choose Cash on Delivery.', false)
            ->assertDontSee('@if', false)
            ->assertDontSee('@endif', false);
    }

    public function test_order_confirmation_requires_owner_or_token(): void
    {
        $this->postJson('/cart/add', ['product_id' => $this->product()->id])->assertOk();
        $this->post('/checkout', $this->checkoutPayload());
        $order = Order::latest('id')->firstOrFail();

        $this->get("/order/{$order->order_number}/confirmation?token={$order->access_token}")->assertOk();

        $this->flushSession();
        $status = $this->get("/order/{$order->order_number}/confirmation")->status();
        $this->assertContains($status, [403, 404]);
    }

    public function test_checkout_requires_terms_and_valid_pin(): void
    {
        $this->postJson('/cart/add', ['product_id' => $this->product()->id])->assertOk();

        $this->post('/checkout', $this->checkoutPayload(['terms' => null]))->assertSessionHasErrors('terms');
        $this->post('/checkout', $this->checkoutPayload(['shipping' => ['postcode' => '12AB']]))->assertSessionHasErrors('shipping.postcode');
        $this->assertSame(0, Order::count());
    }

    public function test_online_payment_is_refused_without_gateway_credentials(): void
    {
        config(['payments.razorpay.key_id' => null, 'payments.razorpay.key_secret' => null]);
        $this->postJson('/cart/add', ['product_id' => $this->product()->id])->assertOk();

        $this->post('/checkout', $this->checkoutPayload(['payment_method' => 'online']))->assertSessionHasErrors();
        $this->assertSame(0, Order::where('payment_status', 'paid')->count());
        $this->assertSame(0, Order::count());
    }

    public function test_coupon_minimum_and_discount(): void
    {
        $coupon = Coupon::where('code', 'WELCOME10')->firstOrFail();
        $product = $this->product();
        $quantity = (int) ceil(((float) $coupon->min_subtotal + 1) / (float) $product->effective_price);

        $this->postJson('/cart/add', ['product_id' => $product->id, 'quantity' => 1]);
        if ((float) $product->effective_price < (float) $coupon->min_subtotal) {
            $this->postJson('/cart/coupon', ['coupon' => 'WELCOME10'])->assertStatus(422);
        }

        $this->postJson('/cart/add', ['product_id' => $product->id, 'quantity' => max(1, $quantity)]);
        $this->postJson('/cart/coupon', ['coupon' => 'WELCOME10'])->assertOk()->assertJsonPath('cart.totals.coupon_code', 'WELCOME10');
    }

    public function test_customer_can_cancel_order_and_stock_and_coupon_are_restored(): void
    {
        $user = User::factory()->create();
        $product = $this->product();
        $stockBefore = $product->stock_quantity;
        $coupon = Coupon::where('code', 'WELCOME10')->firstOrFail();
        $quantity = (int) ceil(((float) $coupon->min_subtotal + 1) / (float) $product->effective_price);

        $this->actingAs($user);
        $this->postJson('/cart/add', ['product_id' => $product->id, 'quantity' => $quantity])->assertOk();
        $this->postJson('/cart/coupon', ['coupon' => 'WELCOME10'])->assertOk();
        $this->post('/checkout', $this->checkoutPayload());

        $order = Order::latest('id')->firstOrFail();
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame('WELCOME10', $order->coupon_code);
        $this->assertSame(1, (int) $coupon->fresh()->used_count);

        $this->post("/account/orders/{$order->order_number}/cancel")->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($stockBefore, $product->fresh()->stock_quantity);
        $this->assertSame(0, (int) $coupon->fresh()->used_count);
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner);
        $this->postJson('/cart/add', ['product_id' => $this->product()->id])->assertOk();
        $this->post('/checkout', $this->checkoutPayload());
        $order = Order::latest('id')->firstOrFail();

        $this->actingAs(User::factory()->create());
        $status = $this->get("/account/orders/{$order->order_number}")->status();
        $this->assertContains($status, [403, 404]);
    }

    public function test_wishlist_toggle_uses_product_slug(): void
    {
        $user = User::factory()->create();
        $product = $this->product();

        $this->actingAs($user)->postJson("/account/wishlist/{$product->slug}")
            ->assertOk()->assertJsonPath('in_wishlist', true);
        $this->actingAs($user)->postJson("/account/wishlist/{$product->slug}")
            ->assertOk()->assertJsonPath('in_wishlist', false);
    }

    public function test_appointment_enquiry_is_stored_as_new_and_never_confirmed(): void
    {
        $this->post('/book-appointment', [
            'patient_name' => 'Test Patient',
            'phone' => '9876543210',
            'department' => 'panchakarma',
            'preferred_date' => now()->addDays(3)->toDateString(),
            'consent' => '1',
        ])->assertRedirect(route('enquiry.thanks', 'appointment'));

        $enquiry = AppointmentEnquiry::firstOrFail();
        $this->assertSame('new', $enquiry->status);
        $this->assertMatchesRegularExpression('/^APT-\d{4}-[A-Z0-9]{5}$/', $enquiry->reference);
        $this->get(route('enquiry.thanks', 'appointment'))->assertOk()->assertSee($enquiry->reference)->assertSee('not a confirmed appointment');
    }

    public function test_enquiry_requires_consent_and_blocks_honeypot(): void
    {
        $base = ['name' => 'Test Client', 'phone' => '9876543210', 'consent' => '1'];

        $this->post('/wig-enquiry', array_merge($base, ['consent' => null]))->assertSessionHasErrors('consent');
        $this->post('/wig-enquiry', array_merge($base, ['website' => 'http://spam.example']))->assertStatus(422);
        $this->assertSame(0, WigEnquiry::count());

        $this->post('/wig-enquiry', $base)->assertRedirect(route('enquiry.thanks', 'wig'));
        $this->assertSame('new', WigEnquiry::firstOrFail()->status);
    }

    public function test_admin_area_is_protected(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_grammar_fixes_change_only_the_known_old_wording(): void
    {
        $oldWording = ContentBlock::where('key', 'panchabhoutik.agni')->firstOrFail();
        $oldWording->update(['value' => 'It keeps the health of our body. Hence treating Agni comes first.']);
        $staffWording = ContentBlock::where('key', 'home.intro.body')->firstOrFail();
        $staffWording->update(['value' => 'Text written by the clinic staff.']);

        $this->seed(GrammarFixesSeeder::class);
        $this->seed(GrammarFixesSeeder::class);

        $this->assertSame('It keeps the health of the body. Hence, treating Agni comes first.', $oldWording->fresh()->value);
        $this->assertSame('Text written by the clinic staff.', $staffWording->fresh()->value);
    }

    public function test_hidden_sample_wigs_and_blog_posts_leave_no_trace_and_return_when_published(): void
    {
        $wig = Product::where('slug', 'mens-hair-wig-natural-look')->firstOrFail();
        $post = BlogPost::firstOrFail();
        $wigShop = route('shop.collection', 'wigs-patches');

        $this->get(route('shop.product', $wig))->assertNotFound();
        $this->get(route('blog.show', $post))->assertNotFound();
        foreach (['/', '/shop', '/hair-regain', '/hair-regain/hair-loss-treatments', '/sitemap.xml'] as $path) {
            $this->get($path)->assertOk()->assertDontSee($wigShop, false)->assertDontSee($wig->name)
                ->assertDontSee(route('blog.index'), false)->assertDontSee('Styles we can show you');
        }
        $this->get('/hair-regain/hair-loss-treatments')->assertSee('Hair care products');
        $this->get('/hair-regain/hair-wigs')->assertOk()->assertSee('Wigs for Cancer Patients');

        $wig->update(['status' => 'published']);
        $post->update(['status' => 'published']);
        $this->get('/shop')->assertSee($wigShop, false)->assertSee(route('blog.index'), false);
    }

    public function test_panchabhoutik_page_shows_the_founder_video_and_the_first_consultation_answer(): void
    {
        $page = route('treatments.panchabhoutik');
        $this->get($page)->assertOk()
            ->assertSeeInOrder(['The Five Elements', 'Late Shri Atmaram Vaman Datar Shastri', 'videos/datar-shastri-tribute.mp4', 'Agni &amp; Digestion', 'How is it different from other Ayurvedic treatment?', PanchabhoutikFounderSeeder::QUESTION, 'explained to you. Udar Parikshan is the speciality', 'What is Udar Parikshan?', 'What should I bring with me?', 'Can I take it along with my other medicines?'], false);

        // Running it again keeps staff edits and does not repeat the added sentences.
        ContentBlock::where('key', 'panchabhoutik.founder.text')->firstOrFail()->update(['value' => 'Edited by staff']);
        $this->seed(PanchabhoutikFounderSeeder::class);
        $this->get($page)->assertSee('Edited by staff');
        $this->assertSame(1, substr_count(Faq::where('section', 'panchabhoutik')->where('question', PanchabhoutikFounderSeeder::QUESTION)->sole()->answer, 'Udar Parikshan'));

        ContentBlock::where('key', 'panchabhoutik.founder.name')->firstOrFail()->update(['value' => '']);
        $this->get($page)->assertOk()->assertDontSee('datar-shastri-tribute.mp4');
    }

    public function test_nasya_and_rakta_mokshan_show_the_photos_the_client_chose(): void
    {
        foreach (TherapyPhotosSeeder::PHOTOS as $slug => $path) {
            $this->get(route('services.show', $slug))->assertOk()->assertSee($path);

            // A photo that staff uploaded later is kept.
            $service = Service::where('slug', $slug)->sole();
            $service->update(['image' => 'images/uploads/staff-photo.webp']);
            $this->seed(TherapyPhotosSeeder::class);
            $this->assertSame('images/uploads/staff-photo.webp', $service->fresh()->image);
        }
    }

    public function test_treatments_and_programs_show_photos_that_match_their_topic_and_keep_staff_uploads(): void
    {
        foreach (RelevantPhotosSeeder::SERVICES as $slug => [, $photo]) {
            $this->assertSame("images/{$photo}.webp", Service::where('slug', $slug)->sole()->image, $slug);
        }
        foreach (RelevantPhotosSeeder::CONTENT as $key => [, $photo]) {
            $this->assertSame("images/{$photo}.webp", content($key), $key);
        }

        $service = Service::where('slug', 'skin-rejuvenation')->sole();
        $service->update(['image' => 'images/uploads/staff-photo.webp']);
        $this->seed(RelevantPhotosSeeder::class);
        $this->assertSame('images/uploads/staff-photo.webp', $service->fresh()->image);
    }

    public function test_skin_treatment_pages_list_the_clinics_treatments_and_keep_staff_edits(): void
    {
        foreach (Service::where('section', 'skin')->get() as $service) {
            $this->get(route('services.show', $service))->assertOk()->assertSeeInOrder(['<h3 id="reasons-for-', '<h3 id="prevention"'], false);
        }
        $this->get(route('services.show', 'acne-treatment'))->assertOk()->assertSeeInOrder([
            'Ayurvedic treatments', 'Bloodletting', 'Leech therapy', 'Oral medicine', 'Lepa therapy',
            'Modern treatments', 'Chemical peels', 'Lasers', 'Subcision for scars', 'TCA CROSS', 'MNRF for scars',
        ]);
        $this->get(route('services.show', 'scar-treatment'))->assertOk()->assertSeeInOrder([
            'Lepa treatment', 'Chemical peels', 'Subcision', 'CO2 laser', 'MNRF', 'TCA CROSS', 'PRP', 'Vampire facial', 'GFC', 'Exosomes', 'A treatment plan is prepared at the consultation with realistic expectations.',
        ]);
        $this->get(route('services.show', 'skin-ageing'))->assertOk()->assertSeeInOrder([
            'Reasons for skin ageing', 'Prevention', 'Treatments offered', 'Anti-ageing facials', 'Peels', 'Vampire facials', 'HIFU', 'Natural fillers', 'Face yoga', 'Lifestyle modifications', 'Dietary changes',
        ]);

        $service = Service::where('slug', 'acne-treatment')->sole();
        $service->update(['description' => 'Edited by staff.']);
        $this->seed(SkinTreatmentDetailsSeeder::class);
        $this->assertSame('Edited by staff.', $service->fresh()->description);
    }

    public function test_mole_removal_page_keeps_its_photo_and_shows_the_clinics_own_patient(): void
    {
        $this->get(route('services.show', 'mole-skin-tag-wart-removal'))->assertOk()
            ->assertSeeInOrder(['optimized/mole-skin-tag-wart-removal', 'Before and after', 'skin-care-side-before.webp', 'skin-care-side-after.webp', 'skin-care-front-before.webp', 'skin-care-front-after.webp']);
        $this->get(route('services.show', 'acne-treatment'))->assertDontSee('skin-care-side-before.webp');
    }

    public function test_reviews_page_shows_only_approved_genuine_reviews_in_full(): void
    {
        Testimonial::query()->delete();
        $this->get(route('reviews'))->assertOk()->assertSee('Patient and client stories will be shared here');

        $longReview = str_repeat('Clear and careful explanation. ', 40).'Last words.';
        Testimonial::create(['name' => 'Genuine Patient', 'content' => $longReview, 'is_approved' => true, 'is_sample' => false, 'sort_order' => 1]);
        Testimonial::create(['name' => 'Waiting Patient', 'content' => 'Not approved yet.', 'is_approved' => false, 'is_sample' => false, 'sort_order' => 2]);
        Testimonial::create(['name' => 'Sample Person', 'content' => 'Sample text.', 'is_approved' => true, 'is_sample' => true, 'sort_order' => 3]);

        $this->get(route('reviews'))->assertOk()->assertSee('Genuine Patient')->assertSee('Last words.')
            ->assertDontSee('Read more')->assertDontSee('Waiting Patient')->assertDontSee('Sample Person');
        $this->get('/')->assertSee('Genuine Patient')->assertSee(route('reviews'));
        $this->get(route('sitemap'))->assertSee(route('reviews'));
    }

    public function test_skinergy_hair_treatments_show_hair_analysis_as_a_step(): void
    {
        foreach ([route('skinergy.page', 'hair-treatments'), route('services.show', 'alopecia-areata-skin-hair'), route('services.show', 'hair-fall')] as $page) {
            $this->get($page)->assertOk()->assertSeeInOrder(['Detailed history', 'Hair analysis', 'A hair analysis is done.', 'Precise diagnosis', 'Treatment plan'])
                ->assertDontSee('>Skin analysis<', false);
        }
        $this->get(route('services.show', 'acne-treatment'))->assertSee('Skin analysis')->assertDontSee('Hair analysis');
        $this->get(route('skinergy.page', 'hair-treatments'))->assertSee('a hair analysis and a diagnosis')->assertDontSee('skin analysis');
        $this->get(route('skinergy.page', 'skin-treatments'))->assertSee('a skin analysis and a diagnosis');
    }

    public function test_alopecia_pages_explain_indralupta_and_keep_staff_edits(): void
    {
        foreach (['alopecia-areata-skin-hair', 'alopecia-areata-hair-regain-concern'] as $slug) {
            $this->get(route('services.show', $slug))->assertOk()->assertSeeInOrder(['optimized/alopecia-areata', 'Indralupta in Ayurveda', 'Reasons for alopecia areata']);
        }
        $this->get(route('services.show', 'alopecia-areata-hair-regain-concern'))->assertSee('advised on wig fitting');

        $service = Service::where('slug', 'alopecia-areata-skin-hair')->sole();
        $service->update(['description' => 'Edited by staff.', 'image' => 'images/uploads/staff.webp']);
        $this->seed(AlopeciaAreataSeeder::class);
        $this->assertSame(['Edited by staff.', 'images/uploads/staff.webp'], [$service->fresh()->description, $service->fresh()->image]);
    }

    public function test_hair_greying_page_explains_palitya_and_the_reasons(): void
    {
        $this->get(route('services.show', 'hair-greying'))->assertOk()
            ->assertSeeInOrder(['Hair greying in Ayurveda', 'Palitya', 'Reasons for hair greying', 'Family history:', 'Relevant changes in lifestyle'])
            ->assertDontSee('Hair Greying is one of the treatments offered');

        $service = Service::where('slug', 'hair-greying')->sole();
        $service->update(['description' => 'Edited by staff.']);
        $this->seed(HairGreyingSeeder::class);
        $this->assertSame('Edited by staff.', $service->fresh()->description);
    }

    public function test_baldness_page_shows_the_grading_chart_and_treatment_by_grade(): void
    {
        $page = route('services.show', 'baldness');
        $this->get($page)->assertOk()->assertSeeInOrder([
            'hero-media', 'optimized/norwood-scale', 'optimized/male-pattern-hair-loss', 'Grades of male pattern hair loss', 'Grade 1:', 'Grade 7:',
            'Treatment according to the grade', 'Grades 2 and 3:', 'Grades 6 and 7:',
        ]);
        $this->get(route('services.show', 'hair-fall'))->assertOk()->assertSee('hero-media')->assertDontSee('optimized/norwood-scale');

        ContentBlock::where('key', 'service.baldness.header_photo')->sole()->update(['value' => '']);
        $this->get($page)->assertOk()->assertSee('hero-media')->assertDontSee('optimized/norwood-scale');

        $service = Service::where('slug', 'baldness')->sole();
        $service->update(['description' => 'Edited by staff.', 'image' => 'images/uploads/staff.webp']);
        $this->seed(BaldnessSeeder::class);
        $this->assertSame(['Edited by staff.', 'images/uploads/staff.webp'], [$service->fresh()->description, $service->fresh()->image]);
    }

    public function test_acne_page_shows_the_other_clinics_photo_only_with_its_caption(): void
    {
        $page = route('services.show', 'acne-treatment');
        $this->get($page)->assertOk()->assertSeeInOrder(['acne-before-after-phi-clinic.webp', 'Photo: Phi Clinic. The person shown is not a patient of Arogya Mantra.']);
        $this->get(route('skinergy.index'))->assertDontSee('acne-before-after-phi-clinic');

        ContentBlock::where('key', 'service.acne-treatment.photo_caption')->sole()->update(['value' => '']);
        $this->get($page)->assertOk()->assertDontSee('acne-before-after-phi-clinic')->assertSee('images/optimized/acne-treatment');
    }

    public function test_skinergy_page_shows_before_and_after_photos_and_hides_an_incomplete_pair(): void
    {
        $page = route('skinergy.index');
        $photos = fn (string $view): array => ["skin-care-{$view}-before.webp", "skin-care-{$view}-after.webp"];
        $this->get($page)->assertOk()->assertSeeInOrder(['Skin Treatments', 'Before and after', ...$photos('side'), ...$photos('front'), 'Hair Treatments']);

        ContentBlock::where('key', 'skinergy.before_after.side.after')->sole()->update(['value' => '']);
        $this->get($page)->assertSee('Before and after')->assertDontSee('skin-care-side-before.webp')->assertSee('skin-care-front-after.webp');

        ContentBlock::where('key', 'skinergy.before_after.front.before')->sole()->update(['value' => '']);
        $this->get($page)->assertOk()->assertDontSee('Before and after')->assertDontSee('skin-care-front-after.webp');
    }

    public function test_weight_loss_page_labels_before_and_after_only_when_both_photos_exist(): void
    {
        $page = route('programs.show', 'weight-loss');
        $this->get($page)->assertOk()->assertSee('Our patient')->assertSee('weight-loss-patient.webp')->assertDontSee('Before and after');

        ContentBlock::where('key', 'program.weight-loss.before_after.full.before')->sole()->update(['value' => 'images/uploads/older-photo.webp']);
        $this->get($page)->assertSeeInOrder(['Before and after', 'older-photo.webp', 'weight-loss-patient.webp'])->assertDontSee('Our patient');

        $this->get(route('programs.show', 'womens-health'))->assertOk()->assertDontSee('Our patient')->assertDontSee('Before and after');
    }

    public function test_hair_treatment_pages_show_their_own_header_photo_and_keep_a_photo_changed_by_staff(): void
    {
        foreach (HairHeaderPhotosSeeder::PHOTOS as $key => [, , $photo]) {
            $slug = explode('.', $key)[1];
            $url = str_starts_with($key, 'service.') ? route('services.show', $slug) : route('skinergy.page', 'hair-treatments');
            $this->get($url)->assertOk()->assertSee("images/{$photo}.webp")->assertDontSee('hair-wig-collection');

            if (str_starts_with($key, 'service.')) {
                $this->assertNotSame("images/{$photo}.webp", Service::where('slug', $slug)->sole()->image, $slug);
            }
        }

        foreach ([route('home'), route('hair-regain.index')] as $url) {
            $this->get($url)->assertOk()->assertSee('images/demo/hair-salon-styling.webp')->assertDontSee('hair-wig-collection');
        }

        foreach (['service.hair-loss.background_photo', 'hair_regain.hero_image'] as $key) {
            $block = ContentBlock::where('key', $key)->sole();
            $block->update(['value' => 'images/uploads/staff-photo.webp']);
            $this->seed(HairHeaderPhotosSeeder::class);
            $this->assertSame('images/uploads/staff-photo.webp', $block->fresh()->value, $key);
        }
    }

    public function test_skinergy_hair_treatments_share_one_header_photo(): void
    {
        foreach (HairHeaderPhotosSeeder::OLD_SKINERGY_PHOTOS as $key => $photo) {
            ContentBlock::create(['key' => $key, 'group' => 'skinergy', 'label' => $key, 'type' => 'image', 'value' => $photo]);
        }
        ContentBlock::where('key', 'service.hair-fall.background_photo')->sole()->update(['value' => 'images/uploads/staff-photo.webp']);
        ContentBlock::where('key', 'skinergy.hair_treatments.hero_image')->sole()->update(['value' => 'images/optimized/header-scalp-check.webp']);
        $this->seed(HairHeaderPhotosSeeder::class);

        $this->assertSame(['service.hair-fall.background_photo'], ContentBlock::whereIn('key', array_keys(HairHeaderPhotosSeeder::OLD_SKINERGY_PHOTOS))->pluck('key')->all());
        $this->get(route('services.show', 'hair-fall'))->assertOk()->assertSee('images/uploads/staff-photo.webp');
        ContentBlock::where('key', 'service.hair-fall.background_photo')->sole()->delete();

        foreach (Service::section('skin-hair')->get() as $service) {
            $this->get(route('services.show', $service))->assertOk()->assertSeeInOrder(['hero-media', 'images/optimized/header-hair-treatment.webp', $service->name], false);
        }
    }
}
