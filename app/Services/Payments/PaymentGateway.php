<?php

namespace App\Services\Payments;

use App\Models\Payment;

interface PaymentGateway
{
    /**
     * Start a payment. Returns a redirect URL the customer is sent to.
     */
    public function initialize(Payment $payment, string $callbackUrl): string;

    /**
     * Verify a payment by its reference; returns true when it succeeded.
     */
    public function verify(Payment $payment): bool;

    /**
     * Whether this gateway is running in dev-mock mode (no API keys set).
     */
    public function isMock(): bool;
}
