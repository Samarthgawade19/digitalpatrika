<?php

namespace Tests\Feature\Templates;

use App\Enums\BuilderStep;
use App\Enums\SectionType;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use App\Services\InvitationService;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesignStepTest extends TestCase
{
    use RefreshDatabase;

    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TemplateSeeder::class);
        $this->invitation = Invitation::factory()->create(['template_id' => Template::where('key', 'paramparik')->value('id')]);
        app(InvitationService::class)->syncSections($this->invitation, $this->invitation->template);
    }

    private function payload(string $palette, array $order, array $disabled = []): array
    {
        $sections = [];
        foreach ($order as $type) {
            $sections[$type] = ['type' => $type, 'enabled' => in_array($type, $disabled, true) ? '0' : '1'];
        }

        return ['palette' => $palette, 'sections' => $sections];
    }

    public function test_design_step_shows_template_palettes_and_sections(): void
    {
        $this->actingAs($this->invitation->user)
            ->get(route('invitations.builder', [$this->invitation, BuilderStep::Design]))
            ->assertOk()
            ->assertSee('कुंकू लाल')->assertSee('हळद-हिरवा')->assertSee('मोरपंखी')
            ->assertSee(SectionType::Gallery->label())
            ->assertDontSee('name="sections[rsvp][type]"', false); // no view yet → no dead toggle
    }

    public function test_palette_and_section_order_are_saved(): void
    {
        $order = array_map(fn ($t) => $t->value, SectionType::cases());
        // move events right after hero and hide gallery
        $order = array_values(array_unique(['hero', 'events', ...$order]));

        $this->actingAs($this->invitation->user)
            ->putJson(route('invitations.update.design', $this->invitation), $this->payload('mor', $order, ['gallery']))
            ->assertOk()->assertJson(['saved' => true]);

        $fresh = $this->invitation->fresh();
        $this->assertSame('mor', $fresh->theme_overrides['palette']);
        $this->assertSame([SectionType::Hero, SectionType::Events], $fresh->sections->take(2)->pluck('section_type')->all());
        $this->assertFalse($fresh->sections->firstWhere('section_type', SectionType::Gallery)->enabled);
    }

    public function test_cover_stays_first_and_footer_last_whatever_order_is_submitted(): void
    {
        $order = array_map(fn ($t) => $t->value, SectionType::cases());
        $order = array_values(array_unique(['footer', 'events', ...$order]));

        $this->actingAs($this->invitation->user)
            ->put(route('invitations.update.design', $this->invitation), $this->payload('kunku', $order))
            ->assertSessionHasNoErrors();

        $types = $this->invitation->fresh()->sections->pluck('section_type');
        $this->assertSame(SectionType::Hero, $types->first());
        $this->assertSame(SectionType::Events, $types[1]);
        $this->assertSame(SectionType::Footer, $types->last());
    }

    public function test_hero_cannot_be_disabled(): void
    {
        $order = array_map(fn ($t) => $t->value, SectionType::cases());

        $this->actingAs($this->invitation->user)
            ->put(route('invitations.update.design', $this->invitation), $this->payload('kunku', $order, ['hero']))
            ->assertSessionHasNoErrors();

        $this->assertTrue($this->invitation->fresh()->sections->firstWhere('section_type', SectionType::Hero)->enabled);
    }

    public function test_palette_from_another_template_or_bogus_values_are_rejected(): void
    {
        $order = array_map(fn ($t) => $t->value, SectionType::cases());

        $this->actingAs($this->invitation->user)
            ->putJson(route('invitations.update.design', $this->invitation), $this->payload('jambhala', $order))
            ->assertStatus(422)->assertJsonValidationErrors('palette');

        $this->actingAs($this->invitation->user)
            ->putJson(route('invitations.update.design', $this->invitation), ['palette' => 'kunku', 'sections' => [['type' => 'evil_section', 'enabled' => 1]]])
            ->assertStatus(422)->assertJsonValidationErrors('sections.0.type');
    }

    public function test_other_customers_cannot_change_design(): void
    {
        $order = array_map(fn ($t) => $t->value, SectionType::cases());

        $this->actingAs(User::factory()->create())
            ->put(route('invitations.update.design', $this->invitation), $this->payload('mor', $order))
            ->assertNotFound();

        $this->assertNull($this->invitation->fresh()->theme_overrides);
    }
}
