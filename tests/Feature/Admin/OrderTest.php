<?php

namespace Tests\Feature\Admin;

use App\Models\Order;

class OrderTest extends AdminTestCase
{
    public function test_update_status_and_notes(): void
    {
        $order = $this->order($this->product());
        $this->actingAs($this->staff('admin'))->put(route('admin.orders.update', $order), [
            'status' => 'confirmed', 'payment_status' => 'pending', 'admin_notes' => 'Called customer',
        ])->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $this->assertSame('confirmed', $order->status);
        $this->assertSame('Called customer', $order->admin_notes);
    }

    public function test_status_form_cannot_cancel_directly(): void
    {
        $order = $this->order($this->product());
        $this->actingAs($this->staff())->put(route('admin.orders.update', $order), ['status' => 'cancelled', 'payment_status' => 'pending'])->assertSessionHasErrors('status');
        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_cancel_restores_stock(): void
    {
        $product = $this->product(['stock_quantity' => 10]);
        $order = $this->order($product, 3);
        $this->assertSame(7, $product->fresh()->stock_quantity);
        $admin = $this->staff();

        $this->actingAs($admin)->post(route('admin.orders.cancel', $order), ['reason' => 'Customer request'])->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $this->assertSame('cancelled', $order->status);
        $this->assertSame('Customer request', $order->cancellation_reason);
        $this->assertSame(10, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $product->id, 'change' => 3, 'reason' => 'cancellation', 'reference' => $order->order_number, 'user_id' => $admin->id]);

        // Cannot be reopened afterwards.
        $this->actingAs($admin)->put(route('admin.orders.update', $order), ['status' => 'pending', 'payment_status' => 'pending'])->assertSessionHasErrors('status');
    }

    public function test_record_payment_marks_order_paid(): void
    {
        $order = $this->order($this->product(['price' => 250]), 2); // total 500
        $admin = $this->staff('admin');

        $this->actingAs($admin)->post(route('admin.orders.payments', $order), ['method' => 'upi', 'amount' => 200, 'status' => 'paid', 'transaction_id' => 'UTR1'])->assertSessionHasNoErrors();
        $this->assertSame('pending', $order->fresh()->payment_status);

        $this->actingAs($admin)->post(route('admin.orders.payments', $order), ['method' => 'upi', 'amount' => 300, 'status' => 'paid'])->assertSessionHasNoErrors();
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'transaction_id' => 'UTR1', 'status' => 'paid', 'recorded_by' => $admin->id]);
    }

    public function test_shipment_moves_order_status(): void
    {
        $order = $this->order($this->product());
        $admin = $this->staff();
        $this->actingAs($admin)->post(route('admin.orders.shipments', $order), ['carrier' => 'India Post', 'tracking_number' => 'EE123', 'status' => 'shipped'])->assertSessionHasNoErrors();
        $this->assertSame('shipped', $order->fresh()->status);
        $this->assertNotNull($order->shipments()->first()->shipped_at);

        $this->actingAs($admin)->post(route('admin.orders.shipments', $order), ['carrier' => 'India Post', 'tracking_number' => 'EE123', 'status' => 'delivered'])->assertSessionHasNoErrors();
        $this->assertSame('delivered', $order->fresh()->status);
        $this->assertSame(1, $order->shipments()->count());
    }

    public function test_refund_limits_and_payment_status(): void
    {
        $order = $this->order($this->product(['price' => 250]), 2); // total 500
        $order->update(['payment_status' => 'paid']);
        $admin = $this->staff();

        $this->actingAs($admin)->post(route('admin.orders.refunds', $order), ['amount' => 600, 'status' => 'processed'])->assertSessionHasErrors('amount');
        $this->actingAs($admin)->post(route('admin.orders.refunds', $order), ['amount' => 200, 'status' => 'processed'])->assertSessionHasNoErrors();
        $this->assertSame('partially_refunded', $order->fresh()->payment_status);
        $this->actingAs($admin)->post(route('admin.orders.refunds', $order), ['amount' => 301, 'status' => 'processed'])->assertSessionHasErrors('amount');
        $this->actingAs($admin)->post(route('admin.orders.refunds', $order), ['amount' => 300, 'status' => 'processed'])->assertSessionHasNoErrors();
        $this->assertSame('refunded', $order->fresh()->payment_status);
    }

    public function test_search_filters_orders(): void
    {
        $product = $this->product();
        $a = $this->order($product, 1, ['customer_name' => 'Kavita Joshi']);
        $b = $this->order($product, 1, ['customer_name' => 'Rohan Shah']);
        $this->actingAs($this->staff())->get(route('admin.orders.index', ['q' => 'Kavita']))
            ->assertOk()->assertSee($a->order_number)->assertDontSee($b->order_number);
        $this->assertSame(2, Order::count());
    }
}
