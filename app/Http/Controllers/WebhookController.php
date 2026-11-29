<?php

namespace App\Http\Controllers;

use App\Payments\PaymentGateway;
use App\Payments\PaymentVerificationException;
use App\Services\BillingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Payment provider webhooks. CSRF-exempt by design; authenticity comes from
 * the provider's HMAC signature, and each event id is processed only once.
 */
class WebhookController extends Controller
{
    public function __invoke(Request $request, PaymentGateway $gateway, BillingService $billing): JsonResponse
    {
        try {
            $event = $gateway->parseWebhook($request);
        } catch (PaymentVerificationException) {
            Log::warning('webhook.invalid_signature', ['provider' => $gateway->name(), 'ip' => $request->ip()]);

            return response()->json(['ok' => false], 400);
        }

        $billing->handleWebhook($event);

        return response()->json(['ok' => true]);
    }
}
