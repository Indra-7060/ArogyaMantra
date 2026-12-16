<?php

namespace Tests\Feature\Admin;

class InventoryTest extends AdminTestCase
{
    public function test_adjust_stock_records_movement(): void
    {
        $product = $this->product(['stock_quantity' => 3]);
        $admin = $this->staff('admin');

        $this->actingAs($admin)->post(route('admin.inventory.adjust'), [
            'product_id' => $product->id, 'change' => 7, 'reason' => 'restock', 'note' => 'Batch 12',
        ])->assertSessionHas('success');

        $this->assertSame(10, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $product->id, 'change' => 7, 'balance_after' => 10, 'reason' => 'restock', 'reference' => 'Batch 12', 'user_id' => $admin->id]);
    }

    public function test_stock_cannot_go_negative_and_zero_is_rejected(): void
    {
        $product = $this->product(['stock_quantity' => 2]);
        $admin = $this->staff();

        $this->actingAs($admin)->post(route('admin.inventory.adjust'), ['product_id' => $product->id, 'change' => -5, 'reason' => 'damaged'])->assertSessionHasErrors('change');
        $this->actingAs($admin)->post(route('admin.inventory.adjust'), ['product_id' => $product->id, 'change' => 0, 'reason' => 'damaged'])->assertSessionHasErrors('change');
        $this->assertSame(2, $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('inventory_movements', 0);
    }

    public function test_variant_products_require_a_variant_and_variant_must_belong(): void
    {
        $product = $this->product();
        $variant = $product->variants()->create(['name' => 'Black', 'sku' => 'V-B', 'stock_quantity' => 1, 'is_active' => true]);
        $other = $this->product()->variants()->create(['name' => 'X', 'sku' => 'V-X', 'stock_quantity' => 1, 'is_active' => true]);
        $admin = $this->staff();

        $this->actingAs($admin)->post(route('admin.inventory.adjust'), ['product_id' => $product->id, 'change' => 1, 'reason' => 'restock'])->assertSessionHasErrors('variant_id');
        $this->actingAs($admin)->post(route('admin.inventory.adjust'), ['product_id' => $product->id, 'variant_id' => $other->id, 'change' => 1, 'reason' => 'restock'])->assertSessionHasErrors('variant_id');
        $this->actingAs($admin)->post(route('admin.inventory.adjust'), ['product_id' => $product->id, 'variant_id' => $variant->id, 'change' => 4, 'reason' => 'returned'])->assertSessionHasNoErrors();
        $this->assertSame(5, $variant->fresh()->stock_quantity);
    }
}
