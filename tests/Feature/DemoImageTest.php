<?php

namespace Tests\Feature;

use App\Models\ContentBlock;
use App\Models\GalleryItem;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use Database\Seeders\DemoImageSeeder;
use Database\Seeders\RealClinicPhotosSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Temporary demo (stock) photographs: labelling on the public site and the safety rules of DemoImageSeeder. */
class DemoImageTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function fakeDemoFiles(array $slugs): void
    {
        Storage::fake('public');
        foreach ($slugs as $slug) {
            Storage::disk('public')->put("images/demo/{$slug}.webp", UploadedFile::fake()->image("{$slug}.webp")->getContent());
        }
    }

    public function test_seeder_assigns_demo_images_but_never_replaces_client_photos(): void
    {
        $this->fakeDemoFiles(['panchakarma-abhyanga', 'panchakarma-shirodhara', 'hair-mens-styling', 'home-hero', 'therapy-room']);

        $client = Service::where('slug', 'abhyanga')->firstOrFail();
        $client->forceFill(['image' => 'images/uploads/services/real-clinic-photo.webp', 'is_demo_image' => false])->save();
        Service::where('slug', 'shirodhara')->firstOrFail()->forceFill(['image' => null, 'is_demo_image' => false])->save();

        $this->seed(DemoImageSeeder::class);

        $this->assertSame('images/uploads/services/real-clinic-photo.webp', $client->fresh()->image);
        $this->assertFalse($client->fresh()->is_demo_image);

        $shirodhara = Service::where('slug', 'shirodhara')->first();
        $this->assertSame('images/demo/panchakarma-shirodhara.webp', $shirodhara->image);
        $this->assertTrue($shirodhara->is_demo_image);

        $wig = Product::where('slug', 'mens-hair-wig-natural-look')->first();
        $this->assertTrue($wig->images()->where('path', 'images/demo/hair-mens-styling.webp')->where('is_demo_image', true)->exists());

        $hero = ContentBlock::where('key', 'home.hero.image')->first();
        $this->assertSame('images/demo/home-hero.webp', $hero->value);
        $this->assertTrue($hero->is_demo_image);

        $this->assertTrue(GalleryItem::where('image', 'images/demo/therapy-room.webp')->where('is_demo_image', true)->exists());

        // Re-running is idempotent and still leaves the client photo alone.
        $this->seed(DemoImageSeeder::class);
        $this->assertSame(1, GalleryItem::where('image', 'images/demo/therapy-room.webp')->count());
        $this->assertSame(1, $wig->images()->where('path', 'images/demo/hair-mens-styling.webp')->count());
        $this->assertSame('images/uploads/services/real-clinic-photo.webp', $client->fresh()->image);
    }

    public function test_seeder_does_not_touch_products_that_have_client_photos(): void
    {
        $this->fakeDemoFiles(['product-shampoo-demo']);
        $product = Product::where('slug', 'arogya-mantra-anti-dandruff-shampoo')->firstOrFail();
        $product->images()->delete();
        $product->images()->create(['path' => 'images/uploads/products/real.webp', 'alt' => 'Real', 'sort_order' => 0, 'is_demo_image' => false]);

        $this->seed(DemoImageSeeder::class);

        $this->assertSame(['images/uploads/products/real.webp'], $product->images()->pluck('path')->all());
    }

    public function test_client_photos_replace_stock_photos_but_never_staff_uploads(): void
    {
        Service::where('slug', 'shirodhara')->firstOrFail()->forceFill(['image' => 'images/demo/panchakarma-shirodhara.webp', 'is_demo_image' => true])->save();
        Service::where('slug', 'snehan')->firstOrFail()->forceFill(['image' => 'images/uploads/services/staff.webp', 'is_demo_image' => false])->save();
        $stock = GalleryItem::create(['title' => 'Stock', 'category' => 'clinic', 'image' => 'images/demo/clinic-interior.webp', 'sort_order' => 1, 'is_published' => true, 'is_demo_image' => true]);

        $this->seed(RealClinicPhotosSeeder::class);

        $shirodhara = Service::where('slug', 'shirodhara')->firstOrFail();
        $this->assertSame('images/optimized/clinic-shirodhara-room.webp', $shirodhara->image);
        $this->assertFalse($shirodhara->is_demo_image);
        $this->assertSame('images/uploads/services/staff.webp', Service::where('slug', 'snehan')->firstOrFail()->image);
        $this->assertFalse($stock->fresh()->is_published);
    }

    public function test_demo_photographs_render_without_representative_badges(): void
    {
        // The seeded test database may already carry demo photographs; start from "no demo images anywhere".
        foreach (['content_blocks', 'services', 'gallery_items', 'banners', 'blog_posts', 'product_categories', 'product_images'] as $table) {
            DB::table($table)->update(['is_demo_image' => false]);
        }
        Cache::forget('content_blocks_demo');

        ContentBlock::updateOrCreate(['key' => 'home.hero.image'], ['group' => 'home', 'label' => 'Hero', 'type' => 'image', 'value' => 'images/demo/home-hero.webp', 'is_demo_image' => true]);
        Service::where('slug', 'abhyanga')->firstOrFail()->forceFill(['image' => 'images/demo/panchakarma-abhyanga.webp', 'is_demo_image' => true])->save();

        $this->get('/')->assertOk()->assertSee('images/demo/home-hero.webp', false)->assertDontSee('Representative image')->assertDontSee('Information on this website is for general awareness only');
        $this->get('/treatments/panchakarma')->assertOk()->assertSee('images/demo/panchakarma-abhyanga.webp', false)->assertDontSee('Representative');

        // A client photograph is not labelled.
        ContentBlock::where('key', 'home.hero.image')->first()->update(['value' => 'images/uploads/content/real.webp', 'is_demo_image' => false]); // model events clear the cache
        Service::where('slug', 'abhyanga')->update(['is_demo_image' => false]);
        $this->get('/')->assertOk()->assertDontSee('Representative image');
    }

    public function test_product_photos_render_without_demo_labels(): void
    {
        $product = Product::where('slug', 'mens-hair-wig-natural-look')->firstOrFail();
        $product->update(['status' => 'published']); // the sample wigs are seeded as drafts
        $product->images()->delete();
        $product->images()->create(['path' => 'images/demo/hair-mens-styling.webp', 'alt' => 'Demo', 'sort_order' => 0, 'is_demo_image' => true]);

        foreach ([route('shop.product', $product), route('shop.collection', 'wigs-patches')] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('images/demo/hair-mens-styling.webp', false)
                ->assertDontSee('Demo image');
        }
    }

    public function test_sample_testimonials_use_the_client_feedback_heading_and_can_be_switched_off(): void
    {
        Testimonial::query()->update(['is_approved' => false]);
        $sample = Testimonial::where('is_sample', true)->firstOrFail();

        Setting::updateOrCreate(['key' => 'show_sample_testimonials'], ['group' => 'general', 'label' => 'Samples', 'type' => 'boolean', 'value' => '1']);
        $this->get('/')->assertOk()->assertSee('Feedback from clients')->assertDontSee('Demo feedback')->assertSee($sample->name)->assertSee($sample->content)->assertDontSee('Sample Patient')->assertDontSee('>Sample</span>', false);

        Setting::where('key', 'show_sample_testimonials')->first()->update(['value' => '0']);
        $this->get('/')->assertOk()->assertDontSee('Demo feedback')->assertDontSee($sample->name);
    }

    public function test_genuine_approved_testimonials_replace_samples(): void
    {
        Testimonial::create(['name' => 'Genuine Patient', 'content' => 'Real feedback.', 'rating' => 5, 'is_approved' => true, 'is_sample' => false, 'sort_order' => 1]);

        $this->get('/')->assertOk()->assertSee('Genuine Patient')->assertSee('Feedback from clients')->assertDontSee('Demo feedback');
    }

    public function test_hair_regain_landing_lists_all_solutions(): void
    {
        $response = $this->get(route('hair-regain.index'))->assertOk();
        foreach (['Natural hair wigs', 'Synthetic hair wigs', "Men's hair patches", "Women's hair toppers", 'Hair extensions', 'Hair replacement systems',
            'Hair bonding', 'Hair clipping systems', 'Hair restoration services', 'Wigs for cancer patients', 'Alopecia solutions'] as $title) {
            $response->assertSee($title);
        }
    }
}
