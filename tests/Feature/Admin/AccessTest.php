<?php

namespace Tests\Feature\Admin;

use App\Models\AppointmentEnquiry;
use App\Models\Banner;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\ContactEnquiry;
use App\Models\ContentBlock;
use App\Models\Coupon;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\WigEnquiry;
use Database\Seeders\EditableSlidesAndPhotosSeeder;

class AccessTest extends AdminTestCase
{
    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/products')->assertRedirect(route('admin.login'));
    }

    public function test_login_page_renders(): void
    {
        // Light login page → official burgundy logo
        $this->get(route('admin.login'))->assertOk()->assertSee('Sign in')
            ->assertSee('arogya-mantra-logo-burgundy-480.png', false)
            ->assertDontSee('arogya-mantra-logo-white', false);
    }

    public function test_staff_can_log_in_and_customer_cannot(): void
    {
        $admin = $this->staff('admin', ['password' => 'secret123']);
        $this->post(route('admin.login'), ['email' => $admin->email, 'password' => 'secret123'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        auth()->logout();
        $customer = $this->customer();
        $this->post(route('admin.login'), ['email' => $customer->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_customer_gets_403(): void
    {
        $this->actingAs($this->customer())->get('/admin')->assertForbidden();
    }

    public function test_super_admin_sees_dashboard(): void
    {
        $this->product(['is_sample' => true]);
        $this->actingAs($this->staff())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Recent orders')
            ->assertSee('Sample content still present')
            ->assertSee('Admin Users');
    }

    public function test_editor_is_blocked_from_shop_but_can_edit_content(): void
    {
        $editor = $this->staff('editor');
        $this->actingAs($editor)->get(route('admin.products.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->seed(EditableSlidesAndPhotosSeeder::class);
        $this->actingAs($editor)->get(route('admin.content.index'))->assertOk()
            ->assertSee('Hero slide 6 (Shop) — background photograph')
            ->assertSee('Inside the clinic — photo 8 caption');
        $this->actingAs($editor)->get(route('admin.dashboard'))->assertOk()->assertDontSee('Recent orders')->assertDontSee('>Products<', false);
    }

    public function test_admin_cannot_manage_admin_users(): void
    {
        $this->actingAs($this->staff('admin'))->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_inactive_staff_is_blocked(): void
    {
        $user = $this->staff('super_admin');
        $user->forceFill(['is_active' => false])->save();
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_pagination_links_render(): void
    {
        foreach (range(1, 21) as $i) {
            Coupon::create(['code' => 'CODE'.$i, 'type' => 'fixed', 'value' => 10, 'is_active' => true]);
        }
        $this->actingAs($this->staff())->get(route('admin.coupons.index'))->assertOk()->assertSee('page=2', false);
    }

    public function test_every_admin_page_renders_for_super_admin(): void
    {
        $product = $this->product();
        $product->variants()->create(['name' => '100 ml', 'sku' => 'VAR-100', 'stock_quantity' => 3, 'is_active' => true]);
        $order = $this->order($product);
        $customer = $this->customer();
        $coupon = Coupon::create(['code' => 'WELCOME10', 'type' => 'percent', 'value' => 10, 'is_active' => true]);
        $post = BlogPost::create(['title' => 'Ayurveda for winter', 'slug' => 'ayurveda-winter', 'body' => "Hello\n\n- one\n- two", 'status' => 'published', 'published_at' => now()]);
        $blogCategory = BlogCategory::create(['name' => 'Wellness', 'slug' => 'wellness']);
        $testimonial = Testimonial::create(['name' => 'R. K.', 'content' => 'Very caring team.', 'is_approved' => true]);
        $gallery = GalleryItem::create(['title' => 'Clinic', 'category' => 'clinic', 'image' => 'images/original/clinic.jpg']);
        $service = Service::create(['section' => 'panchakarma', 'name' => 'Vamana', 'slug' => 'vamana', 'needs_review' => true]);
        $faq = Faq::create(['section' => 'general', 'question' => 'Do I need an appointment?', 'answer' => 'Yes.']);
        $banner = Banner::create(['placement' => 'home-promo', 'title' => 'Festive hampers']);
        ContentBlock::create(['key' => 'home.hero.title', 'group' => 'home', 'label' => 'Hero title', 'type' => 'text', 'value' => 'Hi']);
        ContentBlock::create(['key' => 'doctor.photo', 'group' => 'doctor', 'label' => 'Doctor photo', 'type' => 'image', 'value' => '']);
        Setting::create(['key' => 'cod_enabled', 'group' => 'shop', 'label' => 'COD', 'type' => 'boolean', 'value' => '1']);
        $apt = AppointmentEnquiry::create(['patient_name' => 'Meera', 'phone' => '9876543210', 'department' => 'panchakarma', 'status' => 'new']);
        $wig = WigEnquiry::create(['name' => 'Raj', 'phone' => '9876543210', 'interest' => 'hair-patch', 'status' => 'new']);
        $contact = ContactEnquiry::create(['name' => 'Sita', 'email' => 'sita@example.com', 'message' => 'Hello', 'status' => 'new']);
        $admin = $this->staff();

        $urls = [
            route('admin.dashboard'),
            route('admin.products.index'), route('admin.products.index', ['view' => 'archived']), route('admin.products.index', ['stock' => 'low', 'sample' => '1', 'q' => 'kesh']),
            route('admin.products.create'), route('admin.products.edit', $product),
            route('admin.categories.index'), route('admin.categories.index', ['view' => 'archived']), route('admin.categories.create'), route('admin.categories.edit', $product->category),
            route('admin.inventory.index'), route('admin.inventory.index', ['stock' => 'low']),
            route('admin.orders.index'), route('admin.orders.index', ['status' => 'pending', 'from' => now()->toDateString()]), route('admin.orders.show', $order),
            route('admin.customers.index'), route('admin.customers.show', $customer),
            route('admin.coupons.index'), route('admin.coupons.create'), route('admin.coupons.edit', $coupon),
            route('admin.enquiries.index', 'appointments'), route('admin.enquiries.index', 'wigs'), route('admin.enquiries.index', 'contacts'),
            route('admin.enquiries.show', ['appointments', $apt->id]), route('admin.enquiries.show', ['wigs', $wig->id]), route('admin.enquiries.show', ['contacts', $contact->id]),
            route('admin.blog.index'), route('admin.blog.create'), route('admin.blog.edit', $post), route('admin.blog-categories.index'),
            route('admin.testimonials.index'), route('admin.testimonials.create'), route('admin.testimonials.edit', $testimonial),
            route('admin.gallery.index'), route('admin.gallery.create'), route('admin.gallery.edit', $gallery),
            route('admin.services.index'), route('admin.services.create'), route('admin.services.edit', $service),
            route('admin.faqs.index'), route('admin.faqs.create'), route('admin.faqs.edit', $faq),
            route('admin.banners.index'), route('admin.banners.create'), route('admin.banners.edit', $banner),
            route('admin.content.index'), route('admin.content.index', ['pending' => 1]), route('admin.settings.index'),
            route('admin.users.index'), route('admin.users.create'), route('admin.users.edit', $admin),
        ];
        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
        $this->assertNotNull($blogCategory);
    }

    public function test_staff_can_add_a_question_to_a_treatment_page(): void
    {
        $service = Service::create(['section' => 'panchakarma', 'name' => 'Vaman', 'slug' => 'vaman', 'is_published' => true]);
        $data = ['question' => 'How do I prepare?', 'answer' => 'The doctor will tell you.', 'is_published' => '1'];

        $this->actingAs($this->staff())->get(route('admin.faqs.create'))->assertOk()->assertSee('Treatment: Vaman');
        $this->post(route('admin.faqs.store'), $data + ['section' => $service->faqSection()])->assertRedirect(route('admin.faqs.index'));
        $this->post(route('admin.faqs.store'), $data + ['section' => 'service-999999'])->assertSessionHasErrors('section');

        $this->get(route('services.show', $service))->assertOk()->assertSee('How do I prepare?');
    }
}
