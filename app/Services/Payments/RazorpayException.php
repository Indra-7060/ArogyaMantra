<?php

namespace App\Services\Payments;

use RuntimeException;

/**
 * A Razorpay API call failed. The message is safe to log and to show staff:
 * it never contains the key secret, the webhook secret or request credentials.
 */
class RazorpayException extends RuntimeException
{
    public function __construct(string $message, public readonly ?string $errorCode = null, public readonly ?int $httpStatus = null)
    {
        parent::__construct($message);
    }
}
