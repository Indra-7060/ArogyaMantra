# Razorpay setup — Arogya Mantra

The Razorpay integration is built and covered by automated tests that use **mocked** Razorpay responses.
It has **not yet been run against Razorpay itself**, because the client's keys have not been provided.
Until the keys are set, the site shows only Cash on Delivery at checkout and explains that online payment is unavailable.

No real key, secret or webhook secret is stored in this project. Never put them in source code, Git, chat or email.

---

## 1. What the client needs to provide

You need two sets of three values: one set for Test Mode (trying payments with no real money) and one for Live Mode (real payments).

| | Test Mode | Live Mode |
| --- | --- | --- |
| Key ID (public, starts `rzp_test_` / `rzp_live_`) | Test Key ID | Live Key ID |
| Key Secret (private) | Test Key Secret | Live Key Secret |
| Webhook Secret (private; you choose it) | Test Webhook Secret | Live Webhook Secret |

Live keys are available only after Razorpay has activated the account (KYC completed).

## 2. Where to find them in the Razorpay Dashboard

Menu names below are as of writing; Razorpay sometimes renames them.

1. Sign in at <https://dashboard.razorpay.com>.
2. Use the **Test Mode / Live Mode** switch at the top of the Dashboard to choose the mode. Keys and webhooks are separate for each mode.
3. **API keys:** go to *Account & Settings → API Keys* and choose *Generate Key* (or *Regenerate*).
   - Copy the **Key ID** and **Key Secret** straight away; the secret is shown only once.
   - Regenerating a key stops the old one from working.
4. **Webhook:** go to *Account & Settings → Webhooks → Add New Webhook*:
   - **Webhook URL:** `https://<your-domain>/webhooks/razorpay` (for example `https://www.example.com/webhooks/razorpay`). It must be a public HTTPS address; Razorpay cannot reach `localhost`.
   - **Secret:** make up a long random string, for example from a password manager. This becomes `RAZORPAY_WEBHOOK_SECRET`.
   - **Active events:** tick `payment.authorized`, `payment.captured`, `payment.failed`, `order.paid`, `refund.created`, `refund.processed` and `refund.failed`.
   - Save it. Create a separate webhook in Test Mode and in Live Mode.
5. **Payment capture (recommended):** under *Account & Settings → Payment capture*, set **automatic capture**. The site will also capture any payment left at "authorized" itself (see `RAZORPAY_CAPTURE_AUTHORIZED` below), so either setting works.

## 3. Putting the keys on the server

Add the values to the server's `.env` file. Never put them in `.env.example`, in Git, or in any file that is committed.

```
PAYMENT_GATEWAY=razorpay      # the online payment provider; razorpay is the only one supported (and the default)
RAZORPAY_MODE=test            # "test" with rzp_test_ keys, "live" with rzp_live_ keys
RAZORPAY_KEY_ID=rzp_test_xxxxxxxxxxxx
RAZORPAY_KEY_SECRET=xxxxxxxxxxxxxxxxxxxx
RAZORPAY_WEBHOOK_SECRET=xxxxxxxxxxxxxxxx
```

Optional settings (the defaults are fine):

```
RAZORPAY_PENDING_MINUTES=30        # how long an unpaid online order holds its stock
RAZORPAY_CAPTURE_AUTHORIZED=true   # the server captures "authorized" payments
```

Safety checks built into the site:

- The mode and the key must match. `RAZORPAY_MODE=live` with an `rzp_test_` key (or the other way round) switches online payment off.
- Test Mode is refused when `APP_ENV=production`, so test payments can never ship real orders. Do Test Mode trials on a local or staging copy of the site.
  - **A staging copy using Test Mode must not have `APP_ENV=production`.** Use `APP_ENV=staging` (or `local`); otherwise online payment is switched off there and checkout offers only Cash on Delivery.
- Only the Key ID reaches the customer's browser. The Key Secret and Webhook Secret stay on the server and are never shown in the admin panel.

## 4. Applying changes to `.env`

After changing any `RAZORPAY_*` value, clear Laravel's configuration cache:

```
php artisan config:clear
```

If the server caches configuration for speed (`php artisan config:cache` in deployment), run `php artisan config:cache` again after editing `.env`.

## 5. The scheduler (required in production)

Unpaid online orders hold their stock for `RAZORPAY_PENDING_MINUTES`. After that, a scheduled job does two things:

- first asks Razorpay whether a payment went through;
- otherwise cancels the order and returns its stock.

The server needs Laravel's scheduler running every minute (one cron line):

```
* * * * * cd /path/to/arogya-mantra && php artisan schedule:run >> /dev/null 2>&1
```

You can also run the job by hand: `php artisan payments:expire-unpaid`.

## 6. Testing in Test Mode (no real money)

Use a staging copy of the site with HTTPS (needed for webhooks), test keys and `RAZORPAY_MODE=test`. The payment page shows a "Razorpay test mode" notice.

1. **Successful payment:**
   - Add a product to the cart, choose *Pay online* at checkout and pay with a Razorpay test card or test UPI ID. Razorpay lists them in its documentation under "Test card details" and "Test UPI"; `success@razorpay` is the success UPI ID at the time of writing.
   - Expected: you land on the order confirmation saying the payment is confirmed.
   - In admin, *Orders → the order* shows Payment = Paid, plus the Razorpay order ID and payment ID.
2. **Failed payment:**
   - Pay with a failing test method (for example the UPI ID `failure@razorpay`, or a test card that Razorpay documents as failing).
   - Expected: an error on the payment page, and the order is not paid.
   - Press *Pay* again and complete the payment successfully. The same order becomes paid; no second order is created.
3. **Closing the payment window:** close the Razorpay pop-up. The page says nothing was charged and lets you try again.
4. **Cancelling:** on the payment page choose *Cancel this order and return to the cart*. The order is cancelled, its stock is returned, and the items go back in the cart.
5. **Expiry:**
   - Leave an online order unpaid for longer than `RAZORPAY_PENDING_MINUTES`, or temporarily set it to 5.
   - Run `php artisan payments:expire-unpaid`. The order is cancelled and its stock returned.
6. **Refund:**
   - On a paid test order, open the admin order page and use *Refund via Razorpay*.
   - The refund shows as *Pending at Razorpay* until Razorpay confirms it, then *Processed*. You can also use *Check status*.
   - To record COD or bank-transfer refunds (no money is sent), use *Record a refund made outside Razorpay*.
7. **Cash on Delivery:** place a COD order and confirm it behaves as before.

## 7. Checking webhook delivery

- **Razorpay Dashboard:** *Account & Settings → Webhooks →* your webhook shows each delivery and the response code the site returned (`POST /webhooks/razorpay`):

  | Code | Meaning | What to do |
  | --- | --- | --- |
  | `200` | Accepted. The body says `processed`, `ignored` (an event or order this site doesn't use, or details that did not match the order) or `duplicate` (already handled). | Nothing. |
  | `400` | Rejected: the `X-Razorpay-Signature` header is missing or does not match, or the body is correctly signed but is not a valid Razorpay event. | Check that `RAZORPAY_WEBHOOK_SECRET` is exactly the secret entered in the Dashboard, then run `php artisan config:clear`. |
  | `429` | Too many requests: the endpoint accepts at most 120 per minute. | Razorpay retries later automatically. |
  | `500` | The event was valid but processing failed on the server (details in `storage/logs/laravel.log`). The event is marked failed in `payment_webhook_events`, and handling it again is safe. | Razorpay retries it automatically; fix the cause from the log if it repeats. |
  | `503` | No webhook secret is set on the server, so the site cannot check signatures. | Set `RAZORPAY_WEBHOOK_SECRET` and run `php artisan config:clear`. |

- **On the site:**
  - Every delivery is stored in the `payment_webhook_events` table: event, status, message and time.
  - **Repeat deliveries:** Razorpay sends every event with a unique ID in the `X-Razorpay-Event-Id` header, and resends the same ID when it retries. The site records that ID in `payment_webhook_events` (one row per ID). A repeat of an already handled event is answered `200` `duplicate` and changes nothing. If the header is ever missing, a fingerprint of the exact body is used instead.
  - Problems are written to `storage/logs/laravel.log` with the order number. Keys, secrets and signatures are never logged.
- If webhooks fail, payments are still confirmed when the customer returns from Razorpay. Staff can also press *Check payment with Razorpay* on the admin order page, and the expiry job checks Razorpay before cancelling anything.

## 8. Going live safely

1. Finish every Test Mode check in section 6 on staging and confirm the results in the admin panel.
2. Confirm the Razorpay account is activated for Live Mode and the settlement bank account is correct.
3. In Live Mode, generate the live keys and create the live webhook (same URL, a new secret, the same events).
4. On the production server set `APP_ENV=production`, `RAZORPAY_MODE=live` and the three live values, then run `php artisan config:clear` (or `config:cache`).
5. Make sure the scheduler cron from section 5 is running.
6. Place one small real order, check it shows as Paid in admin, then refund it from the admin panel and confirm the refund reaches *Processed*.
7. Watch the first days of orders and the webhook log in the Razorpay Dashboard.

Before going live, also make sure the sample product prices and shipping fees have been replaced with real ones (see `PROJECT_STATUS.md`).

## 9. How it works (for developers)

| Step | Where |
| --- | --- |
| Configuration (`RAZORPAY_*`) | `config/payments.php` |
| API client and signature checks | `app/Services/Payments/RazorpayGateway.php` |
| Payment workflow (create, verify, mark paid, failures, webhooks, refunds, expiry) | `app/Services/Payments/RazorpayPaymentService.php` |
| Checkout → pending order + Razorpay order | `CheckoutController@store` |
| Payment page, verify, failed, cancel, webhook | `app/Http/Controllers/RazorpayPaymentController.php`, `resources/views/shop/payment.blade.php` |
| Admin: details, "Check with Razorpay", refunds | `Admin\OrderController`, `resources/views/admin/orders/show.blade.php` |
| Database changes (additive) | `database/migrations/2026_12_15_200000_add_razorpay_payment_tracking.php` |
| Tests (mocked API) | `tests/Feature/RazorpayPaymentTest.php` |

The rules the code follows:

- **When an order counts as paid:** only when Razorpay reports the payment as `captured`. That status comes from Razorpay's API, or from a webhook whose signature has been verified. The browser's success callback only triggers that check.
- **What is checked before marking paid:** the Razorpay order ID, the amount (in paise) and the currency must match the order.
- **No double counting:** marking an order paid is idempotent, a later failure can never overwrite "paid", and a repeat webhook is ignored.
- **Retries:** each internal order has one Razorpay order, and a retry is a new attempt on it.
- **Stock:** stock is reserved when the order is placed, exactly as for COD. It is returned if the order is cancelled or the payment window expires.
- **Payment after cancellation:** a payment that arrives after an order was cancelled is recorded and flagged in the staff notes for a refund. A duplicate payment is handled the same way.
