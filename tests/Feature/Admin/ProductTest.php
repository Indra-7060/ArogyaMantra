<?php

namespace Tests\Feature\Admin;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Service;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ProductTest extends AdminTestCase
{
    public function test_create_product_with_category_variant_and_image(): void
    {
        Storage::fake('public');
        Cache::put('sitemap.xml', 'cached');
        $category = $this->category();

        $response = $this->actingAs($this->staff('admin'))->post(route('admin.products.store'), [
            'name' => 'Amla Murabba', 'sku' => 'am-murabba', 'product_category_id' => $category->id,
            'short_description' => 'Sweet amla preserve', 'description' => "Para one\n\n- bullet", 'price' => 299, 'sale_price' => 249,
            'stock_quantity' => 12, 'manage_stock' => '1', 'availability' => 'in_stock', 'status' => 'published', 'is_featured' => '1',
            'sync_variants' => '1',
            'variants' => [['name' => '500 g', 'sku' => 'AM-MURABBA-500', 'price' => '', 'sale_price' => '', 'stock_quantity' => 4, 'is_active' => '1', 'sort_order' => 0]],
            'images' => [UploadedFile::fake()->image('murabba.jpg', 800, 800)],
        ]);

        $product = Product::where('sku', 'AM-MURABBA')->firstOrFail();
        $response->assertRedirect(route('admin.products.edit', $product));
        $this->assertSame('amla-murabba', $product->slug);
        $this->assertSame(12, $product->stock_quantity);
        $this->assertTrue($product->is_featured);
        $this->assertFalse($product->is_sample);

        $variant = $product->variants()->firstOrFail();
        $this->assertSame('500 g', $variant->name);
        $this->assertSame(4, $variant->stock_quantity);
        $this->assertNull($variant->price);

        $image = $product->images()->firstOrFail();
        $this->assertStringStartsWith('images/uploads/products/', $image->path);
        Storage::disk('public')->assertExists($image->path);

        // Initial stock (product + variant) recorded as movements.
        $this->assertSame(2, InventoryMovement::where('product_id', $product->id)->count());
        $this->assertFalse(Cache::has('sitemap.xml'));
    }

    public function test_slug_is_made_unique_and_sale_price_must_be_lower(): void
    {
        $existing = $this->product(['slug' => 'neem-soap']);
        $admin = $this->staff();
        $base = ['name' => 'Neem Soap', 'sku' => 'NEEM-2', 'product_category_id' => $existing->product_category_id, 'price' => 100,
            'stock_quantity' => 1, 'availability' => 'in_stock', 'status' => 'draft'];

        $this->actingAs($admin)->post(route('admin.products.store'), $base + ['sale_price' => 150])->assertSessionHasErrors('sale_price');
        $this->actingAs($admin)->post(route('admin.products.store'), array_merge($base, ['sku' => $existing->sku]))->assertSessionHasErrors('sku');

        $this->actingAs($admin)->post(route('admin.products.store'), $base)->assertSessionHasNoErrors();
        $this->assertSame('neem-soap-2', Product::where('sku', 'NEEM-2')->value('slug'));
    }

    public function test_editing_stock_writes_inventory_movement(): void
    {
        $product = $this->product(['stock_quantity' => 10]);
        $variant = $product->variants()->create(['name' => 'Black', 'sku' => 'WIG-BLK', 'stock_quantity' => 2, 'is_active' => true]);
        $admin = $this->staff('admin');

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name' => $product->name, 'slug' => $product->slug, 'sku' => $product->sku, 'product_category_id' => $product->product_category_id,
            'price' => 300, 'stock_quantity' => 15, 'manage_stock' => '1', 'availability' => 'in_stock', 'status' => 'published',
            'sync_variants' => '1',
            'variants' => [['id' => $variant->id, 'name' => 'Black', 'sku' => 'WIG-BLK', 'stock_quantity' => 1, 'is_active' => '1']],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(15, $product->fresh()->stock_quantity);
        $this->assertSame(1, $variant->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $product->id, 'product_variant_id' => null, 'change' => 5, 'balance_after' => 15, 'reason' => 'manual_adjustment', 'reference' => 'Product edit', 'user_id' => $admin->id]);
        $this->assertDatabaseHas('inventory_movements', ['product_variant_id' => $variant->id, 'change' => -1, 'balance_after' => 1]);
    }

    public function test_product_is_linked_to_treatments_and_shown_only_on_their_pages(): void
    {
        $product = $this->product(['name' => 'Keshya Tail Hair Oil']);
        $hairFall = Service::create(['section' => 'skin-hair', 'name' => 'Hair Fall', 'slug' => 'hair-fall', 'short_description' => 'Hair fall care.', 'description' => 'About hair fall.', 'is_published' => true]);
        $acne = Service::create(['section' => 'skin', 'name' => 'Acne Treatment', 'slug' => 'acne-treatment', 'short_description' => 'Acne care.', 'description' => 'About acne.', 'is_published' => true]);
        $admin = $this->staff();
        $payload = ['name' => $product->name, 'slug' => $product->slug, 'sku' => $product->sku, 'product_category_id' => $product->product_category_id,
            'price' => 300, 'stock_quantity' => 10, 'availability' => 'in_stock', 'status' => 'published'];

        $this->actingAs($admin)->get(route('admin.products.edit', $product))->assertOk()->assertSee('Show on treatment pages')->assertSee('Hair Fall');
        $this->actingAs($admin)->put(route('admin.products.update', $product), $payload + ['sync_services' => '1', 'services' => [$hairFall->id]])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame([$hairFall->id], $product->services()->pluck('services.id')->all());

        $this->get(route('services.show', $hairFall))->assertOk()->assertSee('Products for Hair Fall')->assertSee('Keshya Tail Hair Oil');
        $this->get(route('services.show', $acne))->assertOk()->assertDontSee('Keshya Tail Hair Oil');
        $this->get(route('skinergy.page', 'hair-treatments'))->assertOk()->assertSee('Keshya Tail Hair Oil');
        $this->get(route('skinergy.page', 'skin-treatments'))->assertOk()->assertDontSee('Keshya Tail Hair Oil');

        // A submit without the checklist keeps the links; with it and nothing ticked, they are cleared.
        $this->actingAs($admin)->put(route('admin.products.update', $product), $payload)->assertSessionHasNoErrors();
        $this->assertSame(1, $product->services()->count());
        $this->actingAs($admin)->put(route('admin.products.update', $product), $payload + ['sync_services' => '1'])->assertSessionHasNoErrors();
        $this->assertSame(0, $product->services()->count());
    }

    public function test_variants_are_kept_when_editor_was_not_rendered_and_removed_when_omitted(): void
    {
        $product = $this->product();
        $variant = $product->variants()->create(['name' => 'Black', 'sku' => 'V-1', 'stock_quantity' => 2, 'is_active' => true]);
        $admin = $this->staff();
        $payload = ['name' => $product->name, 'slug' => $product->slug, 'sku' => $product->sku, 'product_category_id' => $product->product_category_id,
            'price' => 300, 'stock_quantity' => 10, 'availability' => 'in_stock', 'status' => 'published'];

        $this->actingAs($admin)->put(route('admin.products.update', $product), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertModelExists($variant);

        $this->actingAs($admin)->put(route('admin.products.update', $product), $payload + ['sync_variants' => '1'])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertModelMissing($variant);
    }

    public function test_archive_restore_and_delete_image(): void
    {
        Storage::fake('public');
        $product = $this->product();
        $path = UploadedFile::fake()->image('a.jpg')->store('images/uploads/products', 'public');
        $image = $product->images()->create(['path' => $path, 'alt' => 'A']);
        $admin = $this->staff();

        $this->actingAs($admin)->delete(route('admin.product-images.destroy', $image))->assertRedirect();
        $this->assertModelMissing($image);
        Storage::disk('public')->assertMissing($path);

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))->assertRedirect(route('admin.products.index'));
        $this->assertSoftDeleted($product);
        $this->assertSame('archived', Product::withTrashed()->find($product->id)->status);

        $this->actingAs($admin)->post(route('admin.products.restore', $product))->assertRedirect();
        $restored = Product::find($product->id);
        $this->assertNotNull($restored);
        $this->assertSame('draft', $restored->status);
    }

    public function test_seeded_images_are_never_deleted_from_disk(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('images/optimized/oil.webp', 'x');
        $image = $this->product()->images()->create(['path' => 'images/optimized/oil.webp']);
        $this->actingAs($this->staff())->delete(route('admin.product-images.destroy', $image));
        $this->assertModelMissing($image);
        Storage::disk('public')->assertExists('images/optimized/oil.webp');
        $this->assertSame(0, ProductImage::count());
    }
}
