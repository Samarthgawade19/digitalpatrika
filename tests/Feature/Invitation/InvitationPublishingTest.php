<?php

namespace Tests\Feature\Invitation;

use App\Enums\BuilderStep;
use App\Enums\InvitationStatus;
use App\Models\Invitation;
use App\Models\Plan;
use App\Models\Template;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class InvitationPublishingTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_invitation_can_be_published(): void
    {
        $invitation = Invitation::factory()->create();

        $this->actingAs($invitation->user)
            ->post(route('invitations.publish', $invitation))
            ->assertRedirect(route('invitations.builder', [$invitation, BuilderStep::Publish]))
            ->assertSessionHas('success', __('builder.publish.done'));

        $fresh = $invitation->fresh();
        $this->assertSame(InvitationStatus::Published, $fresh->status);
        $this->assertNotNull($fresh->published_at);
        $this->assertTrue($fresh->isLive());
        $this->assertDatabaseHas('activity_logs', ['action' => 'invitation.published']);
    }

    public function test_incomplete_invitation_cannot_be_published(): void
    {
        $invitation = Invitation::factory()->create([
            'bride_name_mr' => null, 'bride_name' => null, 'wedding_at' => null,
        ]);

        $this->actingAs($invitation->user)
            ->from(route('invitations.builder', [$invitation, BuilderStep::Publish]))
            ->post(route('invitations.publish', $invitation))
            ->assertSessionHasErrors([
                'bride_name_mr' => __('builder.publish.missing_bride'),
                'wedding_at' => __('builder.publish.missing_date'),
            ]);

        $this->assertSame(InvitationStatus::Draft, $invitation->fresh()->status);
    }

    public function test_publish_step_lists_missing_items(): void
    {
        $invitation = Invitation::factory()->create(['wedding_at' => null]);

        $this->actingAs($invitation->user)
            ->get(route('invitations.builder', [$invitation, BuilderStep::Publish]))
            ->assertSee(__('builder.publish.not_ready'))
            ->assertSee(__('builder.publish.missing_date'));
    }

    public function test_inactive_template_blocks_publishing(): void
    {
        $invitation = Invitation::factory()->create(['template_id' => Template::factory()->inactive()->create()->id]);

        $this->actingAs($invitation->user)->post(route('invitations.publish', $invitation))
            ->assertSessionHasErrors('template_id');
    }

    public function test_first_publish_sets_expiry_from_plan_validity(): void
    {
        Carbon::setTestNow('2026-11-26 10:00:00');
        $plan = Plan::factory()->create(['validity_days' => 180]);
        $invitation = Invitation::factory()->create(['plan_id' => $plan->id]);

        $this->actingAs($invitation->user)->post(route('invitations.publish', $invitation));

        $this->assertSame('2027-05-25 10:00:00', $invitation->fresh()->expires_at->format('Y-m-d H:i:s'));
    }

    public function test_customer_is_warned_when_plan_expires_before_wedding(): void
    {
        $plan = Plan::factory()->create(['validity_days' => 30]);
        $invitation = Invitation::factory()->create(['plan_id' => $plan->id, 'wedding_at' => now()->addMonths(3)]);
        $this->actingAs($invitation->user)->post(route('invitations.publish', $invitation));

        $this->actingAs($invitation->user)
            ->get(route('invitations.builder', [$invitation, BuilderStep::Publish]))
            ->assertSee(__('builder.publish.expires_before_wedding'));
    }

    public function test_plan_without_validity_never_expires(): void
    {
        $plan = Plan::factory()->create(['validity_days' => null]);
        $invitation = Invitation::factory()->create(['plan_id' => $plan->id]);

        $this->actingAs($invitation->user)->post(route('invitations.publish', $invitation));

        $this->assertNull($invitation->fresh()->expires_at);
    }

    public function test_republishing_does_not_extend_expiry(): void
    {
        $plan = Plan::factory()->create(['validity_days' => 30]);
        $invitation = Invitation::factory()->create(['plan_id' => $plan->id]);
        $user = $invitation->user;

        $this->actingAs($user)->post(route('invitations.publish', $invitation));
        $originalExpiry = $invitation->fresh()->expires_at;

        $this->travel(5)->days();
        $this->actingAs($user)->post(route('invitations.unpublish', $invitation));
        $this->assertSame(InvitationStatus::Unpublished, $invitation->fresh()->status);

        $this->actingAs($user)->post(route('invitations.publish', $invitation));
        $this->assertTrue($originalExpiry->equalTo($invitation->fresh()->expires_at));
    }

    public function test_expired_invitation_cannot_be_republished(): void
    {
        $invitation = Invitation::factory()->expired()->create();
        $invitation->forceFill(['status' => InvitationStatus::Unpublished])->save();

        $this->actingAs($invitation->user)->post(route('invitations.publish', $invitation))
            ->assertSessionHasErrors(['expires_at' => __('builder.publish.expired')]);
    }

    public function test_unpublish(): void
    {
        $invitation = Invitation::factory()->published()->create();

        $this->actingAs($invitation->user)->post(route('invitations.unpublish', $invitation))
            ->assertSessionHas('success', __('builder.publish.undone'));

        $this->assertSame(InvitationStatus::Unpublished, $invitation->fresh()->status);
        $this->assertDatabaseHas('activity_logs', ['action' => 'invitation.unpublished']);
    }
}
