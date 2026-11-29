<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Coupon;
use App\Models\CouponRedemption;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use App\Models\WebhookEvent;
use App\Payments\GatewayOrder;
use App\Payments\PaymentGateway;
use App\Payments\PaymentVerificationException;
use App\Payments\VerifiedPayment;
use App\Payments\WebhookPayload;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Orders, coupons and payment confirmation.
 *
 * - Prices always come from the plans table (never from the request).
 * - An order becomes "paid" only through confirmPayment()/handleWebhook()
 *   with a server-verified payment, a zero-total order, or an admin's manual
 *   payment record — never from a client claim.
 * - Confirmation is idempotent: the browser callback and the webhook may both
 *   arrive; the plan is applied exactly once.
 */
class BillingService
{
    public function __construct(
        private PaymentGateway $gateway,
        private ActivityLogger $activity,
    ) {}

    // ------------------------------------------------------------------
    // Pricing
    // ------------------------------------------------------------------

    /** @return array{subtotal:int, discount:int, total:int, coupon:?Coupon} */
    public function quote(User $user, Plan $plan, ?string $couponCode = null): array
    {
        $subtotal = $plan->price;
        $coupon = filled($couponCode) ? $this->validCoupon($user, $plan, (string) $couponCode) : null;
        $discount = $coupon?->discountFor($subtotal) ?? 0;

        return ['subtotal' => $subtotal, 'discount' => $discount, 'total' => $subtotal - $discount, 'coupon' => $coupon];
    }

    /** @throws ValidationException with a Marathi reason */
    public function validCoupon(User $user, Plan $plan, string $code): Coupon
    {
        $fail = fn (string $key, array $r = []) => throw ValidationException::withMessages(['coupon' => __('billing.coupon.'.$key, $r)]);

        $coupon = Coupon::where('code', strtoupper(trim($code)))->first();
        if (! $coupon || ! $coupon->is_active) {
            $fail('invalid');
        }
        if (($coupon->starts_at && $coupon->starts_at->isFuture()) || ($coupon->ends_at && $coupon->ends_at->isPast())) {
            $fail('expired');
        }
        if ($coupon->plan_id && $coupon->plan_id !== $plan->id) {
            $fail('wrong_plan');
        }
        if ($coupon->min_order_amount && $plan->price < $coupon->min_order_amount) {
            $fail('min_amount', ['amount' => Money::format($coupon->min_order_amount)]);
        }
        if ($coupon->max_redemptions !== null && $coupon->times_redeemed >= $coupon->max_redemptions) {
            $fail('used_up');
        }
        if ($coupon->max_per_user !== null && $coupon->redemptions()->where('user_id', $user->id)->count() >= $coupon->max_per_user) {
            $fail('already_used');
        }

        return $coupon;
    }

    // ------------------------------------------------------------------
    // Orders
    // ------------------------------------------------------------------

    /**
     * Create a pending order for upgrading an invitation to a plan.
     *
     * @return array{order: Order, checkout: ?GatewayOrder}
     */
    public function checkout(User $user, Invitation $invitation, Plan $plan, ?string $couponCode = null): array
    {
        if (! $plan->is_active || $plan->isFree()) {
            throw ValidationException::withMessages(['plan_id' => __('billing.plan_unavailable')]);
        }
        // Only upgrades can be bought (a cheaper plan would remove paid features).
        if ($invitation->plan && $plan->price <= $invitation->plan->price) {
            throw ValidationException::withMessages(['plan_id' => __('billing.not_upgrade')]);
        }

        $quote = $this->quote($user, $plan, $couponCode);

        $order = DB::transaction(function () use ($user, $invitation, $plan, $quote) {
            $order = new Order;
            $order->forceFill([
                'number' => $this->newOrderNumber(),
                'user_id' => $user->id,
                'invitation_id' => $invitation->id,
                'plan_id' => $plan->id,
                'coupon_id' => $quote['coupon']?->id,
                'subtotal' => $quote['subtotal'],
                'discount' => $quote['discount'],
                'total' => $quote['total'],
                'currency' => $plan->currency,
                'status' => OrderStatus::Pending,
                'meta' => ['plan_name' => $plan->name, 'plan_price' => $plan->price, 'validity_days' => $plan->validity_days],
            ])->save();

            return $order;
        });

        $this->activity->log('order.created', $order, ['number' => $order->number, 'total' => $order->total], $user);

        // 100% discount: nothing to collect, no gateway involved.
        if ($order->total === 0) {
            $this->recordPayment($order, 'free', null, 'free-'.$order->number, PaymentStatus::Captured, 0, null, []);
            $this->markPaid($order);

            return ['order' => $order->fresh(), 'checkout' => null];
        }

        return ['order' => $order, 'checkout' => $this->startPayment($order)];
    }

    /** Create (or re-create, for a retry) the provider order. Null when online payment is unavailable. */
    public function startPayment(Order $order): ?GatewayOrder
    {
        if (! in_array($order->status, [OrderStatus::Pending, OrderStatus::Failed], true)) {
            throw ValidationException::withMessages(['order' => __('billing.already_paid')]);
        }
        if (! $this->gateway->isConfigured()) {
            return null;
        }

        $gatewayOrder = $this->gateway->createOrder($order);
        $this->recordPayment($order, $this->gateway->name(), $gatewayOrder->providerOrderId, null, PaymentStatus::Created, $order->total, null, []);

        return $gatewayOrder;
    }

    public function gatewayConfigured(): bool
    {
        return $this->gateway->isConfigured();
    }

    /** Browser callback after checkout: verified with the provider before anything changes. */
    public function confirmPayment(Order $order, array $payload): Order
    {
        try {
            $verified = $this->gateway->verifyCheckout($order, $payload);
        } catch (PaymentVerificationException $e) {
            $this->activity->log('payment.verification_failed', $order, ['reason' => $e->getMessage()]);
            Log::warning('payment.verification_failed', ['order' => $order->number, 'reason' => $e->getMessage()]);
            throw $e;
        }

        return $this->applyVerifiedPayment($order, $verified);
    }

    /** Webhook: signature-verified by the gateway, processed once per event id. */
    public function handleWebhook(WebhookPayload $event): void
    {
        $record = WebhookEvent::where('provider', $this->gateway->name())->where('event_id', $event->eventId)->first();
        if ($record?->processed_at) {
            return; // duplicate delivery
        }

        $record ??= tap(new WebhookEvent)->forceFill([
            'provider' => $this->gateway->name(),
            'event_id' => $event->eventId,
            'type' => $event->type,
            'payload' => $event->raw,
        ]);
        $record->save();

        try {
            if ($event->payment && in_array($event->type, ['payment.captured', 'order.paid', 'payment.failed'], true)) {
                $payment = Payment::where('provider', $this->gateway->name())
                    ->where('provider_order_id', $event->payment->providerOrderId)
                    ->latest('id')->first();

                if ($payment) {
                    $order = $payment->order;
                    if ($event->payment->status === PaymentStatus::Captured
                        && ($event->payment->amount !== $order->total || $event->payment->currency !== $order->currency)) {
                        throw new PaymentVerificationException('Webhook amount does not match the order.');
                    }
                    $this->applyVerifiedPayment($order, $event->payment);
                }
            }
            $record->forceFill(['processed_at' => now(), 'error' => null])->save();
        } catch (\Throwable $e) {
            $record->forceFill(['error' => Str::limit($e->getMessage(), 490)])->save();
            throw $e;
        }
    }

    /** Admin records an offline payment (cash / UPI / bank transfer). */
    public function markPaidManually(Order $order, User $admin, string $reference, ?string $method = null): Order
    {
        if (! $order->status->canTransitionTo(OrderStatus::Paid)) {
            throw ValidationException::withMessages(['reference' => __('billing.cannot_transition')]);
        }

        $this->recordPayment($order, 'manual', null, 'manual-'.$order->number.'-'.Str::lower(Str::random(6)), PaymentStatus::Captured, $order->total, $method ?: 'offline', ['reference' => $reference]);
        $this->markPaid($order);
        $this->activity->log('admin.order_marked_paid', $order, ['number' => $order->number, 'reference' => $reference], $admin);

        return $order->fresh();
    }

    public function cancel(Order $order, User $actor): Order
    {
        $this->transition($order, OrderStatus::Cancelled);
        $this->activity->log('order.cancelled', $order, ['number' => $order->number], $actor);

        return $order;
    }

    // ------------------------------------------------------------------
    // Internals
    // ------------------------------------------------------------------

    private function applyVerifiedPayment(Order $order, VerifiedPayment $verified): Order
    {
        return DB::transaction(function () use ($order, $verified) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            $payment = Payment::where('order_id', $order->id)
                ->where('provider', $this->gateway->name())
                ->where(fn ($q) => $q->where('provider_payment_id', $verified->providerPaymentId)->orWhere(fn ($q) => $q->whereNull('provider_payment_id')->where('provider_order_id', $verified->providerOrderId)))
                ->lockForUpdate()->latest('id')->first()
                ?? $this->recordPayment($order, $this->gateway->name(), $verified->providerOrderId, null, PaymentStatus::Created, $order->total, null, []);

            if ($payment->status !== $verified->status && $payment->status->canTransitionTo($verified->status)) {
                $payment->forceFill([
                    'provider_payment_id' => $verified->providerPaymentId,
                    'status' => $verified->status,
                    'amount' => $verified->amount,
                    'method' => $verified->method,
                    'failure_reason' => $verified->failureReason,
                    'payload' => $verified->payload,
                    'paid_at' => $verified->status === PaymentStatus::Captured ? now() : null,
                ])->save();
            }

            if ($verified->status === PaymentStatus::Captured && ! $order->isPaid()) {
                $this->markPaid($order);
            } elseif ($verified->status === PaymentStatus::Failed && $order->status === OrderStatus::Pending) {
                $this->transition($order, OrderStatus::Failed);
            }

            return $order->fresh();
        });
    }

    private function markPaid(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $this->transition($order, OrderStatus::Paid);
            $order->forceFill(['paid_at' => now()])->save();

            if ($order->coupon_id) {
                $coupon = Coupon::whereKey($order->coupon_id)->lockForUpdate()->first();
                if ($coupon && ! CouponRedemption::where('order_id', $order->id)->exists()) {
                    $redemption = new CouponRedemption(['discount' => $order->discount]);
                    $redemption->forceFill(['coupon_id' => $coupon->id, 'user_id' => $order->user_id, 'order_id' => $order->id])->save();
                    $coupon->increment('times_redeemed');
                }
            }

            $this->applyPlan($order);
        });

        $this->activity->log('order.paid', $order, ['number' => $order->number, 'total' => $order->total]);
    }

    /** Give the invitation the purchased plan and extend its validity. */
    private function applyPlan(Order $order): void
    {
        $invitation = $order->invitation;
        if (! $invitation) {
            return;
        }

        $plan = $order->plan;
        $invitation->plan_id = $plan->id;

        if ($invitation->published_at !== null) {
            $base = $invitation->expires_at && $invitation->expires_at->isFuture() ? $invitation->expires_at : now();
            $invitation->expires_at = $plan->validity_days ? $base->copy()->addDays($plan->validity_days) : null;
        } else {
            $invitation->expires_at = null; // set from the new plan on first publish
        }
        $invitation->save();
    }

    private function transition(Order $order, OrderStatus $next): void
    {
        if ($order->status === $next) {
            return;
        }
        if (! $order->status->canTransitionTo($next)) {
            throw ValidationException::withMessages(['status' => __('billing.cannot_transition')]);
        }
        $order->forceFill(['status' => $next])->save();
    }

    private function recordPayment(Order $order, string $provider, ?string $providerOrderId, ?string $providerPaymentId, PaymentStatus $status, int $amount, ?string $method, array $payload): Payment
    {
        $payment = new Payment;
        $payment->forceFill([
            'order_id' => $order->id,
            'provider' => $provider,
            'provider_order_id' => $providerOrderId,
            'provider_payment_id' => $providerPaymentId,
            'status' => $status,
            'amount' => $amount,
            'currency' => $order->currency,
            'method' => $method,
            'payload' => $payload ?: null,
            'paid_at' => $status === PaymentStatus::Captured ? now() : null,
        ])->save();

        return $payment;
    }

    private function newOrderNumber(): string
    {
        do {
            $number = 'DN-'.now()->format('ymd').'-'.strtoupper(Str::random(6));
        } while (Order::where('number', $number)->exists());

        return $number;
    }
}
