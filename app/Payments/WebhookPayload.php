<?php

namespace App\Payments;

/** Normalised, signature-verified webhook event. */
final readonly class WebhookPayload
{
    public function __construct(
        public string $eventId,
        public string $type,
        public ?VerifiedPayment $payment,
        public array $raw,
    ) {}
}
