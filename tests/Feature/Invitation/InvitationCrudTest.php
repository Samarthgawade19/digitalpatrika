<?php

namespace Tests\Feature\Invitation;

use App\Enums\BuilderStep;
use App\Enums\InvitationStatus;
use App\Enums\SectionType;
use App\Models\Invitation;
use App\Models\Plan;
use App\Models\Template;
use App\Models\User;
use App\Services\InvitationService;
use App\Services\SlugService;
use Database\Seeders\PlanSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([PlanSeeder::class, TemplateSeeder::class]);
    }

    public function test_create_page_lists_only_active_templates(): void
    {
        Template::where('key', 'rajeshahi')->update(['is_active' => false]);

        $this->actingAs(User::factory()->create())
            ->get(route('invitations.create'))
            ->assertOk()
            ->assertSee('पारंपरिक')
            ->assertSee('पेशवाई')
            ->assertDontSee('आधुनिक') // hidden by the seeder
            ->assertDontSee('राजेशाही');
    }

    public function test_customer_can_create_invitation_with_selected_template(): void
    {
        $user = User::factory()->create();
        $template = Template::where('key', 'mangal')->first();

        $response = $this->actingAs($user)->post(route('invitations.store'), [
            'template_id' => $template->id,
            'bride_name_mr' => 'नंदिनी',
            'groom_name_mr' => 'महेंद्र',
            'bride_name' => 'Nandini',
            'groom_name' => 'Mahendra',
            // Attempted mass assignment of protected attributes:
            'user_id' => 999, 'status' => 'published', 'slug' => 'hijack', 'plan_id' => 4,
        ]);

        $invitation = Invitation::firstOrFail();
        $response->assertRedirect(route('invitations.builder', [$invitation, BuilderStep::Couple]));

        $this->assertSame($user->id, $invitation->user_id);
        $this->assertSame($template->id, $invitation->template_id);
        $this->assertSame('nandini-weds-mahendra', $invitation->slug);
        $this->assertSame(InvitationStatus::Draft, $invitation->status);
        $this->assertSame(Plan::where('code', 'free')->value('id'), $invitation->plan_id);
        $this->assertSame('नंदिनी', $invitation->bride_name_mr);
        $this->assertDatabaseHas('activity_logs', ['action' => 'invitation.created', 'user_id' => $user->id]);
    }

    public function test_new_invitation_gets_sections_in_template_order(): void
    {
        $user = User::factory()->create();
        $template = Template::where('key', 'kokan')->first();

        $this->actingAs($user)->post(route('invitations.store'), [
            'template_id' => $template->id, 'bride_name_mr' => 'नेहा', 'groom_name_mr' => 'अमित',
        ]);

        $sections = Invitation::first()->sections;
        $this->assertCount(count(SectionType::cases()), $sections);
        $this->assertSame(SectionType::Hero, $sections->first()->section_type);
        $this->assertSame(SectionType::Message, $sections[1]->section_type, 'Kokan puts the message second');
        $this->assertFalse($sections->firstWhere('section_type', SectionType::Rsvp)->enabled);
    }

    public function test_marathi_only_names_produce_transliterated_slug(): void
    {
        $this->actingAs(User::factory()->create())->post(route('invitations.store'), [
            'template_id' => Template::first()->id, 'bride_name_mr' => 'प्रिया', 'groom_name_mr' => 'राहुल',
        ]);

        $this->assertSame('priya-weds-rahul', Invitation::first()->slug);
    }

    public function test_store_validation(): void
    {
        $user = User::factory()->create();
        $inactive = Template::factory()->inactive()->create();

        $this->actingAs($user)->post(route('invitations.store'), [
            'template_id' => $inactive->id, 'bride_name_mr' => '', 'groom_name_mr' => str_repeat('अ', 151),
            'bride_name' => '<script>',
        ])->assertSessionHasErrors(['template_id', 'bride_name_mr', 'groom_name_mr', 'bride_name']);

        $this->assertDatabaseCount('invitations', 0);
    }

    public function test_index_lists_only_own_invitations(): void
    {
        $me = User::factory()->create();
        Invitation::factory()->for($me)->create(['slug' => 'mine-1']);
        Invitation::factory()->create(['slug' => 'not-mine']);

        $this->actingAs($me)->get(route('invitations.index'))
            ->assertOk()->assertSee('/mine-1')->assertDontSee('not-mine');
    }

    public function test_every_builder_step_renders(): void
    {
        $invitation = Invitation::factory()->create(['template_id' => Template::first()->id]);

        foreach (BuilderStep::cases() as $step) {
            $this->actingAs($invitation->user)
                ->get(route('invitations.builder', [$invitation, $step]))
                ->assertOk()
                ->assertSee(__('builder.step_of', ['current' => $step->number(), 'total' => BuilderStep::total()]));
        }

        $this->assertSame(BuilderStep::total(), $invitation->fresh()->builder_step);
    }

    public function test_unknown_builder_step_is_404(): void
    {
        $invitation = Invitation::factory()->create();

        $this->actingAs($invitation->user)->get("/invitations/{$invitation->id}/builder/hacker")->assertNotFound();
    }

    public function test_every_builder_step_is_implemented_and_none_shows_coming_soon(): void
    {
        $invitation = Invitation::factory()->create();

        foreach (BuilderStep::cases() as $step) {
            $this->assertTrue($step->isAvailable(), "{$step->value} should be available");
            $this->actingAs($invitation->user)
                ->get(route('invitations.builder', [$invitation, $step]))
                ->assertOk()
                ->assertDontSee(__('builder.coming_soon_body'));
        }
    }

    public function test_couple_step_saves_and_redirects_to_next_step(): void
    {
        $invitation = Invitation::factory()->create();

        $this->actingAs($invitation->user)->put(route('invitations.update.couple', $invitation), [
            'bride_name_mr' => 'नंदिनी', 'groom_name_mr' => 'महेंद्र',
            'bride_title_mr' => 'चि. सौ. कां.', 'bride_about_mr' => 'M.Sc. Organic Chemistry',
            'introduction_mr' => 'नाती जन्मोजन्मींची…',
            'next' => '1',
        ])->assertRedirect(route('invitations.builder', [$invitation, BuilderStep::Details]));

        $fresh = $invitation->fresh();
        $this->assertSame('चि. सौ. कां.', $fresh->bride_title_mr);
        $this->assertSame('नाती जन्मोजन्मींची…', $fresh->introduction_mr);
    }

    public function test_autosave_returns_json_and_persists(): void
    {
        $invitation = Invitation::factory()->create();

        $this->actingAs($invitation->user)
            ->putJson(route('invitations.update.couple', $invitation), [
                'bride_name_mr' => 'नेहा', 'groom_name_mr' => 'अमित',
            ])
            ->assertOk()
            ->assertJson(['saved' => true, 'message' => __('builder.autosaved')]);

        $this->assertSame('नेहा', $invitation->fresh()->bride_name_mr);
    }

    public function test_autosave_validation_errors_return_422_in_marathi_and_save_nothing(): void
    {
        $invitation = Invitation::factory()->create(['bride_name_mr' => 'नंदिनी']);

        $this->actingAs($invitation->user)
            ->putJson(route('invitations.update.couple', $invitation), ['bride_name_mr' => '', 'groom_name_mr' => 'महेंद्र'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['bride_name_mr']);

        $this->assertSame('नंदिनी', $invitation->fresh()->bride_name_mr);
    }

    public function test_details_step_combines_date_and_time_in_ist(): void
    {
        $invitation = Invitation::factory()->create(['wedding_at' => null]);

        $this->actingAs($invitation->user)->put(route('invitations.update.details', $invitation), [
            'wedding_date' => '2026-12-10',
            'wedding_time' => '12:35',
            'headline_mr' => 'शुभविवाह',
            'message_mr' => "पहिली ओळ\nदुसरी ओळ",
        ])->assertSessionHasNoErrors();

        $fresh = $invitation->fresh();
        $this->assertSame('2026-12-10 12:35', $fresh->wedding_at->setTimezone('Asia/Kolkata')->format('Y-m-d H:i'));
        $this->assertSame("पहिली ओळ\nदुसरी ओळ", $fresh->message_mr);
    }

    public function test_details_step_rejects_invalid_date_and_time(): void
    {
        $invitation = Invitation::factory()->create();

        $this->actingAs($invitation->user)->put(route('invitations.update.details', $invitation), [
            'wedding_date' => '10-12-2026', 'wedding_time' => '25:99',
        ])->assertSessionHasErrors(['wedding_date', 'wedding_time']);

        $this->actingAs($invitation->user)->put(route('invitations.update.details', $invitation), [
            'wedding_time' => '10:00',
        ])->assertSessionHasErrors(['wedding_date']);
    }

    public function test_template_can_be_changed_and_sections_reordered(): void
    {
        $invitation = Invitation::factory()->create(['template_id' => Template::where('key', 'paramparik')->value('id')]);
        app(InvitationService::class)->syncSections($invitation, $invitation->template);
        $invitation->sections()->where('section_type', 'gallery')->update(['enabled' => false]);

        $rajeshahi = Template::where('key', 'rajeshahi')->first();
        $this->actingAs($invitation->user)
            ->put(route('invitations.update.template', $invitation), ['template_id' => $rajeshahi->id])
            ->assertSessionHasNoErrors();

        $fresh = $invitation->fresh();
        $this->assertSame($rajeshahi->id, $fresh->template_id);
        $this->assertFalse($fresh->sections->firstWhere('section_type', SectionType::Gallery)->enabled, 'customer choices are kept');
        $this->assertSame(SectionType::Introduction, $fresh->sections[1]->section_type, 'new template order applied');
    }

    public function test_cannot_switch_to_inactive_template(): void
    {
        $invitation = Invitation::factory()->create();
        $inactive = Template::factory()->inactive()->create();

        $this->actingAs($invitation->user)
            ->put(route('invitations.update.template', $invitation), ['template_id' => $inactive->id])
            ->assertSessionHasErrors('template_id');
    }

    public function test_delete_is_soft_and_keeps_slug_reserved(): void
    {
        $invitation = Invitation::factory()->create(['slug' => 'keep-this-slug']);

        $this->actingAs($invitation->user)
            ->delete(route('invitations.destroy', $invitation))
            ->assertRedirect(route('invitations.index'));

        $this->assertSoftDeleted($invitation);
        $this->assertFalse(app(SlugService::class)->isAvailable('keep-this-slug'));
        $this->actingAs($invitation->user)->get(route('invitations.builder', [$invitation, BuilderStep::Couple]))->assertNotFound();
    }
}
