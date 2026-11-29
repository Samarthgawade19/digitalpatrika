<?php

namespace Tests\Feature\Content;

use App\Enums\BuilderStep;
use App\Models\Event;
use App\Models\Invitation;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventsTest extends TestCase
{
    use RefreshDatabase;

    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();
        $plan = Plan::factory()->create(['max_events' => 3]);
        $this->invitation = Invitation::factory()->create(['plan_id' => $plan->id]);
    }

    private function eventData(array $overrides = []): array
    {
        return array_merge([
            'title_mr' => 'हळदी समारंभ',
            'title' => 'Haldi',
            'event_date' => '2026-12-10',
            'start_time' => '10:00',
            'venue_name' => 'ABC Hall, Baramati',
            'description_mr' => 'आपली उपस्थिती लाभावी ही नम्र विनंती.',
            'icon' => 'haldi',
        ], $overrides);
    }

    public function test_events_step_renders_with_presets(): void
    {
        $this->actingAs($this->invitation->user)
            ->get(route('invitations.builder', [$this->invitation, BuilderStep::Events]))
            ->assertOk()
            ->assertSee('मेहंदी समारंभ')
            ->assertSee('0 / 3');
    }

    public function test_customer_can_add_events_in_order(): void
    {
        $user = $this->invitation->user;

        $this->actingAs($user)->post(route('invitations.events.store', $this->invitation), $this->eventData())
            ->assertRedirect(route('invitations.builder', [$this->invitation, BuilderStep::Events]))
            ->assertSessionHasNoErrors();
        $this->actingAs($user)->post(route('invitations.events.store', $this->invitation), $this->eventData(['title_mr' => 'विवाह सोहळा', 'icon' => 'wedding']));

        $events = $this->invitation->fresh()->events;
        $this->assertSame(['हळदी समारंभ', 'विवाह सोहळा'], $events->pluck('title_mr')->all());
        $this->assertSame('2026-12-10', $events[0]->event_date->format('Y-m-d'));
        $this->assertSame([1, 2], $events->pluck('sort_order')->all());
    }

    public function test_events_appear_on_public_page_with_marathi_time(): void
    {
        $this->invitation->forceFill(['status' => 'published', 'published_at' => now()])->save();
        $this->actingAs($this->invitation->user)->post(route('invitations.events.store', $this->invitation), $this->eventData());

        $this->get('/'.$this->invitation->slug)
            ->assertSee('हळदी समारंभ')
            ->assertSee('१० डिसेंबर २०२६')
            ->assertSee('सकाळी १०:००')
            ->assertSee('ABC Hall, Baramati');
    }

    public function test_plan_event_limit_is_enforced_server_side(): void
    {
        $user = $this->invitation->user;
        foreach (range(1, 3) as $i) {
            $this->actingAs($user)->post(route('invitations.events.store', $this->invitation), $this->eventData(['title_mr' => "कार्यक्रम {$i}"]));
        }

        $this->actingAs($user)->post(route('invitations.events.store', $this->invitation), $this->eventData(['title_mr' => 'जास्तीचा']))
            ->assertSessionHasErrors(['title_mr' => __('content.events.limit', ['max' => 3])]);

        $this->assertCount(3, $this->invitation->fresh()->events);
    }

    public function test_event_validation(): void
    {
        $this->actingAs($this->invitation->user)
            ->post(route('invitations.events.store', $this->invitation), $this->eventData([
                'title_mr' => '', 'event_date' => '10/12/2026', 'start_time' => '25:00',
                'map_url' => 'javascript:alert(1)', 'icon' => '<svg onload=alert(1)>',
            ]))
            ->assertSessionHasErrors(['title_mr', 'event_date', 'start_time', 'map_url', 'icon']);

        $this->assertCount(0, $this->invitation->fresh()->events);
    }

    public function test_event_can_be_updated_via_autosave_moved_and_deleted(): void
    {
        $user = $this->invitation->user;
        $this->actingAs($user);
        foreach (['पहिला', 'दुसरा', 'तिसरा'] as $title) {
            $this->post(route('invitations.events.store', $this->invitation), $this->eventData(['title_mr' => $title]));
        }
        [$first, $second, $third] = $this->invitation->fresh()->events;

        $this->putJson(route('invitations.events.update', [$this->invitation, $second]), $this->eventData(['title_mr' => 'मेहंदी समारंभ']))
            ->assertOk()->assertJson(['saved' => true]);
        $this->assertSame('मेहंदी समारंभ', $second->fresh()->title_mr);

        $this->post(route('invitations.events.move', [$this->invitation, $third]), ['direction' => 'up']);
        $this->assertSame(['पहिला', 'तिसरा', 'मेहंदी समारंभ'], $this->invitation->fresh()->events->pluck('title_mr')->all());

        $this->delete(route('invitations.events.destroy', [$this->invitation, $first]));
        $this->assertModelMissing($first);
    }

    public function test_events_of_another_invitation_cannot_be_touched_through_my_invitation(): void
    {
        $other = Invitation::factory()->create();
        $foreignEvent = $other->events()->create(['title_mr' => 'परका कार्यक्रम', 'sort_order' => 1]);
        $user = $this->invitation->user;

        // My invitation in the URL, someone else's event id → scoped binding 404
        $this->actingAs($user)->put(route('invitations.events.update', [$this->invitation, $foreignEvent]), $this->eventData())->assertNotFound();
        $this->actingAs($user)->delete(route('invitations.events.destroy', [$this->invitation, $foreignEvent]))->assertNotFound();
        // Their invitation in the URL → policy 404
        $this->actingAs($user)->delete(route('invitations.events.destroy', [$other, $foreignEvent]))->assertNotFound();
        $this->actingAs(User::factory()->create())->post(route('invitations.events.store', $this->invitation), $this->eventData())->assertNotFound();

        $this->assertModelExists($foreignEvent);
        $this->assertSame('परका कार्यक्रम', $foreignEvent->fresh()->title_mr);
        $this->assertSame(0, Event::where('invitation_id', $this->invitation->id)->count());
    }
}
