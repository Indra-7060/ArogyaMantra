<?php

namespace App\Services\Payments;

use RuntimeException;

/** A payment response did not match what this order expects (signature, order id, amount or currency). Never marks anything paid. */
class PaymentVerificationException extends RuntimeException {}
