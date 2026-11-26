<?php

namespace Tests\Feature;

use App\Enums\CouponType;
use App\Enums\InvitationStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Coupon;
use App\Models\Invitation;
use App\Models\Setting;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Support\Money;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Domain rules established in Phase 1 (schema constraints, state machines,
 * money handling, mass-assignment protection).
 */
class DomainModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_and_status_are_not_mass_assignable_on_user(): void
    {
        $user = User::create([
            'name' => 'X', 'email' => 'x@example.com', 'password' => 'secret123',
            'role' => 'admin', 'is_active' => false,
        ]);

        $this->assertSame(UserRole::Customer, $user->fresh()->role);
        $this->assertTrue($user->fresh()->is_active);
    }

    public function test_invitation_ownership_and_status_are_not_mass_assignable(): void
    {
        $invitation = new Invitation(['user_id' => 999, 'status' => 'published', 'slug' => 'hijack']);

        $this->assertNull($invitation->user_id);
        $this->assertNull($invitation->slug);
        $this->assertSame(InvitationStatus::Draft, $invitation->status);
    }

    public function test_invitation_slug_is_unique_at_database_level_even_for_soft_deleted_rows(): void
    {
        $first = Invitation::factory()->create(['slug' => 'nandini-weds-mahendra']);
        $first->delete(); // soft delete keeps the slug reserved

        $this->expectException(QueryException::class);
        Invitation::factory()->create(['slug' => 'nandini-weds-mahendra']);
    }

    public function test_invitation_live_state_respects_status_and_expiry(): void
    {
        $draft = Invitation::factory()->create();
        $live = Invitation::factory()->published()->create(['expires_at' => now()->addDay()]);
        $expired = Invitation::factory()->expired()->create();
        $suspended = Invitation::factory()->suspended()->create();

        $this->assertFalse($draft->isLive());
        $this->assertTrue($live->isLive());
        $this->assertFalse($expired->isLive());
        $this->assertTrue($expired->isExpired());
        $this->assertFalse($suspended->isLive());

        $this->assertEquals([$live->id], Invitation::live()->pluck('id')->all());
    }

    public function test_marathi_content_round_trips_through_the_database(): void
    {
        $text = 'आपली उपस्थिती लाभावी ही नम्र विनंती. ळ ण ज्ञ त्र क्ष श्र — वधू-वरास शुभाशीर्वाद द्यावेत.';
        $invitation = Invitation::factory()->create(['message_mr' => $text, 'bride_name_mr' => 'नंदिनी']);

        $this->assertSame($text, $invitation->fresh()->message_mr);
        $this->assertSame('Nandini Weds Mahendra', $invitation->coupleTitle());
    }

    public function test_deleting_a_user_cascades_to_their_invitations_and_children(): void
    {
        $invitation = Invitation::factory()->create();
        $invitation->sections()->create(['section_type' => 'hero', 'enabled' => true, 'sort_order' => 1]);

        $invitation->user->forceDelete();

        $this->assertDatabaseMissing('invitations', ['id' => $invitation->id]);
        $this->assertDatabaseCount('invitation_sections', 0);
    }

    public function test_order_state_machine(): void
    {
        $this->assertTrue(OrderStatus::Pending->canTransitionTo(OrderStatus::Paid));
        $this->assertTrue(OrderStatus::Paid->canTransitionTo(OrderStatus::Refunded));
        $this->assertFalse(OrderStatus::Paid->canTransitionTo(OrderStatus::Pending));
        $this->assertFalse(OrderStatus::Cancelled->canTransitionTo(OrderStatus::Paid));
        $this->assertFalse(OrderStatus::Refunded->canTransitionTo(OrderStatus::Paid));
    }

    public function test_payment_state_machine(): void
    {
        $this->assertTrue(PaymentStatus::Created->canTransitionTo(PaymentStatus::Captured));
        $this->assertTrue(PaymentStatus::Authorized->canTransitionTo(PaymentStatus::Captured));
        $this->assertFalse(PaymentStatus::Failed->canTransitionTo(PaymentStatus::Captured));
        $this->assertFalse(PaymentStatus::Captured->canTransitionTo(PaymentStatus::Created));
        $this->assertTrue(PaymentStatus::Captured->isSuccessful());
        $this->assertFalse(PaymentStatus::Authorized->isSuccessful());
    }

    public function test_coupon_discount_calculation(): void
    {
        $percent = new Coupon(['code' => 'lagna20', 'type' => CouponType::Percent, 'value' => 20, 'max_discount' => 15000]);
        $fixed = new Coupon(['code' => 'FLAT100', 'type' => CouponType::Fixed, 'value' => 10000]);

        $this->assertSame('LAGNA20', $percent->code);
        $this->assertSame(9980, $percent->discountFor(49900));      // 20% of ₹499
        $this->assertSame(15000, $percent->discountFor(149900));    // capped at ₹150
        $this->assertSame(10000, $fixed->discountFor(49900));
        $this->assertSame(5000, $fixed->discountFor(5000), 'discount never exceeds the amount');
    }

    public function test_money_formatting_in_rupees(): void
    {
        $this->assertSame('₹499', Money::format(49900));
        $this->assertSame('₹1,499', Money::format(149900));
        $this->assertSame('₹0', Money::format(0));
        $this->assertSame('₹10.50', Money::format(1050));
        $this->assertSame(49900, Money::toMinor('499'));
    }

    public function test_settings_are_typed_and_cached(): void
    {
        Setting::put('site.maintenance_banner', true, 'bool');
        Setting::put('limits.free_days', 30, 'int');
        Setting::put('social', ['whatsapp' => '919999999999'], 'json');

        $this->assertTrue(Setting::get('site.maintenance_banner'));
        $this->assertSame(30, Setting::get('limits.free_days'));
        $this->assertSame(['whatsapp' => '919999999999'], Setting::get('social'));
        $this->assertSame('fallback', Setting::get('missing', 'fallback'));

        Setting::put('limits.free_days', 45, 'int');
        $this->assertSame(45, Setting::get('limits.free_days'), 'cache is invalidated on write');
    }

    public function test_activity_logger_strips_sensitive_keys(): void
    {
        $log = app(ActivityLogger::class)->log('payment.verified', null, [
            'order' => 'DN-1',
            'razorpay_signature' => 'abc',
            'nested' => ['key_secret' => 'x', 'amount' => 49900],
            'password' => 'p',
        ]);

        $this->assertSame(['order' => 'DN-1', 'nested' => ['amount' => 49900]], $log->properties);
    }
}
