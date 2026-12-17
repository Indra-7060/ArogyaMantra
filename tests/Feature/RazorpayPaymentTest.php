<?php

namespace Tests\Feature;

use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentWebhookEvent;
use App\Models\Product;
use App\Models\Refund;
use App\Models\User;
use App\Services\Payments\RazorpayPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Razorpay integration — MOCKED. Every Razorpay API response here is faked with Http::fake();
 * no request reaches Razorpay and the keys below are obviously fake test fixtures, not real credentials.
 * Real Test Mode transactions still need the client's keys (see RAZORPAY_SETUP.md).
 */
class RazorpayPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private const KEY_ID = 'rzp_test_FAKEKEYFORTESTS';

    private const KEY_SECRET = 'fake_key_secret_for_tests_only';

    private const WEBHOOK_SECRET = 'fake_webhook_secret_for_tests_only';

    private const API = 'https://api.razorpay.com/v1/';

    /** Id the mocked "create order" endpoint returns next. */
    private string $nextRzpOrderId = 'order_TEST123';

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests(); // any un-faked call to Razorpay fails the test
        $this->configureRazorpay();
        // Mocked POST /orders: echoes the amount/currency/receipt it was sent.
        Http::fake([self::API.'orders' => fn (HttpRequest $request) => Http::response([
            'id' => $this->nextRzpOrderId, 'entity' => 'order', 'amount' => $request['amount'], 'currency' => $request['currency'],
            'receipt' => $request['receipt'], 'status' => 'created',
        ])]);
    }

    private function configureRazorpay(bool $on = true): void
    {
        config(['payments.razorpay.mode' => 'test',
            'payments.razorpay.key_id' => $on ? self::KEY_ID : null,
            'payments.razorpay.key_secret' => $on ? self::KEY_SECRET : null,
            'payments.razorpay.webhook_secret' => $on ? self::WEBHOOK_SECRET : null]);
    }

    private function product(): Product
    {
        return Product::published()->where('availability', 'in_stock')->whereDoesntHave('variants')
            ->where('stock_quantity', '>=', 5)->orderByDesc('price')->firstOrFail();
    }

    private function payload(array $overrides = []): array
    {
        return array_replace_recursive([
            'customer_name' => 'Test Customer', 'email' => 'test.customer@example.test', 'phone' => '9876543210',
            'shipping' => ['name' => 'Test Customer', 'phone' => '9876543210', 'line1' => '12 Test Lane', 'city' => 'Pune', 'state' => 'Maharashtra', 'postcode' => '411028'],
            'billing_same' => '1', 'payment_method' => 'online', 'terms' => '1',
        ], $overrides);
    }

    /** Places an online order through the real checkout with a mocked Razorpay order. */
    private function placeOnlineOrder(int $qty = 1, string $rzpOrderId = 'order_TEST123'): Order
    {
        $this->nextRzpOrderId = $rzpOrderId;
        $this->postJson('/cart/add', ['product_id' => $this->product()->id, 'quantity' => $qty])->assertOk();
        $this->post('/checkout', $this->payload())->assertRedirect();

        return Order::latest('id')->firstOrFail();
    }

    private function paymentEntity(Order $order, array $overrides = []): array
    {
        return array_merge(['id' => 'pay_TEST001', 'entity' => 'payment', 'order_id' => 'order_TEST123',
            'amount' => (int) round((float) $order->grand_total * 100), 'currency' => 'INR', 'status' => 'captured', 'method' => 'upi'], $overrides);
    }

    private function signature(string $orderId, string $paymentId): string
    {
        return hash_hmac('sha256', $orderId.'|'.$paymentId, self::KEY_SECRET);
    }

    private function verify(Order $order, string $paymentId = 'pay_TEST001', ?string $signature = null, string $rzpOrderId = 'order_TEST123')
    {
        return $this->postJson(route('payment.verify', $order), [
            'razorpay_payment_id' => $paymentId, 'razorpay_order_id' => $rzpOrderId,
            'razorpay_signature' => $signature ?? $this->signature($rzpOrderId, $paymentId), 'token' => $order->access_token,
        ]);
    }

    private function webhook(array $body, ?string $eventId = 'evt_TEST1', ?string $signature = null)
    {
        $raw = json_encode($body);

        return $this->call('POST', '/webhooks/razorpay', [], [], [], array_filter([
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => $signature ?? hash_hmac('sha256', $raw, self::WEBHOOK_SECRET),
            'HTTP_X_RAZORPAY_EVENT_ID' => $eventId,
        ]), $raw);
    }

    private function paymentEvent(string $event, array $payment): array
    {
        return ['entity' => 'event', 'event' => $event, 'payload' => ['payment' => ['entity' => $payment]], 'created_at' => time()];
    }

    /* ------------------------------------------------------------- configuration */

    public function test_configuration_missing_hides_online_payment_and_keeps_cod(): void
    {
        $this->configureRazorpay(false);
        $this->postJson('/cart/add', ['product_id' => $this->product()->id])->assertOk();

        $this->get('/checkout')->assertOk()->assertDontSee('value="online"', false)->assertSee('Online payment (UPI, cards, net banking) is not available');
        $this->post('/checkout', $this->payload())->assertSessionHasErrors('payment_method');
        $this->assertSame(0, Order::count());
        Http::assertNothingSent();

        $this->post('/checkout', $this->payload(['payment_method' => 'cod']))->assertRedirect();
        $this->assertSame('cod', Order::firstOrFail()->payment_method);
    }

    public function test_configuration_present_offers_online_payment_without_exposing_secrets(): void
    {
        $this->postJson('/cart/add', ['product_id' => $this->product()->id])->assertOk();

        $this->get('/checkout')->assertOk()->assertSee('value="online"', false)->assertDontSee(self::KEY_SECRET);
    }

    public function test_mode_and_key_must_match_and_test_mode_is_refused_in_production(): void
    {
        config(['payments.razorpay.mode' => 'live']); // test key with live mode
        $this->assertFalse(app(RazorpayPaymentService::class)->gateway()->isConfigured());

        config(['payments.razorpay.mode' => 'test']);
        $this->app['env'] = 'production';
        $this->assertFalse(app(RazorpayPaymentService::class)->gateway()->isConfigured());

        // The owner can explicitly allow test-mode payments on the live site.
        config(['payments.razorpay.allow_test_on_production' => true]);
        $this->assertTrue(app(RazorpayPaymentService::class)->gateway()->isConfigured());
        config(['payments.razorpay.allow_test_on_production' => false]);
        $this->app['env'] = 'testing';
        $this->assertTrue(app(RazorpayPaymentService::class)->gateway()->isConfigured());
    }

    /* ------------------------------------------------------------- order creation */

    public function test_online_checkout_creates_pending_order_and_razorpay_order(): void
    {
        $product = $this->product();
        $stock = $product->stock_quantity;
        $order = $this->placeOnlineOrder(2);
        $payment = $order->payments()->firstOrFail();

        $this->assertSame(['pending', 'pending', 'online'], [$order->status, $order->payment_status, $order->payment_method]);
        $this->assertSame('order_TEST123', $payment->gateway_order_id);
        $this->assertSame('razorpay', $payment->gateway);
        $this->assertSame('test', $payment->gateway_mode);
        $this->assertNotNull($order->payment_expires_at);
        $this->assertSame($stock - 2, $product->fresh()->stock_quantity); // reserved once
        Http::assertSent(fn (HttpRequest $r) => $r->url() === self::API.'orders'
            && $r['amount'] === (int) round((float) $order->grand_total * 100) && $r['currency'] === 'INR' && $r['receipt'] === $order->order_number);

        // The payment page passes only public values to Razorpay Checkout.
        $this->get(route('payment.show', ['order' => $order, 'token' => $order->access_token]))->assertOk()
            ->assertSee('order_TEST123')->assertSee(self::KEY_ID)->assertDontSee(self::KEY_SECRET)->assertDontSee(self::WEBHOOK_SECRET);
        $this->getJson('/cart/data')->assertJsonPath('totals.count', 0);
    }

    public function test_razorpay_order_creation_failure_cancels_order_and_keeps_cart(): void
    {
        $product = $this->product();
        $stock = $product->stock_quantity;
        Http::swap(new Factory); // drop the successful setUp stub
        Http::preventStrayRequests();
        Http::fake([self::API.'orders' => Http::response(['error' => ['code' => 'BAD_REQUEST_ERROR', 'description' => 'Authentication failed']], 401)]);
        $this->postJson('/cart/add', ['product_id' => $product->id])->assertOk();

        $this->post('/checkout', $this->payload())->assertRedirect()->assertSessionHas('error');

        $order = Order::firstOrFail();
        $this->assertSame('cancelled', $order->status);
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame($stock, $product->fresh()->stock_quantity); // stock returned
        $this->getJson('/cart/data')->assertJsonPath('totals.count', 1); // cart untouched
    }

    /* ------------------------------------------------------------- verification */

    public function test_valid_signature_and_captured_payment_marks_order_paid_once(): void
    {
        $order = $this->placeOnlineOrder();
        Http::fake([self::API.'payments/pay_TEST001' => Http::response($this->paymentEntity($order))]);

        $this->verify($order)->assertOk()->assertJsonPath('status', 'paid');
        $this->verify($order)->assertOk()->assertJsonPath('status', 'paid'); // repeat is harmless

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertNull($order->payment_expires_at);
        $this->assertSame(1, Payment::where('order_id', $order->id)->where('status', 'paid')->count());
        $this->assertSame('pay_TEST001', $order->payments()->first()->transaction_id);
        $this->assertSame(1, InventoryMovement::where('reference', $order->order_number)->count()); // no second deduction
    }

    public function test_invalid_signature_is_rejected(): void
    {
        $order = $this->placeOnlineOrder();

        $this->verify($order, signature: str_repeat('a', 64))->assertStatus(422);

        $this->assertSame('pending', $order->fresh()->payment_status);
        Http::assertNotSent(fn (HttpRequest $r) => str_contains($r->url(), 'payments/'));
    }

    public function test_amount_mismatch_is_rejected(): void
    {
        $order = $this->placeOnlineOrder();
        Http::fake([self::API.'payments/pay_TEST001' => Http::response($this->paymentEntity($order, ['amount' => 100]))]);

        $this->verify($order)->assertStatus(422);
        $this->assertSame('pending', $order->fresh()->payment_status);
        $this->assertStringContainsString('NOT accepted', $order->fresh()->admin_notes);
    }

    public function test_currency_mismatch_is_rejected(): void
    {
        $order = $this->placeOnlineOrder();
        Http::fake([self::API.'payments/pay_TEST001' => Http::response($this->paymentEntity($order, ['currency' => 'USD']))]);

        $this->verify($order)->assertStatus(422);
        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_wrong_razorpay_order_id_is_rejected(): void
    {
        $order = $this->placeOnlineOrder();

        $this->verify($order, rzpOrderId: 'order_SOMEONEELSE')->assertStatus(422);
        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_order_cannot_be_verified_without_owner_or_token(): void
    {
        $order = $this->placeOnlineOrder();

        $this->postJson(route('payment.verify', $order), ['razorpay_payment_id' => 'pay_X', 'razorpay_order_id' => 'order_TEST123', 'razorpay_signature' => 'ab', 'token' => 'wrong'])->assertNotFound();
        $this->get(route('payment.show', ['order' => $order, 'token' => 'wrong']))->assertNotFound();
    }

    public function test_authorized_payment_is_captured_by_server_before_marking_paid(): void
    {
        $order = $this->placeOnlineOrder();
        Http::fake([
            self::API.'payments/pay_TEST001/capture' => Http::response($this->paymentEntity($order)),
            self::API.'payments/pay_TEST001' => Http::response($this->paymentEntity($order, ['status' => 'authorized'])),
        ]);

        $this->verify($order)->assertOk()->assertJsonPath('status', 'paid');
        Http::assertSent(fn (HttpRequest $r) => str_ends_with($r->url(), '/capture'));
        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    /* ------------------------------------------------------------- failure, cancel, retry */

    public function test_failed_payment_is_not_marked_paid_and_customer_can_retry(): void
    {
        $order = $this->placeOnlineOrder();
        Http::fake([
            self::API.'payments/pay_FAIL1' => Http::response($this->paymentEntity($order, ['id' => 'pay_FAIL1', 'status' => 'failed', 'error_code' => 'BAD_REQUEST_ERROR', 'error_description' => 'Card declined'])),
            self::API.'payments/pay_TEST001' => Http::response($this->paymentEntity($order)),
        ]);

        // Browser report is stored as information only.
        $this->postJson(route('payment.failed', $order), ['code' => 'BAD_REQUEST_ERROR', 'description' => 'Card declined', 'payment_id' => 'pay_FAIL1', 'token' => $order->access_token])->assertOk();
        $this->assertSame('pending', $order->fresh()->payment_status);

        // A verified failure marks the payment failed but keeps the order payable.
        $this->verify($order, 'pay_FAIL1')->assertStatus(422)->assertJsonPath('status', 'failed');
        $this->assertSame('failed', $order->fresh()->payment_status);
        $this->get(route('payment.show', ['order' => $order, 'token' => $order->access_token]))->assertOk()->assertSee('order_TEST123');

        // Retry on the same Razorpay order succeeds; no second internal order.
        $this->verify($order)->assertOk()->assertJsonPath('status', 'paid');
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame(1, Order::count());
        Http::assertNotSent(fn (HttpRequest $r) => $r->url() === self::API.'orders'); // the retry reused the same Razorpay order
        $this->assertSame('order_TEST123', $order->payments()->first()->gateway_order_id);
        $this->assertCount(2, $order->payments()->first()->payload['failed_attempts']);
    }

    public function test_customer_cancelling_checkout_returns_stock_and_cart(): void
    {
        $product = $this->product();
        $stock = $product->stock_quantity;
        $order = $this->placeOnlineOrder(2);
        Http::fake([self::API.'orders/order_TEST123/payments' => Http::response(['entity' => 'collection', 'count' => 0, 'items' => []])]);

        $this->post(route('payment.cancel', $order), ['token' => $order->access_token])->assertRedirect(route('cart.index'));

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($stock, $product->fresh()->stock_quantity);
        $this->getJson('/cart/data')->assertJsonPath('totals.count', 2);
    }

    public function test_cancel_is_refused_when_razorpay_shows_the_order_paid(): void
    {
        $order = $this->placeOnlineOrder();
        Http::fake([self::API.'orders/order_TEST123/payments' => Http::response(['items' => [$this->paymentEntity($order)]])]);

        $this->post(route('payment.cancel', $order), ['token' => $order->access_token])->assertRedirect();

        $this->assertSame(['pending', 'paid'], [$order->fresh()->status, $order->fresh()->payment_status]);
    }

    public function test_duplicate_payment_on_paid_order_is_recorded_and_flagged(): void
    {
        $order = $this->placeOnlineOrder();
        $service = app(RazorpayPaymentService::class);
        $payment = $service->paymentFor($order);
        $service->markPaid($payment, $this->paymentEntity($order), 'test');
        $service->markPaid($payment->fresh(), $this->paymentEntity($order, ['id' => 'pay_TEST002']), 'test');
        $service->markPaid($payment->fresh(), $this->paymentEntity($order, ['id' => 'pay_TEST002']), 'test'); // same duplicate again

        $this->assertSame(2, Payment::where('order_id', $order->id)->where('status', 'paid')->count());
        $this->assertStringContainsString('DUPLICATE Razorpay payment pay_TEST002', $order->fresh()->admin_notes);
    }

    public function test_unpaid_order_expires_and_returns_stock_but_paid_one_is_kept(): void
    {
        $product = $this->product();
        $stock = $product->stock_quantity;
        $unpaid = $this->placeOnlineOrder(1, 'order_UNPAID');
        $paid = $this->placeOnlineOrder(1, 'order_PAIDLATE');
        Order::whereKey([$unpaid->id, $paid->id])->update(['payment_expires_at' => now()->subMinute()]);
        Http::fake([
            self::API.'orders/order_UNPAID/payments' => Http::response(['items' => []]),
            self::API.'orders/order_PAIDLATE/payments' => Http::response(['items' => [$this->paymentEntity($paid, ['order_id' => 'order_PAIDLATE'])]]),
        ]);

        $this->artisan('payments:expire-unpaid')->assertSuccessful();

        $this->assertSame('cancelled', $unpaid->fresh()->status);
        $this->assertSame(['pending', 'paid'], [$paid->fresh()->status, $paid->fresh()->payment_status]);
        $this->assertSame($stock - 1, $product->fresh()->stock_quantity); // only the paid order holds stock
    }

    /* ------------------------------------------------------------- webhooks */

    public function test_webhook_with_invalid_signature_is_rejected(): void
    {
        $order = $this->placeOnlineOrder();

        $this->webhook($this->paymentEvent('payment.captured', $this->paymentEntity($order)), signature: 'bad')->assertStatus(400);
        $this->assertSame('pending', $order->fresh()->payment_status);
        $this->assertSame(0, PaymentWebhookEvent::count());
    }

    public function test_webhook_payment_captured_marks_order_paid(): void
    {
        $order = $this->placeOnlineOrder();

        $this->webhook($this->paymentEvent('payment.captured', $this->paymentEntity($order)))->assertOk()->assertJsonPath('status', 'processed');

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame('processed', PaymentWebhookEvent::firstOrFail()->status);
    }

    public function test_duplicate_webhook_is_processed_once(): void
    {
        $order = $this->placeOnlineOrder();
        $event = $this->paymentEvent('payment.captured', $this->paymentEntity($order));

        $this->webhook($event)->assertOk()->assertJsonPath('status', 'processed');
        $this->webhook($event)->assertOk()->assertJsonPath('status', 'duplicate');

        $this->assertSame(1, PaymentWebhookEvent::count());
        $this->assertSame(1, Payment::where('order_id', $order->id)->where('status', 'paid')->count());
    }

    public function test_delayed_webhook_after_browser_verification_changes_nothing(): void
    {
        $order = $this->placeOnlineOrder();
        Http::fake([self::API.'payments/pay_TEST001' => Http::response($this->paymentEntity($order))]);
        $this->verify($order)->assertOk();

        // Late failure for an earlier attempt, then the capture event: neither may disturb the paid order.
        $this->webhook($this->paymentEvent('payment.failed', $this->paymentEntity($order, ['id' => 'pay_OLD', 'status' => 'failed'])), 'evt_A')->assertOk();
        $this->webhook($this->paymentEvent('payment.captured', $this->paymentEntity($order)), 'evt_B')->assertOk();

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame(1, Payment::where('order_id', $order->id)->where('status', 'paid')->count());
    }

    public function test_payment_captured_after_order_expired_is_recorded_and_flagged_for_refund(): void
    {
        $order = $this->placeOnlineOrder();
        Order::whereKey($order->id)->update(['payment_expires_at' => now()->subMinute()]);
        Http::fake([self::API.'orders/order_TEST123/payments' => Http::response(['items' => []])]);
        $this->artisan('payments:expire-unpaid')->assertSuccessful();

        $this->webhook($this->paymentEvent('payment.captured', $this->paymentEntity($order)))->assertOk();

        $order->refresh();
        $this->assertSame(['cancelled', 'paid'], [$order->status, $order->payment_status]);
        $this->assertStringContainsString('arrived AFTER this order was cancelled', $order->admin_notes);
    }

    public function test_webhook_with_mismatched_amount_does_not_mark_paid(): void
    {
        $order = $this->placeOnlineOrder();

        $this->webhook($this->paymentEvent('payment.captured', $this->paymentEntity($order, ['amount' => 100])))->assertOk()->assertJsonPath('status', 'ignored');
        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_webhook_payment_failed_marks_payment_failed_but_not_paid(): void
    {
        $order = $this->placeOnlineOrder();
        $failed = $this->paymentEntity($order, ['status' => 'failed', 'error_code' => 'BAD_REQUEST_ERROR', 'error_description' => 'Payment declined by bank']);

        $this->webhook($this->paymentEvent('payment.failed', $failed))->assertOk()->assertJsonPath('status', 'processed');

        $order->refresh();
        $this->assertSame('failed', $order->payment_status);
        $this->assertNotSame('cancelled', $order->status); // the customer can still retry
        $this->assertStringContainsString('Payment declined by bank', (string) Payment::where('order_id', $order->id)->value('failure_reason'));
    }

    public function test_webhook_order_paid_marks_order_paid(): void
    {
        $order = $this->placeOnlineOrder();
        $body = $this->paymentEvent('order.paid', $this->paymentEntity($order));
        $body['payload']['order'] = ['entity' => ['id' => 'order_TEST123', 'entity' => 'order', 'status' => 'paid',
            'amount' => (int) round((float) $order->grand_total * 100), 'amount_paid' => (int) round((float) $order->grand_total * 100), 'currency' => 'INR']];

        $this->webhook($body)->assertOk()->assertJsonPath('status', 'processed');

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame('pay_TEST001', Payment::where('order_id', $order->id)->value('transaction_id'));
    }

    public function test_webhook_payment_authorized_alone_does_not_mark_paid(): void
    {
        config(['payments.razorpay.capture_authorized' => false]);
        $order = $this->placeOnlineOrder();

        $this->webhook($this->paymentEvent('payment.authorized', $this->paymentEntity($order, ['status' => 'authorized'])))->assertOk();

        $this->assertSame('pending', $order->fresh()->payment_status);
        Http::assertNotSent(fn (HttpRequest $r) => str_contains($r->url(), '/capture'));
    }

    public function test_webhook_payment_authorized_is_paid_only_after_server_capture_succeeds(): void
    {
        $order = $this->placeOnlineOrder();
        Http::fake([self::API.'payments/pay_TEST001/capture' => Http::response($this->paymentEntity($order, ['status' => 'captured']))]);

        $this->webhook($this->paymentEvent('payment.authorized', $this->paymentEntity($order, ['status' => 'authorized'])))->assertOk();

        $this->assertSame('paid', $order->fresh()->payment_status);
        Http::assertSent(fn (HttpRequest $r) => str_ends_with($r->url(), 'payments/pay_TEST001/capture'));
    }

    public function test_already_paid_order_is_not_downgraded_by_failed_or_late_events(): void
    {
        $order = $this->placeOnlineOrder();
        $this->webhook($this->paymentEvent('payment.captured', $this->paymentEntity($order)), 'evt_1')->assertOk();

        // Failure for the same payment, then a late "authorized" for it: neither may change anything or call Razorpay.
        $this->webhook($this->paymentEvent('payment.failed', $this->paymentEntity($order, ['status' => 'failed', 'error_description' => 'late'])), 'evt_2')->assertOk();
        $this->webhook($this->paymentEvent('payment.authorized', $this->paymentEntity($order, ['status' => 'authorized'])), 'evt_3')->assertOk();

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame(1, Payment::where('order_id', $order->id)->count());
        $this->assertSame('paid', Payment::where('order_id', $order->id)->value('status'));
        Http::assertNotSent(fn (HttpRequest $r) => str_contains($r->url(), '/payments/'));
    }

    public function test_malformed_webhook_payload_is_rejected_without_changes(): void
    {
        $order = $this->placeOnlineOrder();

        foreach (['not json at all', '{"payload":{}}', '{"event":"payment.captured"}', '[]'] as $i => $raw) {
            // Correctly signed, so only the body shape is wrong.
            $this->call('POST', '/webhooks/razorpay', [], [], [], [
                'CONTENT_TYPE' => 'application/json', 'HTTP_X_RAZORPAY_EVENT_ID' => "evt_bad{$i}",
                'HTTP_X_RAZORPAY_SIGNATURE' => hash_hmac('sha256', $raw, self::WEBHOOK_SECRET),
            ], $raw)->assertStatus(400)->assertJsonPath('status', 'malformed');
        }

        // Missing signature header and empty body are rejected as unsigned.
        $this->call('POST', '/webhooks/razorpay', [], [], [], ['CONTENT_TYPE' => 'application/json'], '{"event":"payment.captured","payload":{}}')->assertStatus(400);
        $this->call('POST', '/webhooks/razorpay', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_X_RAZORPAY_SIGNATURE' => 'x'], '')->assertStatus(400);

        $this->assertSame('pending', $order->fresh()->payment_status);
        $this->assertSame(0, PaymentWebhookEvent::count());
    }

    public function test_webhook_with_payment_entity_missing_is_acknowledged_and_ignored(): void
    {
        $order = $this->placeOnlineOrder();

        $this->webhook(['event' => 'payment.captured', 'payload' => []])->assertOk()->assertJsonPath('status', 'ignored');
        $this->webhook(['event' => 'subscription.charged', 'payload' => []], 'evt_other')->assertOk()->assertJsonPath('status', 'ignored');

        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_webhook_without_secret_configured_is_unavailable(): void
    {
        config(['payments.razorpay.webhook_secret' => null]);

        $this->webhook(['event' => 'payment.captured', 'payload' => []], signature: 'x')->assertStatus(503);
    }

    /* ------------------------------------------------------------- refunds */

    private function paidOrder(): Order
    {
        $order = $this->placeOnlineOrder();
        $service = app(RazorpayPaymentService::class);
        $service->markPaid($service->paymentFor($order), $this->paymentEntity($order), 'test');

        return $order->fresh();
    }

    private function admin(): User
    {
        return User::where('role', 'super_admin')->firstOrFail();
    }

    public function test_admin_refund_through_razorpay_is_tracked_until_processed(): void
    {
        $order = $this->paidOrder();
        $payment = $order->payments()->where('status', 'paid')->firstOrFail();
        Http::fake([self::API.'payments/pay_TEST001/refund' => Http::response(['id' => 'rfnd_TEST1', 'entity' => 'refund', 'amount' => 5000, 'payment_id' => 'pay_TEST001', 'status' => 'pending'])]);

        $this->actingAs($this->admin())->post(route('admin.orders.razorpay.refund', $order), ['payment_id' => $payment->id, 'amount' => 50])->assertRedirect()->assertSessionHas('success');

        $refund = Refund::firstOrFail();
        $this->assertSame(['pending', 'rfnd_TEST1', 'razorpay'], [$refund->status, $refund->gateway_refund_id, $refund->gateway]);
        $this->assertSame('paid', $order->fresh()->payment_status); // not "refunded" just because a request was sent

        // Razorpay later confirms it by webhook.
        $this->webhook(['event' => 'refund.processed', 'payload' => ['refund' => ['entity' => ['id' => 'rfnd_TEST1', 'payment_id' => 'pay_TEST001', 'amount' => 5000, 'status' => 'processed']]]], 'evt_R1')->assertOk();
        $this->assertSame('processed', $refund->fresh()->status);
        $this->assertSame('partially_refunded', $order->fresh()->payment_status);

        // Cannot refund more than was captured.
        $this->actingAs($this->admin())->post(route('admin.orders.razorpay.refund', $order), ['payment_id' => $payment->id, 'amount' => (float) $order->grand_total])->assertSessionHasErrors('amount');
        $this->assertSame(1, Refund::count());
    }

    public function test_refund_rejected_by_razorpay_is_marked_failed_and_can_be_retried(): void
    {
        $order = $this->paidOrder();
        $payment = $order->payments()->where('status', 'paid')->firstOrFail();
        Http::fake([self::API.'payments/pay_TEST001/refund' => Http::response(['error' => ['code' => 'BAD_REQUEST_ERROR', 'description' => 'Insufficient balance']], 400)]);

        $this->actingAs($this->admin())->post(route('admin.orders.razorpay.refund', $order), ['payment_id' => $payment->id, 'amount' => 50])->assertSessionHas('error');

        $refund = Refund::firstOrFail();
        $this->assertSame('failed', $refund->status);
        $this->assertStringContainsString('Insufficient balance', $refund->failure_reason);
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertEquals((float) $payment->amount, app(RazorpayPaymentService::class)->refundableOn($payment)); // failed refund does not use up the balance
    }

    public function test_refunds_require_order_access(): void
    {
        $order = $this->paidOrder();
        $customer = User::factory()->create(['role' => 'customer']);

        $status = $this->actingAs($customer)->post(route('admin.orders.razorpay.refund', $order), ['payment_id' => 1, 'amount' => 10])->status();
        $this->assertContains($status, [302, 403, 404]);
        $this->assertSame(0, Refund::count());
        Http::assertNotSent(fn (HttpRequest $r) => str_contains($r->url(), '/refund'));
    }

    /* ------------------------------------------------------------- COD regression */

    public function test_cod_checkout_is_unchanged_with_razorpay_configured(): void
    {
        $product = $this->product();
        $stock = $product->stock_quantity;
        $this->postJson('/cart/add', ['product_id' => $product->id, 'quantity' => 2])->assertOk();

        $this->post('/checkout', $this->payload(['payment_method' => 'cod']))->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(['pending', 'pending', 'cod'], [$order->status, $order->payment_status, $order->payment_method]);
        $this->assertNull($order->payment_expires_at);
        $this->assertNull($order->payments()->first()->gateway);
        $this->assertSame($stock - 2, $product->fresh()->stock_quantity);
        Http::assertNothingSent();
    }
}
