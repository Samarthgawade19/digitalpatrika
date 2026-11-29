<?php

namespace App\Payments;

use App\Enums\PaymentStatus;

/** A payment whose authenticity, status and amount were confirmed server-side. */
final readonly class VerifiedPayment
{
    public function __construct(
        public string $providerOrderId,
        public string $providerPaymentId,
        public PaymentStatus $status,
        public int $amount,
        public string $currency,
        public ?string $method = null,
        public ?string $failureReason = null,
        /** Sanitised provider data (never card numbers or secrets). */
        public array $payload = [],
    ) {}
}
