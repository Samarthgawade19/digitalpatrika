<?php

namespace Tests\Feature\Content;

use App\Enums\BuilderStep;
use App\Models\Invitation;
use App\Models\User;
use App\Services\ShareService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShareAndQrTest extends TestCase
{
    use RefreshDatabase;

    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->invitation = Invitation::factory()->published()->create(['slug' => 'nandini-weds-mahendra']);
    }

    public function test_default_whatsapp_message_is_marathi_and_ends_with_the_link(): void
    {
        $message = app(ShareService::class)->whatsappMessage($this->invitation);

        $this->assertStringStartsWith('💐 शुभविवाह 💐', $message);
        $this->assertStringContainsString('नंदिनी आणि महेंद्र यांच्या शुभविवाह सोहळ्यास', $message);
        $this->assertStringEndsWith("💍 डिजिटल निमंत्रण:\n".url('/nandini-weds-mahendra'), $message);
    }

    public function test_whatsapp_url_is_correctly_percent_encoded(): void
    {
        $url = app(ShareService::class)->whatsappUrl($this->invitation);

        $this->assertStringStartsWith('https://wa.me/?text=', $url);
        $encoded = substr($url, strlen('https://wa.me/?text='));
        $this->assertDoesNotMatchRegularExpression('/[\s\x{0900}-\x{097F}]/u', $encoded, 'no raw spaces/Devanagari in the URL');
        $this->assertStringContainsString('%0A', $encoded, 'newlines encoded');
        $this->assertSame(app(ShareService::class)->whatsappMessage($this->invitation), rawurldecode($encoded), 'round-trips exactly');
    }

    public function test_custom_message_replaces_default_but_link_is_always_kept(): void
    {
        $this->actingAs($this->invitation->user)
            ->putJson(route('invitations.share.message', $this->invitation), ['share_message_mr' => 'आमच्या लग्नाला नक्की या! 🙏'])
            ->assertOk()
            ->assertJsonPath('preview', "आमच्या लग्नाला नक्की या! 🙏\n\n💍 डिजिटल निमंत्रण:\n".url('/nandini-weds-mahendra'));

        $this->assertSame('आमच्या लग्नाला नक्की या! 🙏', $this->invitation->fresh()->share_message_mr);
    }

    public function test_publish_step_shows_share_panel_and_public_page_has_guest_share_button(): void
    {
        $wa = app(ShareService::class)->whatsappUrl($this->invitation);

        $this->actingAs($this->invitation->user)
            ->get(route('invitations.builder', [$this->invitation, BuilderStep::Publish]))
            ->assertOk()->assertSee(__('share.whatsapp'))->assertSee(e($wa), false)->assertSee(route('invitations.qr.png', [$this->invitation, 'size' => 400]), false);

        $this->get('/nandini-weds-mahendra')->assertSee(__('share.guest_share'))->assertSee(e($wa), false);
    }

    public function test_qr_png_is_a_valid_image_and_downloadable(): void
    {
        $response = $this->actingAs($this->invitation->user)
            ->get(route('invitations.qr.png', [$this->invitation, 'size' => 500, 'download' => 1]))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('Content-Disposition', 'attachment; filename="nandini-weds-mahendra-qr.png"');

        $info = getimagesizefromstring($response->getContent());
        $this->assertSame('image/png', $info['mime']);
        $this->assertSame(500, $info[0]);
    }

    public function test_qr_encodes_the_public_invitation_url(): void
    {
        $svg = $this->actingAs($this->invitation->user)->get(route('invitations.qr.svg', $this->invitation))
            ->assertOk()->assertHeader('Content-Type', 'image/svg+xml')->getContent();

        $this->assertStringStartsWith('<svg', ltrim($svg));
        // Two QR codes for different URLs must differ; same URL must be stable.
        $again = $this->actingAs($this->invitation->user)->get(route('invitations.qr.svg', $this->invitation))->getContent();
        $this->assertSame($svg, $again);
        $this->invitation->forceFill(['slug' => 'other-slug'])->save();
        $this->assertNotSame($svg, $this->actingAs($this->invitation->user)->get(route('invitations.qr.svg', $this->invitation))->getContent());
    }

    public function test_printable_qr_card_renders_marathi_in_html(): void
    {
        $this->actingAs($this->invitation->user)
            ->get(route('invitations.qr.card', $this->invitation))
            ->assertOk()
            ->assertSee('नंदिनी ❤ महेंद्र')
            ->assertSee('data:image/png;base64,', false)
            ->assertSee(url('/nandini-weds-mahendra'));
    }

    public function test_qr_and_share_settings_are_private_to_the_owner(): void
    {
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->get(route('invitations.qr.png', $this->invitation))->assertNotFound();
        $this->actingAs($intruder)->get(route('invitations.qr.card', $this->invitation))->assertNotFound();
        $this->actingAs($intruder)->put(route('invitations.share.message', $this->invitation), ['share_message_mr' => 'spam'])->assertNotFound();
        $this->assertNull($this->invitation->fresh()->share_message_mr);
    }
}
