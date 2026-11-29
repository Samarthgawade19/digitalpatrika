<?php

namespace Tests\Feature\Platform;

use App\Http\Middleware\SecurityHeaders;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use App\Notifications\InvitationExpiringSoon;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SeoAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['cache.default' => 'array']);
        $this->seed(TemplateSeeder::class);
    }

    private function invitation(array $attrs = []): Invitation
    {
        return Invitation::factory()->published()->create($attrs + ['template_id' => Template::where('key', 'paramparik')->value('id')]);
    }

    // ---------------------------------------------------------------- SEO

    public function test_open_graph_tags_and_privacy_first_noindex_by_default(): void
    {
        $this->invitation(['slug' => 'og-test']);

        $this->get('/og-test')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('<meta property="og:title" content="Nandini Weds Mahendra | शुभविवाह">', false)
            ->assertSee('<meta property="og:image" content="'.asset('images/templates/paramparik.webp').'">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertDontSee('application/ld+json', false);
    }

    public function test_opted_in_invitation_is_indexable_with_safe_json_ld(): void
    {
        $inv = $this->invitation(['slug' => 'indexed-wedding', 'is_indexable' => true, 'message_mr' => '</script><script>alert(1)</script>']);
        $inv->venue()->create(['name' => 'Hall', 'name_mr' => 'मंगल कार्यालय']);

        $html = $this->get('/indexed-wedding')->assertHeaderMissing('X-Robots-Tag')->getContent();

        $this->assertStringNotContainsString('<meta name="robots"', $html);
        $this->assertStringContainsString('"@type":"Event"', $html);
        $this->assertStringContainsString('मंगल कार्यालय', $html);
        $this->assertStringNotContainsString('</script><script>alert(1)', $html, 'JSON-LD cannot break out of its script tag');
    }

    public function test_visibility_toggle_is_owner_only(): void
    {
        $inv = $this->invitation();

        $this->actingAs($inv->user)->putJson(route('invitations.visibility', $inv), ['is_indexable' => true])->assertOk();
        $this->assertTrue($inv->fresh()->is_indexable);

        $this->actingAs(User::factory()->create())->putJson(route('invitations.visibility', $inv), ['is_indexable' => false])->assertNotFound();
        $this->assertTrue($inv->fresh()->is_indexable);
    }

    public function test_sitemap_lists_only_live_opted_in_invitations(): void
    {
        $this->invitation(['slug' => 'public-one', 'is_indexable' => true]);
        $this->invitation(['slug' => 'private-one']);
        Invitation::factory()->create(['slug' => 'draft-indexed', 'is_indexable' => true]);
        $this->invitation(['slug' => 'expired-indexed', 'is_indexable' => true, 'expires_at' => now()->subDay()]);

        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();

        $this->assertStringContainsString(url('/public-one'), $xml);
        foreach (['private-one', 'draft-indexed', 'expired-indexed'] as $slug) {
            $this->assertStringNotContainsString($slug, $xml);
        }
        $this->assertNotFalse(simplexml_load_string($xml), 'valid XML');
    }

    public function test_robots_txt_blocks_private_areas_and_points_to_sitemap(): void
    {
        $this->get('/robots.txt')->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Disallow: /dashboard')
            ->assertSee('Sitemap: '.url('/sitemap.xml'));
    }

    // ----------------------------------------------------------- Security

    public function test_security_headers_on_dashboard_and_public_pages(): void
    {
        $this->invitation(['slug' => 'secure-page']);
        $public = $this->get('/secure-page');
        $dashboard = $this->actingAs(User::factory()->create())->get('/dashboard');

        foreach ([$public, $dashboard] as $response) {
            $response->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('X-Frame-Options', 'DENY')
                ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
                ->assertHeaderMissing('X-Powered-By');
            $csp = $response->headers->get('Content-Security-Policy');
            $this->assertStringContainsString("frame-ancestors 'none'", $csp);
            $this->assertStringContainsString("object-src 'none'", $csp);
            $this->assertStringNotContainsString("'unsafe-inline'", explode('; ', $csp)[1], 'scripts never allow unsafe-inline');
        }

        $this->assertStringNotContainsString("'unsafe-eval'", $public->headers->get('Content-Security-Policy'), 'public pages need no eval');
    }

    public function test_every_inline_script_is_covered_by_the_csp_hash(): void
    {
        $inv = $this->invitation(['slug' => 'csp-check']);
        $user = $inv->user;
        $pages = [
            $this->get('/csp-check')->getContent(),
            $this->actingAs($user)->get(route('invitations.preview', $inv))->getContent(),
            $this->actingAs($user)->get('/dashboard')->getContent(),
            $this->actingAs($user)->get(route('invitations.qr.card', $inv))->getContent(),
        ];

        foreach ($pages as $html) {
            preg_match_all('#<script(?![^>]*\bsrc=)(?![^>]*application/ld\+json)[^>]*>(.*?)</script>#s', $html, $m);
            foreach ($m[1] as $inline) {
                $hash = 'sha256-'.base64_encode(hash('sha256', $inline, true));
                $this->assertSame(SecurityHeaders::INLINE_JS_CLASS_HASH, $hash, 'Inline script not allowed by CSP: '.substr($inline, 0, 80));
            }
            $this->assertDoesNotMatchRegularExpression('/\son(click|load|error|submit)=/', $html, 'inline event handlers are blocked by CSP');
        }
    }

    // ------------------------------------------------------ Expiry reminders

    public function test_expiry_reminder_is_sent_once_to_active_owners(): void
    {
        Notification::fake();
        $soon = $this->invitation(['expires_at' => now()->addDays(5)]);
        $later = $this->invitation(['expires_at' => now()->addDays(40)]);
        $inactiveOwner = $this->invitation(['expires_at' => now()->addDays(3)]);
        $inactiveOwner->user->forceFill(['is_active' => false])->save();

        $this->artisan('invitations:remind-expiring')->assertSuccessful();
        $this->artisan('invitations:remind-expiring')->assertSuccessful();

        Notification::assertSentToTimes($soon->user, InvitationExpiringSoon::class, 1);
        Notification::assertNotSentTo($later->user, InvitationExpiringSoon::class);
        Notification::assertNotSentTo($inactiveOwner->user, InvitationExpiringSoon::class);
        $this->assertNotNull($soon->fresh()->expiry_notified_at);
    }

    public function test_expiry_reminder_mail_is_marathi_and_links_to_upgrade(): void
    {
        $inv = $this->invitation(['expires_at' => now()->addDays(5)]);

        $mail = (new InvitationExpiringSoon($inv))->toMail($inv->user);

        $this->assertStringContainsString('लवकरच बंद होईल', $mail->subject);
        $this->assertSame(route('invitations.upgrade', $inv), $mail->actionUrl);
    }
}
