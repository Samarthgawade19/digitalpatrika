<?php

namespace App\Payments;

/** Provider order created for a local order, plus public checkout options. */
final readonly class GatewayOrder
{
    /**
     * @param  array<string, mixed>  $checkout  Data safe to expose to the browser (no secrets).
     */
    public function __construct(
        public string $providerOrderId,
        public int $amount,
        public string $currency,
        public array $checkout = [],
    ) {}
}
