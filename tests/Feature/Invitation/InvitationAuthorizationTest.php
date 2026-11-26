<?php

namespace Tests\Feature\Invitation;

use App\Enums\BuilderStep;
use App\Enums\InvitationStatus;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Customer isolation / IDOR: every invitation route must refuse other customers.
 */
class InvitationAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<int, array{0:string,1:string,2:array}> method, route name, payload */
    private function protectedRoutes(Invitation $invitation): array
    {
        return [
            ['get', route('invitations.builder', [$invitation, BuilderStep::Couple]), []],
            ['get', route('invitations.builder', [$invitation, BuilderStep::Publish]), []],
            ['get', route('invitations.preview', $invitation), []],
            ['get', route('invitations.slug.check', [$invitation, 'slug' => 'x-y-z']), []],
            ['put', route('invitations.update.couple', $invitation), ['bride_name_mr' => 'हॅक', 'groom_name_mr' => 'हॅक']],
            ['put', route('invitations.update.details', $invitation), ['headline_mr' => 'हॅक']],
            ['put', route('invitations.update.template', $invitation), ['template_id' => $invitation->template_id]],
            ['put', route('invitations.update.slug', $invitation), ['slug' => 'hijacked-slug']],
            ['post', route('invitations.publish', $invitation), []],
            ['post', route('invitations.unpublish', $invitation), []],
            ['delete', route('invitations.destroy', $invitation), []],
        ];
    }

    public function test_other_customers_get_404_on_every_invitation_route(): void
    {
        $invitation = Invitation::factory()->create(['bride_name_mr' => 'मूळ', 'slug' => 'original-owner']);
        $intruder = User::factory()->create();

        foreach ($this->protectedRoutes($invitation) as [$method, $url, $payload]) {
            $this->actingAs($intruder)->{$method}($url, $payload)->assertNotFound();
        }

        $fresh = $invitation->fresh();
        $this->assertSame('मूळ', $fresh->bride_name_mr);
        $this->assertSame('original-owner', $fresh->slug);
        $this->assertSame(InvitationStatus::Draft, $fresh->status);
        $this->assertNull($fresh->deleted_at);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $invitation = Invitation::factory()->create();

        foreach ($this->protectedRoutes($invitation) as [$method, $url, $payload]) {
            $this->{$method}($url, $payload)->assertRedirect(route('login'));
        }
        $this->get(route('invitations.index'))->assertRedirect(route('login'));
        $this->get(route('invitations.create'))->assertRedirect(route('login'));
    }

    public function test_admin_can_access_any_invitation(): void
    {
        $invitation = Invitation::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('invitations.builder', [$invitation, BuilderStep::Couple]))->assertOk();
        $this->actingAs($admin)->get(route('invitations.preview', $invitation))->assertOk();
    }

    public function test_customer_cannot_publish_or_unpublish_a_suspended_invitation(): void
    {
        $invitation = Invitation::factory()->suspended()->create();

        $this->actingAs($invitation->user)->post(route('invitations.publish', $invitation))->assertForbidden();
        $this->actingAs($invitation->user)->post(route('invitations.unpublish', $invitation))->assertForbidden();
        $this->assertSame(InvitationStatus::Suspended, $invitation->fresh()->status);
    }

    public function test_deactivated_customer_cannot_create_invitations(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $user->forceFill(['is_active' => false])->save();

        $this->post(route('invitations.store'), [])->assertRedirect(route('login'));
    }
}
