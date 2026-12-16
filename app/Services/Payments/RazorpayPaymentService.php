<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentWebhookEvent;
use App\Models\Refund;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Razorpay payment workflow for Arogya Mantra orders.
 *
 * Rules this class enforces:
 *  - An order is marked paid only from a payment Razorpay itself reports as "captured", fetched from the API
 *    or delivered in a signature-verified webhook — never from the browser's success callback alone.
 *  - The Razorpay order id, amount (paise) and currency must match the internal payment record.
 *  - Marking paid is idempotent (row locks + payment-id checks), and a later failure never overwrites "paid".
 *  - Each internal order has one Razorpay order; customer retries are new attempts on the same Razorpay order.
 */
class RazorpayPaymentService
{
    public function __construct(protected RazorpayGateway $gateway, protected OrderService $orders) {}

    public function gateway(): RazorpayGateway
    {
        return $this->gateway;
    }

    /** The internal payment row for an online order (one per order). */
    public function paymentFor(Order $order): ?Payment
    {
        return Payment::where('order_id', $order->id)->where('gateway', RazorpayGateway::NAME)
            ->where('method', 'online')->oldest('id')->first();
    }

    /* ======================================================================== checkout */

    /**
     * Creates the Razorpay order for an internal order (or returns the existing one, so retries reuse it).
     *
     * @throws RazorpayException when Razorpay is unreachable, refuses the request, or answers with a mismatching order
     */
    public function startPayment(Order $order): Payment
    {
        $payment = $this->paymentFor($order) ?? throw new RazorpayException('This order has no online payment record.');
        if ($payment->gateway_order_id) {
            return $payment;
        }

        $amount = $payment->amountInPaise();
        if ($amount < 100) {
            throw new RazorpayException('The order total is below Razorpay’s minimum of ₹1.');
        }

        $remote = $this->gateway->createOrder($amount, $order->order_number, ['order_number' => $order->order_number]);

        if (empty($remote['id']) || (int) ($remote['amount'] ?? -1) !== $amount
            || strtoupper((string) ($remote['currency'] ?? '')) !== $this->gateway->currency()) {
            throw new RazorpayException('Razorpay returned an order that does not match this checkout.');
        }

        $payment->update([
            'gateway_order_id' => (string) $remote['id'],
            'gateway_mode' => $this->gateway->mode(),
            'gateway_status' => (string) ($remote['status'] ?? 'created'),
            'currency' => $this->gateway->currency(),
        ]);
        Log::info('Razorpay order created', ['order' => $order->order_number, 'razorpay_order' => $remote['id'], 'mode' => $this->gateway->mode()]);

        return $payment;
    }

    /**
     * The customer completed Razorpay Checkout. The signature proves the response came from Razorpay;
     * the payment is then fetched from the API and only a "captured" payment marks the order paid.
     *
     * @return string paid | processing | failed
     *
     * @throws PaymentVerificationException|RazorpayException
     */
    public function confirmCheckout(Order $order, string $razorpayOrderId, string $paymentId, string $signature): string
    {
        $payment = $this->paymentFor($order);
        if (! $payment || ! $payment->gateway_order_id || ! hash_equals($payment->gateway_order_id, $razorpayOrderId)) {
            $this->flag($order, "A payment response for another Razorpay order ({$razorpayOrderId}) was submitted for this order and rejected.");
            throw new PaymentVerificationException('This payment does not belong to this order.');
        }
        if (! $this->gateway->verifyPaymentSignature($razorpayOrderId, $paymentId, $signature)) {
            $this->flag($order, "Razorpay payment {$paymentId}: the checkout signature did not verify, so it was not accepted.");
            throw new PaymentVerificationException('The payment response could not be verified.');
        }

        return $this->applyRemotePayment($payment, $this->gateway->fetchPayment($paymentId), 'checkout');
    }

    /**
     * Checks a Razorpay payment entity against the internal record and acts on its status.
     *
     * @return string paid | processing | failed
     *
     * @throws PaymentVerificationException when the order id, amount or currency do not match
     */
    public function applyRemotePayment(Payment $payment, array $remote, string $source): string
    {
        $order = $payment->order;
        $paymentId = (string) ($remote['id'] ?? '');

        $problem = match (true) {
            $paymentId === '' => 'it has no payment id',
            ($remote['order_id'] ?? null) !== $payment->gateway_order_id => 'it belongs to a different Razorpay order',
            (int) ($remote['amount'] ?? -1) !== $payment->amountInPaise() => 'the amount ('.((int) ($remote['amount'] ?? 0) / 100).') does not match the order ('.$payment->amount.')',
            strtoupper((string) ($remote['currency'] ?? '')) !== strtoupper($payment->currency ?: $this->gateway->currency()) => 'the currency ('.($remote['currency'] ?? '?').') does not match',
            default => null,
        };
        if ($problem) {
            $this->flag($order, "Razorpay payment {$paymentId} was NOT accepted: {$problem}.");
            throw new PaymentVerificationException('The payment details do not match this order.');
        }

        // Already recorded as captured (e.g. payment.authorized arriving after payment.captured): nothing to do, no API call.
        if (Payment::where('gateway', RazorpayGateway::NAME)->where('transaction_id', $paymentId)->where('status', 'paid')->exists()) {
            return 'paid';
        }

        $status = (string) ($remote['status'] ?? '');

        if ($status === 'authorized' && config('payments.razorpay.capture_authorized', true)) {
            try {
                $remote = $this->gateway->capturePayment($paymentId, $payment->amountInPaise());
            } catch (RazorpayException $e) {
                // Already captured (by Razorpay auto-capture or a parallel request) — re-read the truth.
                $remote = $this->gateway->fetchPayment($paymentId);
                if (($remote['status'] ?? '') !== 'captured') {
                    throw $e;
                }
            }
            $status = (string) ($remote['status'] ?? '');
        }

        if ($status === 'captured') {
            $this->markPaid($payment, $remote, $source);

            return 'paid';
        }
        if ($status === 'failed') {
            $this->recordFailure($payment, $remote['error_code'] ?? null, $remote['error_description'] ?? null, $paymentId, true, $source);

            return 'failed';
        }

        // created / authorized (manual capture) / refunded edge cases: keep waiting for a capture.
        $payment->forceFill(['gateway_status' => $status ?: null])->save();

        return 'processing';
    }

    /** Marks the order paid from a captured Razorpay payment. Safe to call any number of times. */
    public function markPaid(Payment $payment, array $remote, string $source): void
    {
        $paymentId = (string) $remote['id'];

        DB::transaction(function () use ($payment, $remote, $paymentId, $source) {
            $order = Order::whereKey($payment->order_id)->lockForUpdate()->firstOrFail();
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if (Payment::where('gateway', RazorpayGateway::NAME)->where('transaction_id', $paymentId)->where('status', 'paid')->exists()) {
                return; // this exact payment is already recorded — duplicate callback or webhook
            }

            $details = $this->trimPayment($remote) + ['verified_via' => $source];

            if ($payment->status === 'paid') {
                // A second, different captured payment for the same order: record it and flag it for a refund.
                $order->payments()->create([
                    'method' => 'online', 'gateway' => RazorpayGateway::NAME, 'gateway_order_id' => $payment->gateway_order_id,
                    'gateway_mode' => $payment->gateway_mode, 'transaction_id' => $paymentId,
                    'amount' => ((int) $remote['amount']) / 100, 'currency' => strtoupper((string) $remote['currency']),
                    'status' => 'paid', 'gateway_status' => 'captured', 'paid_at' => now(), 'payload' => $details + ['duplicate' => true],
                ]);
                $order->addAdminNote("DUPLICATE Razorpay payment {$paymentId} received for this order — refund it from the Refunds section.");
                Log::warning('Duplicate Razorpay payment recorded', ['order' => $order->order_number, 'payment' => $paymentId]);

                return;
            }

            $payment->update([
                'status' => 'paid', 'transaction_id' => $paymentId, 'gateway_status' => 'captured', 'paid_at' => now(),
                'payload' => $details + ['failed_attempts' => $payment->payload['failed_attempts'] ?? []],
            ]);

            if ($order->status === 'cancelled') {
                $order->payment_status = 'paid';
                $order->addAdminNote("Razorpay payment {$paymentId} (".money($payment->amount).') arrived AFTER this order was cancelled. Refund it from the Refunds section or contact the customer.');
                Log::warning('Razorpay payment captured for a cancelled order', ['order' => $order->order_number, 'payment' => $paymentId]);

                return;
            }

            if (! in_array($order->payment_status, ['refunded', 'partially_refunded'], true)) {
                $order->payment_status = 'paid';
            }
            $order->payment_expires_at = null;
            $order->save();
            Log::info('Razorpay payment verified', ['order' => $order->order_number, 'payment' => $paymentId, 'via' => $source]);
        });
    }

    /**
     * Records a failed attempt. The customer may retry on the same Razorpay order, so the payment row stays open.
     * $verified = true only for data from Razorpay's API or a signed webhook; browser reports are kept as notes.
     */
    public function recordFailure(Payment $payment, ?string $code, ?string $description, ?string $paymentId, bool $verified, string $source): void
    {
        DB::transaction(function () use ($payment, $code, $description, $paymentId, $verified, $source) {
            $order = Order::whereKey($payment->order_id)->lockForUpdate()->firstOrFail();
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            if ($payment->status === 'paid') {
                return; // a late or out-of-order failure never overwrites a successful payment
            }

            $reason = mb_substr(trim(($description ?: 'Payment failed').($code ? " ({$code})" : '')), 0, 450);
            $payload = $payment->payload ?? [];
            $payload['failed_attempts'] = array_slice(array_merge($payload['failed_attempts'] ?? [], [[
                'payment_id' => $paymentId, 'code' => $code, 'reason' => $description, 'source' => $source,
                'verified' => $verified, 'at' => now()->toIso8601String(),
            ]]), -10);

            $payment->update([
                'failure_code' => $code ? mb_substr($code, 0, 64) : null,
                'failure_reason' => $verified ? $reason : 'Reported by the customer’s browser: '.$reason,
                'failed_at' => now(),
                'gateway_status' => $verified ? 'failed' : $payment->gateway_status,
                'payload' => $payload,
            ]);

            if ($verified && $order->payment_status === 'pending' && $order->status !== 'cancelled') {
                $order->update(['payment_status' => 'failed']); // becomes "paid" if a later retry succeeds
            }
        });
    }

    /**
     * Asks Razorpay for every attempt on the order's Razorpay order and applies the best one.
     * Used by the admin "Check with Razorpay" button, the customer payment page and the expiry job.
     *
     * @return string paid | processing | failed | none
     */
    public function sync(Order $order): string
    {
        $payment = $this->paymentFor($order);
        if (! $payment?->gateway_order_id) {
            return 'none';
        }
        if ($payment->status === 'paid') {
            return 'paid';
        }

        $attempts = collect($this->gateway->fetchOrderPayments($payment->gateway_order_id));
        $best = $attempts->firstWhere('status', 'captured') ?? $attempts->firstWhere('status', 'authorized');
        if ($best) {
            return $this->applyRemotePayment($payment, $best, 'sync');
        }
        if ($failed = $attempts->sortByDesc('created_at')->firstWhere('status', 'failed')) {
            if (($payment->payload['failed_attempts'] ?? null) === null || ! collect($payment->payload['failed_attempts'])->contains('payment_id', $failed['id'])) {
                $this->recordFailure($payment, $failed['error_code'] ?? null, $failed['error_description'] ?? null, $failed['id'] ?? null, true, 'sync');
            }

            return 'failed';
        }

        return 'none';
    }

    /**
     * Cancels unpaid online orders whose payment window has passed, returning their stock.
     * Before cancelling, Razorpay is asked whether a payment went through (lost callback / delayed webhook).
     */
    public function expireUnpaid(?Order $only = null): int
    {
        $query = Order::where('payment_method', 'online')->where('status', 'pending')
            ->whereIn('payment_status', ['pending', 'failed'])
            ->whereNotNull('payment_expires_at')->where('payment_expires_at', '<', now());
        if ($only) {
            $query->whereKey($only->id);
        }

        $cancelled = 0;
        foreach ($query->limit(100)->get() as $order) {
            try {
                if ($this->gateway->isConfigured() && $this->sync($order) === 'paid') {
                    continue;
                }
            } catch (Throwable $e) {
                // Cannot confirm with Razorpay right now — leave the order for the next run rather than risk cancelling a paid order.
                Log::warning('Razorpay check before expiry failed; will retry', ['order' => $order->order_number, 'error' => $e->getMessage()]);

                continue;
            }

            try {
                $this->orders->cancel($order, 'Online payment was not completed in time — cancelled automatically and stock returned.');
                $this->paymentFor($order)?->update(['failure_reason' => 'Payment window expired before a payment was received.']);
                $cancelled++;
            } catch (ValidationException) {
                // Status changed meanwhile (e.g. staff confirmed it) — nothing to do.
            }
        }

        return $cancelled;
    }

    /* ======================================================================== webhooks */

    /**
     * Processes a signature-verified webhook body. Re-deliveries of an event already processed are ignored.
     *
     * @return array{0:string,1:string} [status, message] where status is processed | ignored | duplicate
     */
    public function handleWebhook(array $body, string $eventId): array
    {
        $event = (string) ($body['event'] ?? '');
        $entity = $body['payload']['payment']['entity'] ?? $body['payload']['refund']['entity'] ?? $body['payload']['order']['entity'] ?? [];

        try {
            $record = PaymentWebhookEvent::create([
                'gateway' => RazorpayGateway::NAME, 'event_id' => mb_substr($eventId, 0, 100), 'event' => mb_substr($event, 0, 60),
                'entity_id' => isset($entity['id']) ? mb_substr((string) $entity['id'], 0, 64) : null,
                'status' => 'received', 'payload' => $this->trimEvent($body),
            ]);
        } catch (UniqueConstraintViolationException) {
            $record = PaymentWebhookEvent::where('gateway', RazorpayGateway::NAME)->where('event_id', mb_substr($eventId, 0, 100))->firstOrFail();
            if (in_array($record->status, ['processed', 'ignored'], true)) {
                return ['duplicate', 'Event already processed.'];
            }
            // An earlier delivery failed midway — process it again (every step below is idempotent).
        }

        try {
            [$status, $message] = $this->dispatchWebhook($event, $body);
        } catch (PaymentVerificationException $e) {
            [$status, $message] = ['ignored', 'Rejected: '.$e->getMessage()];
        } catch (Throwable $e) {
            $record->update(['status' => 'failed', 'message' => mb_substr($e->getMessage(), 0, 500)]);

            throw $e; // the controller answers 500 so Razorpay retries later
        }

        $record->update(['status' => $status, 'message' => mb_substr($message, 0, 500), 'processed_at' => now()]);

        return [$status, $message];
    }

    protected function dispatchWebhook(string $event, array $body): array
    {
        if (in_array($event, ['payment.authorized', 'payment.captured', 'payment.failed', 'order.paid'], true)) {
            $remote = $body['payload']['payment']['entity'] ?? null;
            if (! is_array($remote) || empty($remote['id']) || empty($remote['order_id'])) {
                return ['ignored', 'No payment entity in the event.'];
            }
            $payment = Payment::where('gateway', RazorpayGateway::NAME)->where('gateway_order_id', $remote['order_id'])->oldest('id')->first();
            if (! $payment) {
                return ['ignored', 'No Arogya Mantra order for Razorpay order '.$remote['order_id'].'.'];
            }
            if ($event === 'payment.failed') {
                $this->recordFailure($payment, $remote['error_code'] ?? null, $remote['error_description'] ?? null, $remote['id'], true, 'webhook');

                return ['processed', 'Failure recorded for '.$payment->order->order_number.'.'];
            }
            $outcome = $this->applyRemotePayment($payment, $remote, "webhook:{$event}");

            return ['processed', "Payment {$remote['id']} → {$outcome} for ".$payment->order->order_number.'.'];
        }

        if (str_starts_with($event, 'refund.')) {
            $remote = $body['payload']['refund']['entity'] ?? null;
            if (! is_array($remote) || empty($remote['id'])) {
                return ['ignored', 'No refund entity in the event.'];
            }
            $refund = Refund::where('gateway_refund_id', $remote['id'])->first() ?? $this->adoptDashboardRefund($remote);
            if (! $refund) {
                return ['ignored', 'Refund '.$remote['id'].' is for a payment this site does not know.'];
            }
            $this->applyRefundStatus($refund, (string) ($remote['status'] ?? ''), $remote['error_description'] ?? null);

            return ['processed', 'Refund '.$remote['id'].' is '.$refund->fresh()->status.'.'];
        }

        return ['ignored', "Event {$event} is not used by this site."];
    }

    /** A refund made directly in the Razorpay Dashboard: record it so the order shows it. */
    protected function adoptDashboardRefund(array $remote): ?Refund
    {
        $payment = Payment::where('gateway', RazorpayGateway::NAME)->where('transaction_id', $remote['payment_id'] ?? '')->first();
        if (! $payment) {
            return null;
        }

        return Refund::firstOrCreate(['gateway_refund_id' => $remote['id']], [
            'order_id' => $payment->order_id, 'payment_id' => $payment->id, 'gateway' => RazorpayGateway::NAME,
            'amount' => ((int) ($remote['amount'] ?? 0)) / 100, 'status' => 'pending',
            'reason' => 'Refunded from the Razorpay Dashboard', 'reference' => $remote['id'],
        ]);
    }

    /* ======================================================================== refunds */

    /** Most that can still be refunded through Razorpay on a payment (captured amount minus pending and processed refunds). */
    public function refundableOn(Payment $payment): float
    {
        $committed = (float) $payment->refunds()->whereIn('status', ['pending', 'processed'])->sum('amount');

        return max(0, round((float) $payment->amount - $committed, 2));
    }

    /**
     * Refunds through Razorpay. The refund row is written first (status "pending") so a double click
     * cannot refund twice, then Razorpay is called; the final status comes from Razorpay, not from the request.
     */
    public function refund(Order $order, Payment $payment, float $amount, ?string $reason, User $by): Refund
    {
        $refund = DB::transaction(function () use ($order, $payment, $amount, $reason, $by) {
            Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($payment->order_id !== $order->id || ! $payment->isRazorpay() || $payment->status !== 'paid' || ! $payment->transaction_id) {
                throw ValidationException::withMessages(['amount' => 'Only a captured Razorpay payment on this order can be refunded through Razorpay.']);
            }
            $available = $this->refundableOn($payment);
            if ($amount > $available + 0.001) {
                throw ValidationException::withMessages(['amount' => 'At most '.money($available).' can still be refunded on this payment (captured amount minus refunds already made or pending).']);
            }

            return $payment->refunds()->create([
                'order_id' => $order->id, 'amount' => round($amount, 2), 'reason' => $reason, 'status' => 'pending',
                'gateway' => RazorpayGateway::NAME, 'recorded_by' => $by->id,
            ]);
        });

        try {
            $remote = $this->gateway->refundPayment($payment->transaction_id, (int) round($amount * 100), 'RF-'.$refund->id, [
                'order_number' => $order->order_number, 'refund_record' => (string) $refund->id,
            ]);
        } catch (RazorpayException $e) {
            if ($e->httpStatus === null) {
                // No answer: Razorpay may or may not have created it. Keep it pending (so it is not repeated) until checked.
                $refund->update(['failure_reason' => 'No response from Razorpay. Use “Check status” before trying again.']);
            } else {
                $refund->update(['status' => 'failed', 'failure_reason' => mb_substr($e->getMessage(), 0, 500)]);
            }
            Log::warning('Razorpay refund request failed', ['order' => $order->order_number, 'refund' => $refund->id, 'error' => $e->getMessage()]);

            return $refund->fresh();
        }

        $refund->update(['gateway_refund_id' => (string) $remote['id'], 'reference' => (string) $remote['id']]);
        $this->applyRefundStatus($refund, (string) ($remote['status'] ?? 'pending'), null);

        return $refund->fresh();
    }

    /** Re-reads a refund from Razorpay (or finds it by receipt if the create call never answered). */
    public function refreshRefund(Refund $refund): Refund
    {
        $payment = $refund->payment;
        if (! $payment?->transaction_id || $refund->gateway !== RazorpayGateway::NAME) {
            return $refund;
        }

        if ($refund->gateway_refund_id) {
            $remote = $this->gateway->fetchRefund($payment->transaction_id, $refund->gateway_refund_id);
        } else {
            $remote = collect($this->gateway->fetchPaymentRefunds($payment->transaction_id))->firstWhere('receipt', 'RF-'.$refund->id);
            if (! $remote) {
                $refund->update(['status' => 'failed', 'failure_reason' => 'Razorpay has no record of this refund — it was not created. You can try again.']);

                return $refund->fresh();
            }
            $refund->update(['gateway_refund_id' => (string) $remote['id'], 'reference' => (string) $remote['id']]);
        }
        $this->applyRefundStatus($refund, (string) ($remote['status'] ?? ''), $remote['error_description'] ?? null);

        return $refund->fresh();
    }

    /** Applies Razorpay's refund status. "processed" is final and never downgraded. */
    public function applyRefundStatus(Refund $refund, string $remoteStatus, ?string $error): void
    {
        DB::transaction(function () use ($refund, $remoteStatus, $error) {
            $order = Order::whereKey($refund->order_id)->lockForUpdate()->firstOrFail();
            $refund = Refund::whereKey($refund->id)->lockForUpdate()->firstOrFail();
            if ($refund->status === 'processed') {
                return;
            }

            match ($remoteStatus) {
                'processed' => $refund->update(['status' => 'processed', 'processed_at' => now(), 'failure_reason' => null]),
                'failed' => $refund->update(['status' => 'failed', 'failure_reason' => mb_substr($error ?: 'Razorpay could not process this refund.', 0, 500)]),
                default => $refund->update(['status' => 'pending']), // created / pending: money not yet returned
            };

            $processed = (float) Refund::where('order_id', $order->id)->where('status', 'processed')->sum('amount');
            if ($processed > 0) {
                $order->update(['payment_status' => $processed + 0.001 >= (float) $order->grand_total ? 'refunded' : 'partially_refunded']);
            }
        });
    }

    /* ======================================================================== helpers */

    protected function flag(Order $order, string $message): void
    {
        Log::warning('Razorpay: '.$message, ['order' => $order->order_number]);
        $order->addAdminNote($message);
    }

    /** Only the fields staff need — no card numbers, contact details or tokens are stored. */
    protected function trimPayment(array $remote): array
    {
        return array_intersect_key($remote, array_flip([
            'id', 'order_id', 'amount', 'currency', 'status', 'method', 'captured', 'amount_refunded', 'refund_status',
            'error_code', 'error_description', 'error_reason', 'created_at',
        ]));
    }

    protected function trimEvent(array $body): array
    {
        $out = ['event' => $body['event'] ?? null, 'created_at' => $body['created_at'] ?? null];
        foreach (['payment', 'refund', 'order'] as $key) {
            if (isset($body['payload'][$key]['entity']) && is_array($body['payload'][$key]['entity'])) {
                $out[$key] = array_intersect_key($body['payload'][$key]['entity'], array_flip([
                    'id', 'order_id', 'payment_id', 'amount', 'amount_paid', 'currency', 'status', 'method', 'receipt', 'error_code', 'error_description',
                ]));
            }
        }

        return $out;
    }
}
