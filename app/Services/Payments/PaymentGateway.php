<?php

namespace App\Services\Payments;

/**
 * Contract for an online payment provider.
 * A gateway is offered at checkout only when isConfigured() is true, and an order is marked paid
 * only after the server has verified the payment with the provider — never on the browser's word.
 */
interface PaymentGateway
{
    public function isConfigured(): bool;

    /** A short, customer-safe reason the gateway cannot be used (null when it is ready). */
    public function configurationProblem(): ?string;
}
