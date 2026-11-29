<?php

namespace App\Payments\Razorpay;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Payments\GatewayOrder;
use App\Payments\PaymentGateway;
use App\Payments\PaymentVerificationException;
use App\Payments\VerifiedPayment;
use App\Payments\WebhookPayload;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * Razorpay (https://razorpay.com/docs/api/) via plain HTTPS calls.
 *
 * Checkout verification = HMAC-SHA256(order_id|payment_id, key_secret) AND a
 * server-side fetch of the payment to confirm status, amount and order id.
 * Webhooks are verified with HMAC-SHA256(raw body, webhook_secret).
 */
class RazorpayGateway implements PaymentGateway
{
    private const API = 'https://api.razorpay.com/v1';

    /** Only these provider fields are stored (no card/VPA/contact/email PII). */
    private const KEEP = ['id', 'order_id', 'status', 'method', 'amount', 'currency', 'captured', 'error_code', 'error_description', 'created_at'];

    public function __construct(
        private ?string $keyId,
        private ?string $keySecret,
        private ?string $webhookSecret,
    ) {}

    public function name(): string
    {
        return 'razorpay';
    }

    public function isConfigured(): bool
    {
        return filled($this->keyId) && filled($this->keySecret);
    }

    public function createOrder(Order $order): GatewayOrder
    {
        $response = $this->http()->post('/orders', [
            'amount' => $order->total,
            'currency' => $order->currency,
            'receipt' => $order->number,
            'notes' => ['order_number' => $order->number],
        ])->throw()->json();

        return new GatewayOrder(
            providerOrderId: (string) $response['id'],
            amount: (int) $response['amount'],
            currency: (string) $response['currency'],
            checkout: [
                'key' => $this->keyId, // publishable key id (never the secret)
                'order_id' => $response['id'],
                'amount' => $response['amount'],
                'currency' => $response['currency'],
            ],
        );
    }

    public function verifyCheckout(Order $order, array $payload): VerifiedPayment
    {
        $orderId = (string) ($payload['razorpay_order_id'] ?? '');
        $paymentId = (string) ($payload['razorpay_payment_id'] ?? '');
        $signature = (string) ($payload['razorpay_signature'] ?? '');

        $expectedOrderId = $order->payments()->where('provider', $this->name())->latest('id')->value('provider_order_id');
        if ($orderId === '' || $orderId !== $expectedOrderId) {
            throw new PaymentVerificationException('Order id does not match.');
        }

        $expected = hash_hmac('sha256', $orderId.'|'.$paymentId, (string) $this->keySecret);
        if ($paymentId === '' || ! hash_equals($expected, $signature)) {
            throw new PaymentVerificationException('Invalid payment signature.');
        }

        // Never trust the browser: re-read the payment from Razorpay.
        $payment = $this->http()->get('/payments/'.rawurlencode($paymentId))->throw()->json();

        if (($payment['status'] ?? null) === 'authorized') {
            // Capture if the account is not set to auto-capture.
            $payment = $this->http()->post('/payments/'.rawurlencode($paymentId).'/capture', [
                'amount' => $order->total, 'currency' => $order->currency,
            ])->throw()->json();
        }

        $verified = $this->toVerifiedPayment($payment);

        if ($verified->providerOrderId !== $orderId || $verified->amount !== $order->total || $verified->currency !== $order->currency) {
            throw new PaymentVerificationException('Payment does not match the order.');
        }

        return $verified;
    }

    public function parseWebhook(Request $request): WebhookPayload
    {
        $body = $request->getContent();
        $signature = (string) $request->header('X-Razorpay-Signature');

        if (blank($this->webhookSecret) || ! hash_equals(hash_hmac('sha256', $body, (string) $this->webhookSecret), $signature)) {
            throw new PaymentVerificationException('Invalid webhook signature.');
        }

        $data = json_decode($body, true) ?: [];
        $entity = $data['payload']['payment']['entity'] ?? null;
        $eventId = (string) ($request->header('X-Razorpay-Event-Id') ?: hash('sha256', $body));

        return new WebhookPayload(
            eventId: $eventId,
            type: (string) ($data['event'] ?? 'unknown'),
            payment: is_array($entity) ? $this->toVerifiedPayment($entity) : null,
            raw: ['event' => $data['event'] ?? null, 'payment' => is_array($entity) ? array_intersect_key($entity, array_flip(self::KEEP)) : null],
        );
    }

    private function toVerifiedPayment(array $entity): VerifiedPayment
    {
        $status = match ($entity['status'] ?? null) {
            'captured' => PaymentStatus::Captured,
            'authorized' => PaymentStatus::Authorized,
            'refunded' => PaymentStatus::Refunded,
            'failed' => PaymentStatus::Failed,
            default => PaymentStatus::Created,
        };

        return new VerifiedPayment(
            providerOrderId: (string) ($entity['order_id'] ?? ''),
            providerPaymentId: (string) ($entity['id'] ?? ''),
            status: $status,
            amount: (int) ($entity['amount'] ?? 0),
            currency: (string) ($entity['currency'] ?? ''),
            method: isset($entity['method']) ? (string) $entity['method'] : null,
            failureReason: $entity['error_description'] ?? null,
            payload: array_intersect_key($entity, array_flip(self::KEEP)),
        );
    }

    private function http(): PendingRequest
    {
        return Http::baseUrl(self::API)
            ->withBasicAuth((string) $this->keyId, (string) $this->keySecret)
            ->acceptJson()
            ->timeout(15)
            ->retry(2, 300, throw: false);
    }
}
