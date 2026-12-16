<?php

namespace Tests\Feature\Admin;

use App\Models\ProductCategory;

class CategoryTest extends AdminTestCase
{
    public function test_create_category(): void
    {
        $this->actingAs($this->staff('admin'))->post(route('admin.categories.store'), [
            'name' => 'Hair Wigs', 'collection' => 'wigs-patches', 'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('product_categories', ['slug' => 'hair-wigs', 'collection' => 'wigs-patches', 'is_active' => true, 'sort_order' => 0]);
    }

    public function test_archive_is_blocked_while_published_products_exist(): void
    {
        $category = $this->category();
        $this->product(['status' => 'published'], $category);

        $this->actingAs($this->staff())->delete(route('admin.categories.destroy', $category))->assertSessionHas('error');
        $this->assertNotSoftDeleted($category);
    }

    public function test_archive_and_restore(): void
    {
        $category = $this->category();
        $this->product(['status' => 'draft'], $category);
        $admin = $this->staff();

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))->assertRedirect(route('admin.categories.index'));
        $this->assertSoftDeleted($category);
        $this->actingAs($admin)->get(route('admin.categories.index', ['view' => 'archived']))->assertOk()->assertSee($category->name);

        $this->actingAs($admin)->post(route('admin.categories.restore', $category))->assertRedirect();
        $this->assertNotSoftDeleted($category);
    }

    public function test_reorder(): void
    {
        $a = $this->category(['sort_order' => 0]);
        $b = $this->category(['sort_order' => 1]);
        $this->actingAs($this->staff())->post(route('admin.categories.reorder'), ['order' => [$a->id => 5, $b->id => 2]])->assertSessionHas('success');
        $this->assertSame(5, ProductCategory::find($a->id)->sort_order);
        $this->assertSame(2, ProductCategory::find($b->id)->sort_order);
    }
}
