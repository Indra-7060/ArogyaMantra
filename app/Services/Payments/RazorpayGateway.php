<?php

namespace App\Services\Payments;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Thin server-side client for the Razorpay REST API (https://razorpay.com/docs/api/).
 *
 * - Credentials are read from config/payments.php (environment variables) and never leave the server,
 *   except the public key_id, which Razorpay Checkout needs in the browser.
 * - No call is made when the gateway is not configured; nothing here simulates a payment.
 * - Amounts are in paise (integer), as Razorpay requires.
 */
class RazorpayGateway implements PaymentGateway
{
    public const NAME = 'razorpay';

    public function isConfigured(): bool
    {
        return $this->configurationProblem() === null;
    }

    public function configurationProblem(): ?string
    {
        $mode = $this->mode();
        $keyId = (string) config('payments.razorpay.key_id');

        if (! in_array($mode, ['test', 'live'], true)) {
            return 'RAZORPAY_MODE must be "test" or "live".';
        }
        if ($keyId === '' || (string) config('payments.razorpay.key_secret') === '') {
            return 'Razorpay keys have not been configured yet.';
        }
        if (! str_starts_with($keyId, "rzp_{$mode}_")) {
            return "RAZORPAY_MODE is \"{$mode}\" but RAZORPAY_KEY_ID is not a {$mode}-mode key.";
        }
        if ($mode === 'test' && app()->isProduction() && ! config('payments.razorpay.allow_test_on_production')) {
            // Test-mode payments move no real money; accepting them on the live site would ship unpaid orders.
            return 'Razorpay test mode is disabled on the production site.';
        }

        return null;
    }

    public function mode(): string
    {
        return strtolower(trim((string) config('payments.razorpay.mode', 'test')));
    }

    public function isTestMode(): bool
    {
        return $this->mode() !== 'live';
    }

    /** The only credential that may be sent to the browser. */
    public function publicKey(): string
    {
        return (string) config('payments.razorpay.key_id');
    }

    public function currency(): string
    {
        return (string) config('payments.razorpay.currency', 'INR');
    }

    public function webhookConfigured(): bool
    {
        return (string) config('payments.razorpay.webhook_secret') !== '';
    }

    /* ---------------------------------------------------------------- API calls */

    /** POST /orders — creates the Razorpay order the customer pays against. */
    public function createOrder(int $amountPaise, string $receipt, array $notes = []): array
    {
        return $this->send('post', 'orders', [
            'amount' => $amountPaise,
            'currency' => $this->currency(),
            'receipt' => mb_substr($receipt, 0, 40),
            'notes' => $notes,
        ]);
    }

    public function fetchPayment(string $paymentId): array
    {
        return $this->send('get', 'payments/'.rawurlencode($paymentId));
    }

    /** All payment attempts made against a Razorpay order (used to recover from lost callbacks). */
    public function fetchOrderPayments(string $razorpayOrderId): array
    {
        return $this->send('get', 'orders/'.rawurlencode($razorpayOrderId).'/payments')['items'] ?? [];
    }

    public function capturePayment(string $paymentId, int $amountPaise): array
    {
        return $this->send('post', 'payments/'.rawurlencode($paymentId).'/capture', [
            'amount' => $amountPaise,
            'currency' => $this->currency(),
        ]);
    }

    public function refundPayment(string $paymentId, int $amountPaise, string $receipt, array $notes = []): array
    {
        return $this->send('post', 'payments/'.rawurlencode($paymentId).'/refund', [
            'amount' => $amountPaise,
            'receipt' => mb_substr($receipt, 0, 40),
            'notes' => $notes,
        ]);
    }

    /** All refunds of a payment (used to find a refund whose create call timed out, by its receipt). */
    public function fetchPaymentRefunds(string $paymentId): array
    {
        return $this->send('get', 'payments/'.rawurlencode($paymentId).'/refunds')['items'] ?? [];
    }

    public function fetchRefund(string $paymentId, string $refundId): array
    {
        return $this->send('get', 'payments/'.rawurlencode($paymentId).'/refunds/'.rawurlencode($refundId));
    }

    /* ---------------------------------------------------------------- signatures */

    /** Checkout handler signature: HMAC-SHA256("{order_id}|{payment_id}", key_secret). */
    public function verifyPaymentSignature(string $razorpayOrderId, string $paymentId, string $signature): bool
    {
        $secret = (string) config('payments.razorpay.key_secret');
        if ($secret === '' || $razorpayOrderId === '' || $paymentId === '' || $signature === '') {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $razorpayOrderId.'|'.$paymentId, $secret), $signature);
    }

    /** Webhook signature: HMAC-SHA256(raw request body, webhook_secret). */
    public function verifyWebhookSignature(string $rawBody, string $signature): bool
    {
        $secret = (string) config('payments.razorpay.webhook_secret');
        if ($secret === '' || $rawBody === '' || $signature === '') {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $rawBody, $secret), $signature);
    }

    /* ---------------------------------------------------------------- internals */

    protected function client(): PendingRequest
    {
        return Http::baseUrl(rtrim((string) config('payments.razorpay.api_base'), '/'))
            ->withBasicAuth((string) config('payments.razorpay.key_id'), (string) config('payments.razorpay.key_secret'))
            ->acceptJson()
            ->asJson()
            ->timeout((int) config('payments.razorpay.timeout', 20));
    }

    protected function send(string $method, string $path, array $body = []): array
    {
        if (! $this->isConfigured()) {
            throw new RazorpayException('Razorpay is not configured.');
        }

        try {
            /** @var Response $response */
            $response = $method === 'get' ? $this->client()->get($path) : $this->client()->post($path, $body);
        } catch (ConnectionException) {
            throw new RazorpayException('Could not reach Razorpay (network error or timeout).');
        }

        if ($response->failed()) {
            $error = (array) $response->json('error', []);
            throw new RazorpayException(
                'Razorpay returned an error'.(isset($error['description']) ? ': '.mb_substr((string) $error['description'], 0, 200) : ' (HTTP '.$response->status().').'),
                isset($error['code']) ? (string) $error['code'] : null,
                $response->status(),
            );
        }

        $json = $response->json();
        if (! is_array($json)) {
            throw new RazorpayException('Razorpay returned an unexpected response.');
        }

        return $json;
    }
}
