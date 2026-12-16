<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** Emails the clinic about new orders/enquiries when an notification address is configured in Settings. */
class StaffNotifier
{
    public static function send(string $subject, string $body, ?string $link = null): void
    {
        $to = setting('order_notification_email');
        if (! $to) {
            return;
        }
        try {
            Mail::raw($body.($link ? "\n\nView in admin: {$link}" : ''), fn ($m) => $m->to($to)->subject('[Arogya Mantra] '.$subject));
        } catch (\Throwable $e) {
            Log::warning('Staff notification failed: '.$e->getMessage());
        }
    }
}
