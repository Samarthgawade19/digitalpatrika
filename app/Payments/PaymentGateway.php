<?php

namespace App\Payments;

use App\Models\Order;
use Illuminate\Http\Request;

/**
 * Contract every payment provider implements (Razorpay today; others can be
 * added by implementing this interface and binding it in AppServiceProvider).
 *
 * Rule: an order is only ever marked paid from data the SERVER verified with
 * the provider — never because the browser says the payment succeeded.
 */
interface PaymentGateway
{
    /** Provider key stored on payments.provider (e.g. "razorpay"). */
    public function name(): string;

    /** False when credentials are missing; checkout then shows an honest message. */
    public function isConfigured(): bool;

    /** Create the provider-side order and return what the checkout page needs. */
    public function createOrder(Order $order): GatewayOrder;

    /**
     * Verify the browser callback (signature) AND re-fetch the payment from the
     * provider to confirm its status and amount.
     *
     * @throws PaymentVerificationException
     */
    public function verifyCheckout(Order $order, array $payload): VerifiedPayment;

    /**
     * Validate a webhook's signature and normalise it.
     *
     * @throws PaymentVerificationException on a bad signature
     */
    public function parseWebhook(Request $request): WebhookPayload;
}
