<?php

use App\Services\Payments\RazorpayPaymentService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Unpaid online orders: ask Razorpay whether a payment went through, otherwise cancel and return the stock.
// Production needs the scheduler running (cron: * * * * * php artisan schedule:run) — see RAZORPAY_SETUP.md.
Artisan::command('payments:expire-unpaid', function (RazorpayPaymentService $razorpay) {
    $count = $razorpay->expireUnpaid();
    $this->info("Cancelled {$count} unpaid online order(s).");
})->purpose('Cancel online orders whose payment window has passed and return their stock');

Schedule::command('payments:expire-unpaid')->everyFiveMinutes()->withoutOverlapping();
