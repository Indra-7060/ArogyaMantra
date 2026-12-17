<?php

return [
    // Active online gateway. Online payment is offered at checkout only when the gateway reports isConfigured().
    'gateway' => env('PAYMENT_GATEWAY', 'razorpay'),

    /*
     * Razorpay. All values come from the environment — never hard-code keys here.
     * Only key_id is ever sent to the browser; key_secret and webhook_secret stay on the server.
     * See RAZORPAY_SETUP.md for where the client obtains each value.
     */
    'razorpay' => [
        // "test" or "live". Must match the key: rzp_test_… keys for test, rzp_live_… keys for live.
        'mode' => env('RAZORPAY_MODE', 'test'),
        'key_id' => env('RAZORPAY_KEY_ID'),
        'key_secret' => env('RAZORPAY_KEY_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),

        // Lets the production site take Razorpay test-mode payments (no real money moves). Off unless set explicitly.
        'allow_test_on_production' => (bool) env('RAZORPAY_ALLOW_TEST_ON_PRODUCTION', false),

        'currency' => 'INR',
        'api_base' => 'https://api.razorpay.com/v1',
        'timeout' => 20,

        // How long an unpaid online order holds its stock before it is cancelled and the stock returned.
        'pending_minutes' => (int) env('RAZORPAY_PENDING_MINUTES', 30),

        // Capture "authorized" payments from the server. Leave on unless the client's Razorpay account is set to
        // auto-capture and they explicitly prefer manual capture in the Razorpay Dashboard.
        'capture_authorized' => (bool) env('RAZORPAY_CAPTURE_AUTHORIZED', true),
    ],
];
