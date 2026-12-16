<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Str;
use Tests\TestCase;

/** Shared helpers for admin feature tests (not a test class itself). */
abstract class AdminTestCase extends TestCase
{
    use RefreshDatabase;

    /** True while the test DB holds the empty (unseeded) schema these tests expect. */
    private static bool $emptySchemaReady = false;

    /**
     * Admin tests need an EMPTY database, while other suites (e.g. StorefrontTest) use $seed = true.
     * RefreshDatabase only migrates/seeds once per process, so whichever suite ran first would decide
     * the state for everyone. Instead, this builds its own unseeded schema and leaves the shared flag
     * false, so a seeded suite running afterwards rebuilds (and seeds) the database itself.
     */
    protected function refreshTestDatabase()
    {
        if (! self::$emptySchemaReady || RefreshDatabaseState::$migrated) {
            $this->migrateDatabasesWithoutEvents();
            $this->app[Kernel::class]->setArtisan(null);
            self::$emptySchemaReady = true;
            RefreshDatabaseState::$migrated = false;
        }

        $this->beginDatabaseTransaction();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    protected function staff(string $role = 'super_admin', array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        $user->forceFill(['role' => $role, 'is_active' => true])->save();

        return $user;
    }

    protected function customer(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'customer', 'is_active' => true])->save();

        return $user;
    }

    protected function category(array $attributes = []): ProductCategory
    {
        return ProductCategory::create($attributes + [
            'name' => 'Hair Oils '.Str::random(4), 'slug' => 'hair-oils-'.Str::lower(Str::random(6)),
            'collection' => 'hair-care', 'is_active' => true, 'sort_order' => 0,
        ]);
    }

    protected function product(array $attributes = [], ?ProductCategory $category = null): Product
    {
        $category ??= $this->category();

        return Product::create($attributes + [
            'product_category_id' => $category->id, 'name' => 'Keshya Tail', 'slug' => 'keshya-tail-'.Str::lower(Str::random(6)),
            'sku' => 'AM-'.Str::upper(Str::random(6)), 'price' => 300, 'stock_quantity' => 10, 'manage_stock' => true,
            'availability' => 'in_stock', 'status' => 'published',
        ]);
    }

    /** Creates a pending order for $qty units of $product and deducts stock like checkout does. */
    protected function order(Product $product, int $qty = 2, array $attributes = []): Order
    {
        $address = ['name' => 'Asha Patil', 'line1' => '12 Main Road', 'city' => 'Pune', 'state' => 'Maharashtra', 'postcode' => '411028', 'country' => 'India', 'phone' => '9999999999'];
        $total = (float) $product->price * $qty;
        $order = Order::create($attributes + [
            'order_number' => 'AM'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
            'status' => 'pending', 'payment_status' => 'pending', 'payment_method' => 'cod',
            'customer_name' => 'Asha Patil', 'email' => 'asha@example.com', 'phone' => '9999999999',
            'shipping_address' => $address, 'billing_address' => $address,
            'subtotal' => $total, 'discount_total' => 0, 'shipping_total' => 0, 'grand_total' => $total,
            'access_token' => Str::random(48),
        ]);
        $order->items()->create([
            'product_id' => $product->id, 'product_name' => $product->name, 'sku' => $product->sku,
            'unit_price' => $product->price, 'quantity' => $qty, 'line_total' => $total,
        ]);
        app(OrderService::class)->adjustStock($product, null, -$qty, 'order', $order->order_number);
        $order->payments()->create(['method' => 'cod', 'amount' => $total, 'status' => 'pending']);

        return $order;
    }
}
