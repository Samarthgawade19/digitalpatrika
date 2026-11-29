<?php

namespace Tests\Feature\Billing;

use App\Enums\CouponType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Coupon;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Plan;
use App\Models\User;
use App\Models\WebhookEvent;
use App\Payments\PaymentVerificationException;
use App\Services\BillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'test_key_secret_xyz';

    private const WEBHOOK_SECRET = 'whsec_test_123';

    private Invitation $invitation;

    private Plan $premium;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'nimantran.payments.provider' => 'razorpay',
            'nimantran.payments.razorpay.key_id' => 'rzp_test_PUBLICKEY',
            'nimantran.payments.razorpay.key_secret' => self::SECRET,
            'nimantran.payments.razorpay.webhook_secret' => self::WEBHOOK_SECRET,
        ]);

        $free = Plan::factory()->free()->create(['code' => 'free', 'validity_days' => 30]);
        $this->premium = Plan::factory()->paid(99900)->create(['code' => 'premium', 'validity_days' => 365]);
        $this->invitation = Invitation::factory()->published()->create(['plan_id' => $free->id, 'expires_at' => now()->addDays(10)]);
    }

    private function fakeRazorpay(array $payment = []): void
    {
        Http::fake([
            'api.razorpay.com/v1/orders' => Http::response(['id' => 'order_RZP123', 'amount' => 99900, 'currency' => 'INR', 'status' => 'created']),
            'api.razorpay.com/v1/payments/pay_ABC' => Http::response(array_merge([
                'id' => 'pay_ABC', 'order_id' => 'order_RZP123', 'status' => 'captured', 'amount' => 99900, 'currency' => 'INR',
                'method' => 'upi', 'vpa' => 'someone@okaxis', 'email' => 'x@example.com', 'contact' => '+919999999999',
            ], $payment)),
        ]);
    }

    private function checkout(array $extra = []): Order
    {
        $this->actingAs($this->invitation->user)
            ->post(route('invitations.checkout', $this->invitation), ['plan_id' => $this->premium->id] + $extra)
            ->assertOk()
            ->assertSee('rzp_test_PUBLICKEY')
            ->assertDontSee(self::SECRET);

        return Order::latest('id')->firstOrFail();
    }

    private function signature(string $orderId = 'order_RZP123', string $paymentId = 'pay_ABC'): string
    {
        return hash_hmac('sha256', $orderId.'|'.$paymentId, self::SECRET);
    }

    public function test_upgrade_page_lists_paid_plans(): void
    {
        $this->actingAs($this->invitation->user)->get(route('invitations.upgrade', $this->invitation))
            ->assertOk()->assertSee('₹999');
    }

    public function test_checkout_creates_pending_order_with_server_side_price(): void
    {
        $this->fakeRazorpay();
        $order = $this->checkout(['total' => 1, 'amount' => 1, 'status' => 'paid']);

        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(99900, $order->total, 'price comes from the plans table');
        $this->assertSame($this->invitation->id, $order->invitation_id);
        $this->assertSame('order_RZP123', $order->payments()->first()->provider_order_id);
        Http::assertSent(fn ($r) => $r->url() === 'https://api.razorpay.com/v1/orders' && $r['amount'] === 99900);
    }

    public function test_verified_payment_marks_order_paid_and_applies_plan(): void
    {
        $this->fakeRazorpay();
        $order = $this->checkout();

        $this->actingAs($this->invitation->user)->post(route('orders.verify', $order), [
            'razorpay_order_id' => 'order_RZP123', 'razorpay_payment_id' => 'pay_ABC', 'razorpay_signature' => $this->signature(),
        ])->assertRedirect()->assertSessionHas('success');

        $order->refresh();
        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertNotNull($order->paid_at);
        $payment = $order->payments()->first();
        $this->assertSame(PaymentStatus::Captured, $payment->status);
        $this->assertSame('pay_ABC', $payment->provider_payment_id);
        $this->assertArrayNotHasKey('vpa', $payment->payload, 'payer PII is not stored');
        $this->assertArrayNotHasKey('contact', $payment->payload);

        $invitation = $this->invitation->fresh();
        $this->assertSame($this->premium->id, $invitation->plan_id);
        $this->assertTrue($invitation->expires_at->greaterThan(now()->addDays(370)), 'remaining 10 days + 365 days');
    }

    public function test_forged_signature_never_marks_paid(): void
    {
        $this->fakeRazorpay();
        $order = $this->checkout();

        $this->actingAs($this->invitation->user)->post(route('orders.verify', $order), [
            'razorpay_order_id' => 'order_RZP123', 'razorpay_payment_id' => 'pay_ABC', 'razorpay_signature' => str_repeat('a', 64),
        ])->assertRedirect(route('orders.show', $order))->assertSessionHas('error');

        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
        $this->assertNotSame($this->premium->id, $this->invitation->fresh()->plan_id);
        $this->assertDatabaseHas('activity_logs', ['action' => 'payment.verification_failed']);
    }

    public function test_valid_signature_but_wrong_amount_is_rejected(): void
    {
        $this->fakeRazorpay(['amount' => 100]); // provider says ₹1 was paid
        $order = $this->checkout();

        $this->actingAs($this->invitation->user)->post(route('orders.verify', $order), [
            'razorpay_order_id' => 'order_RZP123', 'razorpay_payment_id' => 'pay_ABC', 'razorpay_signature' => $this->signature(),
        ])->assertSessionHas('error');

        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
    }

    public function test_failed_payment_marks_order_failed(): void
    {
        $this->fakeRazorpay(['status' => 'failed', 'error_description' => 'Payment declined']);
        $order = $this->checkout();

        $this->actingAs($this->invitation->user)->post(route('orders.verify', $order), [
            'razorpay_order_id' => 'order_RZP123', 'razorpay_payment_id' => 'pay_ABC', 'razorpay_signature' => $this->signature(),
        ]);

        $this->assertSame(OrderStatus::Failed, $order->fresh()->status);
        $this->assertSame('Payment declined', $order->payments()->first()->failure_reason);
    }

    public function test_another_customer_cannot_verify_or_view_my_order(): void
    {
        $this->fakeRazorpay();
        $order = $this->checkout();
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->get(route('orders.show', $order))->assertNotFound();
        $this->actingAs($intruder)->post(route('orders.verify', $order), [
            'razorpay_order_id' => 'order_RZP123', 'razorpay_payment_id' => 'pay_ABC', 'razorpay_signature' => $this->signature(),
        ])->assertNotFound();
        $this->actingAs($intruder)->post(route('invitations.checkout', $this->invitation), ['plan_id' => $this->premium->id])->assertNotFound();
    }

    public function test_without_gateway_keys_order_stays_pending_with_honest_message(): void
    {
        config(['nimantran.payments.razorpay.key_id' => null, 'nimantran.payments.razorpay.key_secret' => null]);
        Http::fake();

        $this->actingAs($this->invitation->user)
            ->post(route('invitations.checkout', $this->invitation), ['plan_id' => $this->premium->id])
            ->assertRedirect()->assertSessionHas('error');

        $this->assertSame(OrderStatus::Pending, Order::firstOrFail()->status);
        Http::assertNothingSent();
    }

    public function test_full_discount_coupon_completes_order_without_gateway(): void
    {
        Http::fake();
        Coupon::create(['code' => 'FREEPLAN', 'type' => CouponType::Percent, 'value' => 100, 'is_active' => true]);

        $this->actingAs($this->invitation->user)
            ->post(route('invitations.checkout', $this->invitation), ['plan_id' => $this->premium->id, 'coupon' => 'freeplan'])
            ->assertRedirect()->assertSessionHas('success');

        $order = Order::firstOrFail();
        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertSame(0, $order->total);
        $this->assertSame($this->premium->id, $this->invitation->fresh()->plan_id);
        Http::assertNothingSent();
    }

    public function test_coupon_rules(): void
    {
        $billing = app(BillingService::class);
        $user = $this->invitation->user;
        $other = Plan::factory()->paid(49900)->create();

        Coupon::create(['code' => 'LAGNA20', 'type' => CouponType::Percent, 'value' => 20, 'is_active' => true]);
        Coupon::create(['code' => 'OLD', 'type' => CouponType::Percent, 'value' => 20, 'is_active' => true, 'ends_at' => now()->subDay()]);
        Coupon::create(['code' => 'OFF', 'type' => CouponType::Fixed, 'value' => 10000, 'is_active' => false]);
        Coupon::create(['code' => 'ONLYBASIC', 'type' => CouponType::Fixed, 'value' => 10000, 'is_active' => true, 'plan_id' => $other->id]);
        Coupon::create(['code' => 'BIGBUY', 'type' => CouponType::Fixed, 'value' => 10000, 'is_active' => true, 'min_order_amount' => 150000]);

        $this->assertSame(79920, $billing->quote($user, $this->premium, 'lagna20')['total']);

        foreach (['OLD' => 'expired', 'OFF' => 'invalid', 'NOPE' => 'invalid', 'ONLYBASIC' => 'wrong_plan', 'BIGBUY' => 'min_amount'] as $code => $reason) {
            try {
                $billing->quote($user, $this->premium, $code);
                $this->fail("Coupon {$code} should be rejected");
            } catch (ValidationException $e) {
                $this->assertStringContainsString(explode(':', __('billing.coupon.'.$reason))[0], $e->errors()['coupon'][0]);
            }
        }
    }

    public function test_coupon_limits_count_only_paid_orders_and_apply_once(): void
    {
        $this->fakeRazorpay();
        $coupon = Coupon::create(['code' => 'ONCE', 'type' => CouponType::Fixed, 'value' => 100, 'is_active' => true, 'max_per_user' => 1, 'max_redemptions' => 5]);
        Http::fake([
            'api.razorpay.com/v1/orders' => Http::response(['id' => 'order_RZP123', 'amount' => 99800, 'currency' => 'INR']),
            'api.razorpay.com/v1/payments/pay_ABC' => Http::response(['id' => 'pay_ABC', 'order_id' => 'order_RZP123', 'status' => 'captured', 'amount' => 99800, 'currency' => 'INR']),
        ]);

        $order = $this->checkout(['coupon' => 'ONCE']);
        $payload = ['razorpay_order_id' => 'order_RZP123', 'razorpay_payment_id' => 'pay_ABC', 'razorpay_signature' => $this->signature()];

        // Callback twice (e.g. double submit) + webhook for the same payment.
        $this->actingAs($this->invitation->user)->post(route('orders.verify', $order), $payload);
        $this->actingAs($this->invitation->user)->post(route('orders.verify', $order), $payload);
        $this->postWebhook('evt_1', 'payment.captured', ['id' => 'pay_ABC', 'order_id' => 'order_RZP123', 'status' => 'captured', 'amount' => 99800, 'currency' => 'INR']);

        $this->assertSame(1, $coupon->fresh()->times_redeemed);
        $this->assertSame(1, $coupon->redemptions()->count());

        // Per-user limit now reached.
        $this->expectException(ValidationException::class);
        app(BillingService::class)->quote($this->invitation->user, $this->premium, 'ONCE');
    }

    private function postWebhook(string $eventId, string $type, array $payment, ?string $signature = null)
    {
        $body = json_encode(['event' => $type, 'payload' => ['payment' => ['entity' => $payment]]]);

        return $this->call('POST', '/webhooks/razorpay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => $signature ?? hash_hmac('sha256', $body, self::WEBHOOK_SECRET),
            'HTTP_X_RAZORPAY_EVENT_ID' => $eventId,
        ], $body);
    }

    public function test_webhook_with_valid_signature_marks_paid_once(): void
    {
        $this->fakeRazorpay();
        $order = $this->checkout();
        $entity = ['id' => 'pay_ABC', 'order_id' => 'order_RZP123', 'status' => 'captured', 'amount' => 99900, 'currency' => 'INR', 'card' => ['last4' => '1111']];

        $this->postWebhook('evt_100', 'payment.captured', $entity)->assertOk();
        $this->postWebhook('evt_100', 'payment.captured', $entity)->assertOk(); // duplicate delivery

        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
        $this->assertSame(1, WebhookEvent::count());
        $this->assertNotNull(WebhookEvent::first()->processed_at);
        $this->assertArrayNotHasKey('card', WebhookEvent::first()->payload['payment']);
    }

    public function test_webhook_with_bad_signature_is_rejected(): void
    {
        $this->fakeRazorpay();
        $order = $this->checkout();

        $this->postWebhook('evt_bad', 'payment.captured', ['id' => 'pay_ABC', 'order_id' => 'order_RZP123', 'status' => 'captured', 'amount' => 99900, 'currency' => 'INR'], 'forged')
            ->assertStatus(400);

        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
        $this->assertSame(0, WebhookEvent::count());
    }

    public function test_webhook_amount_mismatch_does_not_mark_paid(): void
    {
        $this->fakeRazorpay();
        $order = $this->checkout();

        try {
            $this->withoutExceptionHandling()->postWebhook('evt_x', 'payment.captured', ['id' => 'pay_ABC', 'order_id' => 'order_RZP123', 'status' => 'captured', 'amount' => 1, 'currency' => 'INR']);
        } catch (PaymentVerificationException) {
        }

        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
        $this->assertNotNull(WebhookEvent::first()->error);
    }

    public function test_only_upgrades_can_be_purchased(): void
    {
        Http::fake();
        $basic = Plan::factory()->paid(49900)->create(['code' => 'basic']);
        $this->invitation->forceFill(['plan_id' => $this->premium->id])->save();

        $this->actingAs($this->invitation->user)->get(route('invitations.upgrade', $this->invitation))
            ->assertDontSee('₹499');
        $this->actingAs($this->invitation->user)->post(route('invitations.checkout', $this->invitation), ['plan_id' => $basic->id])
            ->assertSessionHasErrors(['plan_id' => __('billing.not_upgrade')]);
        $this->actingAs($this->invitation->user)->post(route('invitations.checkout', $this->invitation), ['plan_id' => $this->premium->id])
            ->assertSessionHasErrors('plan_id');

        $this->assertSame(0, Order::count());
    }

    public function test_paid_order_cannot_be_paid_again(): void
    {
        $this->fakeRazorpay();
        $order = $this->checkout();
        $this->actingAs($this->invitation->user)->post(route('orders.verify', $order), [
            'razorpay_order_id' => 'order_RZP123', 'razorpay_payment_id' => 'pay_ABC', 'razorpay_signature' => $this->signature(),
        ]);

        $this->actingAs($this->invitation->user)->get(route('orders.pay', $order))->assertSessionHasErrors('order');
    }
}
