<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Additive only: columns needed to track Razorpay orders, payments, refunds and webhooks.
 * Existing orders, payments and refunds are untouched (all new columns are nullable or defaulted).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Unpaid online orders hold their stock until this time, then are cancelled and the stock returned.
            $table->timestamp('payment_expires_at')->nullable()->after('cancellation_reason');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('gateway_order_id', 64)->nullable()->after('gateway')->index(); // Razorpay order_…
            $table->string('gateway_mode', 10)->nullable()->after('gateway_order_id');      // test / live
            $table->char('currency', 3)->default('INR')->after('amount');
            $table->string('gateway_status', 20)->nullable()->after('status');             // created / authorized / captured / failed (as Razorpay reports it)
            $table->string('failure_code', 64)->nullable()->after('gateway_status');
            $table->string('failure_reason', 500)->nullable()->after('failure_code');
            $table->timestamp('failed_at')->nullable()->after('paid_at');
        });

        Schema::table('refunds', function (Blueprint $table) {
            $table->foreignId('payment_id')->nullable()->after('order_id')->constrained()->nullOnDelete();
            $table->string('gateway', 40)->nullable()->after('status');
            $table->string('gateway_refund_id', 64)->nullable()->unique()->after('gateway'); // Razorpay rfnd_…
            $table->string('failure_reason', 500)->nullable()->after('reference');
        });

        Schema::create('payment_webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('gateway', 40);
            $table->string('event_id', 100);   // Razorpay X-Razorpay-Event-Id (or a hash of the body) — used to ignore re-deliveries
            $table->string('event', 60);
            $table->string('entity_id', 64)->nullable();
            $table->string('status', 20);      // received, processed, ignored, failed
            $table->string('message', 500)->nullable();
            $table->json('payload')->nullable(); // trimmed copy: ids, amounts and statuses only — no card or contact details
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->unique(['gateway', 'event_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_webhook_events');
        Schema::table('refunds', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payment_id');
            $table->dropUnique(['gateway_refund_id']);
            $table->dropColumn(['gateway', 'gateway_refund_id', 'failure_reason']);
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['gateway_order_id']);
            $table->dropColumn(['gateway_order_id', 'gateway_mode', 'currency', 'gateway_status', 'failure_code', 'failure_reason', 'failed_at']);
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('payment_expires_at');
        });
    }
};
