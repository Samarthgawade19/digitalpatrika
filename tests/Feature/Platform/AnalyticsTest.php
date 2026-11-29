<?php

namespace Tests\Feature\Platform;

use App\Models\Invitation;
use App\Models\InvitationShare;
use App\Models\InvitationView;
use App\Models\User;
use App\Services\InvitationCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private const PHONE = 'Mozilla/5.0 (Linux; Android 14; SM-A146B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Mobile Safari/537.36';

    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();
        config(['cache.default' => 'array']);
        $this->invitation = Invitation::factory()->published()->create(['slug' => 'stats-wedding']);
    }

    public function test_human_view_is_recorded_privately(): void
    {
        $this->withHeaders(['User-Agent' => self::PHONE, 'Referer' => 'https://l.facebook.com/x'])
            ->withServerVariables(['REMOTE_ADDR' => '203.0.113.7'])
            ->get('/stats-wedding')->assertOk();

        $view = InvitationView::firstOrFail();
        $this->assertSame('mobile', $view->device);
        $this->assertSame('l.facebook.com', $view->referrer_host);
        $this->assertSame(64, strlen($view->visitor_hash));
        $this->assertStringNotContainsString('203.0.113.7', json_encode($view->toArray()), 'raw IP is never stored');
        $this->assertSame(1, $this->invitation->fresh()->views_count);
    }

    public function test_bots_and_link_previews_are_not_counted(): void
    {
        foreach (['WhatsApp/2.23.20.0', 'facebookexternalhit/1.1', 'Googlebot/2.1', 'TelegramBot (like TwitterBot)', ''] as $agent) {
            $this->withHeaders(['User-Agent' => $agent])->get('/stats-wedding')->assertOk();
        }

        $this->assertSame(0, InvitationView::count());
        $this->assertSame(0, $this->invitation->fresh()->views_count);
    }

    public function test_counting_views_does_not_invalidate_the_page_cache(): void
    {
        $cache = app(InvitationCache::class);
        $this->withHeaders(['User-Agent' => self::PHONE])->get('/stats-wedding');
        $key = $cache->pageKey($this->invitation->id);

        $this->withHeaders(['User-Agent' => self::PHONE])->get('/stats-wedding');

        $this->assertSame($key, $cache->pageKey($this->invitation->id));
        $this->assertSame(2, $this->invitation->fresh()->views_count);
    }

    public function test_share_beacon_works_without_csrf_and_is_deduplicated(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->withHeaders(['User-Agent' => self::PHONE])->post('/stats-wedding/share', ['channel' => 'whatsapp'])->assertNoContent();
        }
        $this->withHeaders(['User-Agent' => self::PHONE])->post('/stats-wedding/share', ['channel' => 'copy'])->assertNoContent();

        $this->assertSame(2, InvitationShare::count(), 'one per visitor per channel per day');
        $this->assertSame(2, $this->invitation->fresh()->shares_count);

        $this->post('/stats-wedding/share', ['channel' => 'evil'])->assertSessionHasErrors('channel');
    }

    public function test_share_beacon_ignores_unpublished_invitations(): void
    {
        $draft = Invitation::factory()->create(['slug' => 'draft-one']);

        $this->withHeaders(['User-Agent' => self::PHONE])->post('/draft-one/share', ['channel' => 'whatsapp'])->assertNoContent();

        $this->assertSame(0, InvitationShare::count());
        $this->assertSame(0, $draft->fresh()->shares_count);
    }

    public function test_owner_sees_statistics_and_others_cannot(): void
    {
        foreach (range(1, 3) as $i) {
            $this->withHeaders(['User-Agent' => self::PHONE.$i])->get('/stats-wedding');
        }
        $this->withHeaders(['User-Agent' => self::PHONE])->post('/stats-wedding/share', ['channel' => 'whatsapp']);

        $response = $this->actingAs($this->invitation->user)->get(route('invitations.stats', $this->invitation))->assertOk();
        $stats = $response->viewData('stats');
        $this->assertSame(3, $stats['total_views']);
        $this->assertSame(3, $stats['unique_visitors']);
        $this->assertSame(1, $stats['total_shares']);
        $this->assertSame(3, $stats['series']->last()['views']);
        $response->assertSee('मोबाईल');

        $this->actingAs(User::factory()->create())->get(route('invitations.stats', $this->invitation))->assertNotFound();
    }

    public function test_prune_command_removes_old_rows_only(): void
    {
        $old = new InvitationView(['visitor_hash' => str_repeat('a', 64)]);
        $old->invitation_id = $this->invitation->id;
        $old->created_at = now()->subDays(500);
        $old->save();
        $recent = new InvitationView(['visitor_hash' => str_repeat('b', 64)]);
        $recent->invitation_id = $this->invitation->id;
        $recent->save();

        $this->artisan('analytics:prune')->assertSuccessful();

        $this->assertModelMissing($old);
        $this->assertModelExists($recent);
    }
}
