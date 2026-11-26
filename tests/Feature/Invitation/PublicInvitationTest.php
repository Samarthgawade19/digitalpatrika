<?php

namespace Tests\Feature\Invitation;

use App\Enums\InvitationStatus;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PublicInvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_invitation_is_served_at_its_slug(): void
    {
        Invitation::factory()->published()->create([
            'slug' => 'nandini-weds-mahendra',
            'tagline_mr' => '।। यांचा शुभ विवाह ।।',
            'message_mr' => 'आपली उपस्थिती लाभावी ही नम्र विनंती.',
        ]);

        $this->get('/nandini-weds-mahendra')
            ->assertOk()
            ->assertSee('नंदिनी')
            ->assertSee('महेंद्र')
            ->assertSee('।। यांचा शुभ विवाह ।।')
            ->assertSee('आपली उपस्थिती लाभावी ही नम्र विनंती.')
            ->assertSee('<title>Nandini Weds Mahendra | शुभविवाह</title>', false)
            ->assertSee('<link rel="canonical" href="'.url('/nandini-weds-mahendra').'">', false);
    }

    public function test_title_uses_marathi_names_when_english_names_are_missing(): void
    {
        Invitation::factory()->published()->create([
            'slug' => 'priya-rahul', 'bride_name' => null, 'groom_name' => null,
            'bride_name_mr' => 'प्रिया', 'groom_name_mr' => 'राहुल',
        ]);

        $this->get('/priya-rahul')->assertSee('<title>प्रिया आणि राहुल | शुभविवाह</title>', false);
    }

    public function test_wedding_date_is_rendered_in_marathi_with_devanagari_digits(): void
    {
        Invitation::factory()->published()->create([
            'slug' => 'date-test',
            'wedding_at' => Carbon::parse('2026-12-10 10:30', 'Asia/Kolkata'),
        ]);

        $this->get('/date-test')->assertSee('१० डिसेंबर २०२६')->assertSee('सकाळी १०:३०');
    }

    public function test_draft_invitation_is_not_found(): void
    {
        Invitation::factory()->create(['slug' => 'secret-draft']);

        $this->get('/secret-draft')->assertNotFound();
    }

    public function test_unknown_slug_is_not_found(): void
    {
        $this->get('/does-not-exist')->assertNotFound();
    }

    public function test_expired_invitation_shows_marathi_unavailable_message_and_keeps_data(): void
    {
        $invitation = Invitation::factory()->expired()->create(['slug' => 'old-wedding']);

        $this->get('/old-wedding')
            ->assertStatus(410)
            ->assertSee('हे डिजिटल निमंत्रण सध्या उपलब्ध नाही.')
            ->assertDontSee('नंदिनी');

        $this->assertDatabaseHas('invitations', ['id' => $invitation->id, 'deleted_at' => null]);
    }

    public function test_unpublished_and_suspended_invitations_show_unavailable_message(): void
    {
        $unpublished = Invitation::factory()->published()->create(['slug' => 'paused-wedding']);
        $unpublished->forceFill(['status' => InvitationStatus::Unpublished])->save();
        $suspended = Invitation::factory()->published()->create(['slug' => 'suspended-wedding']);
        $suspended->forceFill(['status' => InvitationStatus::Suspended])->save();

        foreach (['/paused-wedding', '/suspended-wedding'] as $url) {
            $this->get($url)->assertNotFound()->assertSee('हे डिजिटल निमंत्रण सध्या उपलब्ध नाही.');
        }
    }

    public function test_soft_deleted_invitation_is_not_found(): void
    {
        $invitation = Invitation::factory()->published()->create(['slug' => 'deleted-wedding']);
        $invitation->delete();

        $this->get('/deleted-wedding')->assertNotFound();
    }

    public function test_public_route_does_not_shadow_application_routes(): void
    {
        $this->get('/login')->assertOk()->assertSee('तुमच्या खात्यात लॉगिन करा');
        $this->get('/register')->assertOk();
        $this->get('/up')->assertOk();
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_user_content_is_escaped_on_public_page(): void
    {
        Invitation::factory()->published()->create([
            'slug' => 'xss-test',
            'bride_name_mr' => '<script>alert("x")</script>',
            'message_mr' => '<img src=x onerror=alert(1)>',
        ]);

        $this->get('/xss-test')
            ->assertOk()
            ->assertDontSee('<script>alert("x")</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_owner_can_preview_a_draft_and_preview_is_noindex(): void
    {
        $invitation = Invitation::factory()->create(['slug' => 'draft-preview']);

        $this->actingAs($invitation->user)
            ->get(route('invitations.preview', $invitation))
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee(__('builder.preview_banner'))
            ->assertSee('नंदिनी');
    }

    public function test_preview_is_not_available_to_others_or_guests(): void
    {
        $invitation = Invitation::factory()->create();

        $this->actingAs(User::factory()->create())->get(route('invitations.preview', $invitation))->assertNotFound();
        auth()->logout();
        $this->get(route('invitations.preview', $invitation))->assertRedirect(route('login'));
    }

    public function test_public_page_runs_a_bounded_number_of_queries(): void
    {
        $invitation = Invitation::factory()->published()->create(['slug' => 'query-count']);
        foreach (range(1, 8) as $i) {
            $invitation->events()->create(['title_mr' => "कार्यक्रम {$i}", 'sort_order' => $i]);
        }

        \DB::enableQueryLog();
        $this->get('/query-count')->assertOk();
        $queries = count(\DB::getQueryLog());

        $this->assertLessThanOrEqual(14, $queries, "Public page ran {$queries} queries (possible N+1)");
    }
}
