<?php

namespace Tests\Feature\Templates;

use App\Enums\BuilderStep;
use App\Models\Invitation;
use App\Models\Template;
use App\Services\InvitationRenderer;
use Database\Seeders\PlanSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Opening cover, guest-name personalisation and the akshata shower. */
class InvitationExperienceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['cache.default' => 'array']);
        $this->seed([PlanSeeder::class, TemplateSeeder::class]);
    }

    public function test_every_active_template_has_an_opener_and_akshata(): void
    {
        foreach (Template::where('is_active', true)->get() as $template) {
            $this->get(route('pages.template-demo', $template))->assertOk()
                ->assertSee('data-opener', false)
                ->assertSee('data-opener-open', false)
                ->assertSee('data-akshata', false)
                ->assertSee(__('invitation.opener.open', [], 'mr'));
        }
    }

    public function test_templates_pick_their_own_opener_style(): void
    {
        foreach (['peshwai' => 'doors', 'gajraj' => 'curtain', 'kokan' => 'envelope'] as $key => $style) {
            $this->get(route('pages.template-demo', Template::where('key', $key)->first()))
                ->assertSee("inv-opener--{$style}", false);
        }
    }

    public function test_guest_name_is_never_rendered_by_the_server(): void
    {
        $invitation = Invitation::factory()->published()->create(['slug' => 'guest-test', 'template_id' => Template::where('key', 'paramparik')->value('id')]);

        $this->get('/guest-test?to='.rawurlencode('<script>alert(1)</script>Patil'))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('Patil')
            ->assertSee('data-opener-guest-name', false);
        $this->assertSame('guest-test', $invitation->slug);
    }

    public function test_opener_settings_are_sanitised(): void
    {
        $renderer = app(InvitationRenderer::class);

        $this->assertSame(
            ['style' => 'doors', 'panel' => 'primary', 'trim' => 'accent', 'ink' => 'bg'],
            $renderer->opener(['opener' => ['style' => 'explode', 'panel' => 'red;}body{', 'trim' => '', 'ink' => ['x']]]),
        );
        $this->assertSame(
            ['style' => 'curtain', 'panel' => 'velvet', 'trim' => 'gold', 'ink' => 'cream'],
            $renderer->opener(['opener' => ['style' => 'curtain', 'panel' => 'velvet', 'trim' => 'gold', 'ink' => 'cream']]),
        );
        $this->assertSame('doors', $renderer->opener([])['style']);
    }

    public function test_share_panel_offers_personalised_guest_links(): void
    {
        $invitation = Invitation::factory()->published()->create(['template_id' => Template::first()->id]);

        $this->actingAs($invitation->user)
            ->get(route('invitations.builder', [$invitation, BuilderStep::Publish]))
            ->assertOk()
            ->assertSee(__('share.guest_title'))
            ->assertSee('?to=', false);
    }
}
