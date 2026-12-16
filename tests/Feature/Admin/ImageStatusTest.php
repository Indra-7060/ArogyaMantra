<?php

namespace Tests\Feature\Admin;

use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\ContentBlock;
use App\Models\GalleryItem;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/** Demo-image (is_demo_image) status, uploads, toggles and the "make primary" action in the admin. */
class ImageStatusTest extends AdminTestCase
{
    private function productPayload(Product $product, array $extra = []): array
    {
        return $extra + [
            'name' => $product->name, 'slug' => $product->slug, 'sku' => $product->sku, 'product_category_id' => $product->product_category_id,
            'price' => 300, 'stock_quantity' => $product->stock_quantity, 'manage_stock' => '1', 'availability' => 'in_stock', 'status' => 'published',
        ];
    }

    private function service(array $attributes = []): Service
    {
        return Service::create($attributes + [
            'section' => array_key_first(Service::SECTIONS), 'name' => 'Shirodhara', 'slug' => 'shirodhara', 'is_published' => true,
            'needs_review' => false, 'sort_order' => 0, 'image' => 'images/demo/shirodhara.webp', 'is_demo_image' => true,
        ]);
    }

    private function servicePayload(Service $service, array $extra = []): array
    {
        return $extra + ['section' => $service->section, 'name' => $service->name, 'slug' => $service->slug, 'is_published' => '1'];
    }

    /* ---------------------------------------------------------------- Products */

    public function test_product_upload_creates_client_photo_and_meta_toggle_is_saved(): void
    {
        Storage::fake('public');
        $product = $this->product();
        $demo = $product->images()->create(['path' => 'images/demo/oil.webp', 'alt' => 'Oil', 'sort_order' => 0, 'is_demo_image' => true]);
        $real = $product->images()->create(['path' => 'images/optimized/oil.webp', 'alt' => 'Oil', 'sort_order' => 1, 'is_demo_image' => false]);

        $this->actingAs($this->staff('admin'))->put(route('admin.products.update', $product), $this->productPayload($product, [
            'images' => [UploadedFile::fake()->image('real.jpg', 600, 600)],
            'image_meta' => [
                $demo->id => ['alt' => 'Oil', 'sort_order' => 0], // flag not on the form: kept
                $real->id => ['alt' => 'Oil', 'sort_order' => 1, 'is_demo_image' => '1'], // explicitly ticked
            ],
        ]))->assertRedirect()->assertSessionHasNoErrors();

        $new = $product->images()->reorder()->latest('id')->firstOrFail();
        $this->assertStringStartsWith('images/uploads/products/', $new->path);
        $this->assertFalse($new->is_demo_image);
        $this->assertSame(2, $new->sort_order);
        $this->assertTrue($demo->fresh()->is_demo_image);
        $this->assertTrue($real->fresh()->is_demo_image);

        $this->actingAs($this->staff('admin'))->put(route('admin.products.update', $product), $this->productPayload($product, [
            'image_meta' => [$demo->id => ['alt' => 'Oil', 'sort_order' => 0, 'is_demo_image' => '0']],
        ]))->assertSessionHasNoErrors();
        $this->assertFalse($demo->fresh()->is_demo_image);
    }

    public function test_new_product_images_are_never_demo_images(): void
    {
        Storage::fake('public');
        $category = $this->category();
        $this->actingAs($this->staff())->post(route('admin.products.store'), [
            'name' => 'Neem Soap', 'sku' => 'NEEM-1', 'product_category_id' => $category->id, 'price' => 99, 'stock_quantity' => 1,
            'availability' => 'in_stock', 'status' => 'draft', 'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ])->assertSessionHasNoErrors();

        $images = Product::where('sku', 'NEEM-1')->firstOrFail()->images;
        $this->assertCount(2, $images);
        $this->assertTrue($images->every(fn ($i) => $i->is_demo_image === false));
    }

    public function test_make_primary_moves_image_first_and_renumbers_the_rest(): void
    {
        $product = $this->product();
        $a = $product->images()->create(['path' => 'images/demo/a.webp', 'sort_order' => 0]);
        $b = $product->images()->create(['path' => 'images/demo/b.webp', 'sort_order' => 5]);
        $c = $product->images()->create(['path' => 'images/demo/c.webp', 'sort_order' => 9]);

        $this->actingAs($this->staff('admin'))->post(route('admin.products.images.primary', [$product, $c]))
            ->assertRedirect(route('admin.products.edit', $product).'#images')->assertSessionHas('success');

        $this->assertSame([0, 1, 2], [$c->fresh()->sort_order, $a->fresh()->sort_order, $b->fresh()->sort_order]);
        $this->assertSame($c->id, $product->fresh()->images->first()->id);
    }

    public function test_make_primary_rejects_an_image_of_another_product(): void
    {
        $product = $this->product();
        $other = $this->product(['sku' => 'OTHER-1']);
        $image = $other->images()->create(['path' => 'images/demo/x.webp', 'sort_order' => 3]);

        $this->actingAs($this->staff())->post(route('admin.products.images.primary', [$product, $image]))->assertNotFound();
        $this->assertSame(3, $image->fresh()->sort_order);
    }

    public function test_editor_cannot_use_make_primary(): void
    {
        $product = $this->product();
        $image = $product->images()->create(['path' => 'images/demo/x.webp', 'sort_order' => 3]);

        $this->actingAs($this->staff('editor'))->post(route('admin.products.images.primary', [$product, $image]))->assertForbidden();
        $this->post(route('admin.products.images.primary', [$product, $image]))->assertForbidden();
        $this->assertSame(3, $image->fresh()->sort_order);
    }

    public function test_products_list_shows_demo_badge_and_image_filter(): void
    {
        $demo = $this->product(['name' => 'Demo Oil Product']);
        $demo->images()->create(['path' => 'images/demo/oil.webp', 'sort_order' => 0, 'is_demo_image' => true]);
        $client = $this->product(['name' => 'Client Soap Product', 'sku' => 'CLIENT-1']);
        $client->images()->create(['path' => 'images/optimized/soap.webp', 'sort_order' => 0, 'is_demo_image' => false]);
        $none = $this->product(['name' => 'Bare Product', 'sku' => 'BARE-1']);
        $admin = $this->staff('admin');

        $this->actingAs($admin)->get(route('admin.products.index'))->assertOk()
            ->assertSee('data-image-status="demo"', false)->assertSee('Demo image')
            ->assertSee('data-image-status="client"', false)->assertSee('Client photo')
            ->assertSee('data-image-status="none"', false);

        $this->actingAs($admin)->get(route('admin.products.index', ['image' => 'demo']))->assertOk()
            ->assertSee($demo->name)->assertDontSee($client->name)->assertDontSee($none->name);
        $this->actingAs($admin)->get(route('admin.products.index', ['image' => 'client']))->assertOk()
            ->assertSee($client->name)->assertDontSee($demo->name)->assertDontSee($none->name);
        $this->actingAs($admin)->get(route('admin.products.index', ['image' => 'none']))->assertOk()
            ->assertSee($none->name)->assertDontSee($demo->name)->assertDontSee($client->name);
    }

    public function test_product_edit_page_shows_primary_marker_and_demo_controls(): void
    {
        $product = $this->product();
        $product->images()->create(['path' => 'images/demo/a.webp', 'sort_order' => 0, 'is_demo_image' => true]);
        $second = $product->images()->create(['path' => 'images/optimized/b.webp', 'sort_order' => 1]);

        $this->actingAs($this->staff())->get(route('admin.products.edit', $product))->assertOk()
            ->assertSee('Primary')->assertSee('Make primary')
            ->assertSee(route('admin.products.images.primary', [$product, $second]), false)
            ->assertSee('This is a temporary demo image')
            ->assertSee('Demo images are temporary stock photos for the client demo.');
    }

    /* ---------------------------------------------------------------- Services */

    public function test_services_list_shows_badge_and_filters_by_image(): void
    {
        $demo = $this->service(['name' => 'Demo Abhyanga', 'slug' => 'demo-abhyanga']);
        $client = $this->service(['name' => 'Client Nasya', 'slug' => 'client-nasya', 'image' => 'images/optimized/nasya.webp', 'is_demo_image' => false]);
        $admin = $this->staff('editor');

        $this->actingAs($admin)->get(route('admin.services.index'))->assertOk()
            ->assertSee('data-image-status="demo"', false)->assertSee('data-image-status="client"', false);
        $this->actingAs($admin)->get(route('admin.services.index', ['image' => 'demo']))->assertOk()
            ->assertSee($demo->name)->assertDontSee($client->name);
        $this->actingAs($admin)->get(route('admin.services.edit', $demo))->assertOk()
            ->assertSee('This is a temporary demo image')->assertSee('Upload the real photograph to replace it.');
    }

    public function test_service_upload_remove_and_toggle_update_the_demo_flag(): void
    {
        Storage::fake('public');
        $editor = $this->staff('editor');

        // Toggle off without a file.
        $service = $this->service();
        $this->actingAs($editor)->put(route('admin.services.update', $service), $this->servicePayload($service, ['is_demo_image' => '0']))->assertSessionHasNoErrors();
        $this->assertFalse($service->fresh()->is_demo_image);
        $this->assertSame('images/demo/shirodhara.webp', $service->fresh()->image);

        // Toggle back on.
        $this->actingAs($editor)->put(route('admin.services.update', $service), $this->servicePayload($service, ['is_demo_image' => '1']))->assertSessionHasNoErrors();
        $this->assertTrue($service->fresh()->is_demo_image);

        // Flag absent from the form: kept.
        $this->actingAs($editor)->put(route('admin.services.update', $service), $this->servicePayload($service))->assertSessionHasNoErrors();
        $this->assertTrue($service->fresh()->is_demo_image);

        // Upload replaces the demo image: always a client photo (even if the box was left ticked).
        $this->actingAs($editor)->put(route('admin.services.update', $service), $this->servicePayload($service, [
            'image' => UploadedFile::fake()->image('real.jpg'), 'is_demo_image' => '1',
        ]))->assertSessionHasNoErrors();
        $service->refresh();
        $this->assertStringStartsWith('images/uploads/services/', $service->image);
        $this->assertFalse($service->is_demo_image);
        Storage::disk('public')->assertExists($service->image);

        // Removing the image resets the flag.
        $other = $this->service(['name' => 'Other', 'slug' => 'other']);
        $this->actingAs($editor)->put(route('admin.services.update', $other), $this->servicePayload($other, ['remove_image' => '1', 'is_demo_image' => '1']))->assertSessionHasNoErrors();
        $this->assertNull($other->fresh()->image);
        $this->assertFalse($other->fresh()->is_demo_image);
    }

    /* ---------------------------------------------------------------- Gallery */

    public function test_gallery_shows_demo_badge_filter_and_upload_resets_flag(): void
    {
        Storage::fake('public');
        $demo = GalleryItem::create(['title' => 'Demo Clinic Room', 'category' => 'clinic', 'image' => 'images/demo/clinic.webp', 'is_published' => true, 'is_demo_image' => true]);
        $client = GalleryItem::create(['title' => 'Client Hamper', 'category' => 'events', 'image' => 'images/optimized/hamper.webp', 'is_published' => true]);
        $editor = $this->staff('editor');

        $this->actingAs($editor)->get(route('admin.gallery.index'))->assertOk()
            ->assertSee('data-image-status="demo"', false)->assertSee('Demo image')->assertSee('data-image-status="client"', false);
        $this->actingAs($editor)->get(route('admin.gallery.index', ['image' => 'demo']))->assertOk()
            ->assertSee($demo->title)->assertDontSee($client->title);
        $this->actingAs($editor)->get(route('admin.gallery.index', ['category' => 'events', 'image' => 'client']))->assertOk()
            ->assertSee($client->title)->assertDontSee($demo->title);

        $payload = ['title' => $demo->title, 'category' => 'clinic', 'is_published' => '1'];
        $this->actingAs($editor)->put(route('admin.gallery.update', $demo), $payload + ['is_demo_image' => '0'])->assertSessionHasNoErrors();
        $this->assertFalse($demo->fresh()->is_demo_image);

        $client->update(['is_demo_image' => true]);
        $this->actingAs($editor)->put(route('admin.gallery.update', $client), ['title' => $client->title, 'category' => 'events', 'image' => UploadedFile::fake()->image('new.jpg')])->assertSessionHasNoErrors();
        $this->assertFalse($client->fresh()->is_demo_image);
        $this->assertStringStartsWith('images/uploads/gallery/', $client->fresh()->image);

        $this->actingAs($editor)->post(route('admin.gallery.store'), ['title' => 'Fresh', 'category' => 'clinic', 'image' => UploadedFile::fake()->image('f.jpg')])->assertSessionHasNoErrors();
        $this->assertFalse(GalleryItem::where('title', 'Fresh')->firstOrFail()->is_demo_image);
    }

    /* ---------------------------------------------------------------- Banners, blog, categories, content */

    public function test_banner_blog_and_category_flags_follow_uploads_and_toggles(): void
    {
        Storage::fake('public');
        $admin = $this->staff('admin');

        $banner = Banner::create(['placement' => 'home-promo', 'title' => 'Festive', 'image' => 'images/demo/banner.webp', 'is_demo_image' => true, 'is_active' => true]);
        $this->actingAs($admin)->get(route('admin.banners.index', ['image' => 'demo']))->assertOk()->assertSee('Festive')->assertSee('data-image-status="demo"', false);
        $this->actingAs($admin)->put(route('admin.banners.update', $banner), ['placement' => 'home-promo', 'title' => 'Festive', 'image' => UploadedFile::fake()->image('b.jpg')])->assertSessionHasNoErrors();
        $this->assertFalse($banner->fresh()->is_demo_image);
        $this->actingAs($admin)->put(route('admin.banners.update', $banner), ['placement' => 'home-promo', 'title' => 'Festive', 'is_demo_image' => '1'])->assertSessionHasNoErrors();
        $this->assertTrue($banner->fresh()->is_demo_image);

        $post = BlogPost::create(['title' => 'Ayurveda basics', 'slug' => 'ayurveda-basics', 'body' => 'Text', 'status' => 'draft', 'featured_image' => 'images/demo/blog.webp', 'is_demo_image' => true]);
        $this->actingAs($admin)->get(route('admin.blog.index', ['image' => 'demo']))->assertOk()->assertSee('Ayurveda basics')->assertSee('data-image-status="demo"', false);
        $this->actingAs($admin)->get(route('admin.blog.index', ['image' => 'client']))->assertOk()->assertDontSee('Ayurveda basics');
        $this->actingAs($admin)->put(route('admin.blog.update', $post), ['title' => $post->title, 'body' => 'Text', 'status' => 'draft', 'remove_image' => '1'])->assertSessionHasNoErrors();
        $this->assertNull($post->fresh()->featured_image);
        $this->assertFalse($post->fresh()->is_demo_image);

        $category = $this->category(['image' => 'images/demo/cat.webp', 'is_demo_image' => true]);
        $this->actingAs($admin)->get(route('admin.categories.index', ['image' => 'demo']))->assertOk()->assertSee($category->name)->assertSee('data-image-status="demo"', false);
        $this->actingAs($admin)->put(route('admin.categories.update', $category), ['name' => $category->name, 'collection' => $category->collection, 'is_active' => '1', 'is_demo_image' => '0'])->assertSessionHasNoErrors();
        $this->assertFalse($category->fresh()->is_demo_image);
        $this->assertSame('images/demo/cat.webp', $category->fresh()->image);
    }

    public function test_content_image_block_upload_and_toggle(): void
    {
        Storage::fake('public');
        $block = ContentBlock::create(['key' => 'home.hero.image', 'group' => 'home', 'label' => 'Hero image', 'type' => 'image', 'value' => 'images/demo/hero.webp', 'is_demo_image' => true]);
        $editor = $this->staff('editor');

        $this->actingAs($editor)->get(route('admin.content.index', ['image' => 'demo']))->assertOk()
            ->assertSee('Hero image')->assertSee('data-image-status="demo"', false)->assertSee("blocks[{$block->id}][is_demo_image]", false);

        $this->actingAs($editor)->put(route('admin.content.update'), ['blocks' => [$block->id => ['keep' => '1', 'is_demo_image' => '0']]])->assertSessionHasNoErrors();
        $this->assertFalse($block->fresh()->is_demo_image);
        $this->assertSame('images/demo/hero.webp', $block->fresh()->value);

        $block->update(['is_demo_image' => true]);
        $this->actingAs($editor)->put(route('admin.content.update'), [
            'blocks' => [$block->id => ['keep' => '1', 'is_demo_image' => '1']],
            'images' => [$block->id => UploadedFile::fake()->image('hero.jpg')],
        ])->assertSessionHasNoErrors();
        $this->assertFalse($block->fresh()->is_demo_image);
        $this->assertStringStartsWith('images/uploads/content/', $block->fresh()->value);
    }

    /* ---------------------------------------------------------------- Dashboard */

    public function test_dashboard_lists_demo_images_per_module_respecting_permissions(): void
    {
        $product = $this->product();
        $product->images()->create(['path' => 'images/demo/a.webp', 'is_demo_image' => true]);
        $product->images()->create(['path' => 'images/demo/b.webp', 'is_demo_image' => true]);
        $this->service();
        GalleryItem::create(['title' => 'G', 'category' => 'clinic', 'image' => 'images/demo/g.webp', 'is_demo_image' => true]);

        $this->actingAs($this->staff('admin'))->get(route('admin.dashboard'))->assertOk()
            ->assertSee('Demo images still in use')
            ->assertSee('Product photos')->assertSee('data-demo-count="2"', false)
            ->assertSee(route('admin.products.index', ['image' => 'demo']), false)
            ->assertSee(route('admin.services.index', ['image' => 'demo']), false)
            ->assertSee(route('admin.gallery.index', ['image' => 'demo']), false)
            ->assertSee('Sample content still present');

        $this->actingAs($this->staff('editor'))->get(route('admin.dashboard'))->assertOk()
            ->assertSee('Demo images still in use')
            ->assertDontSee('Product photos')
            ->assertDontSee(route('admin.categories.index', ['image' => 'demo']), false)
            ->assertSee(route('admin.gallery.index', ['image' => 'demo']), false);
    }

    public function test_every_image_page_renders_with_and_without_images(): void
    {
        $product = $this->product();
        $product->images()->create(['path' => 'images/demo/a.webp', 'is_demo_image' => true]);
        $bare = $this->product(['sku' => 'BARE-2']);
        $service = $this->service();
        $plainService = $this->service(['name' => 'No photo', 'slug' => 'no-photo', 'image' => null, 'is_demo_image' => false]);
        $item = GalleryItem::create(['title' => 'G', 'category' => 'clinic', 'image' => 'images/demo/g.webp', 'is_demo_image' => true]);
        $banner = Banner::create(['placement' => 'home-promo', 'title' => 'B', 'image' => null]);
        $post = BlogPost::create(['title' => 'P', 'slug' => 'p', 'body' => 'x', 'status' => 'draft', 'featured_image' => 'images/demo/p.webp', 'is_demo_image' => true]);
        $category = $this->category(['image' => 'images/optimized/c.webp']);
        ContentBlock::create(['key' => 'home.hero.image', 'group' => 'home', 'label' => 'Hero', 'type' => 'image', 'value' => '']);
        $admin = $this->staff();

        $urls = [
            route('admin.dashboard'),
            route('admin.products.index'), route('admin.products.create'), route('admin.products.edit', $product), route('admin.products.edit', $bare),
            route('admin.services.index'), route('admin.services.create'), route('admin.services.edit', $service), route('admin.services.edit', $plainService),
            route('admin.gallery.index'), route('admin.gallery.create'), route('admin.gallery.edit', $item),
            route('admin.banners.index'), route('admin.banners.create'), route('admin.banners.edit', $banner),
            route('admin.blog.index'), route('admin.blog.create'), route('admin.blog.edit', $post),
            route('admin.categories.index'), route('admin.categories.index', ['view' => 'archived']), route('admin.categories.create'), route('admin.categories.edit', $category),
            route('admin.content.index'), route('admin.content.index', ['image' => 'demo']),
        ];
        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
