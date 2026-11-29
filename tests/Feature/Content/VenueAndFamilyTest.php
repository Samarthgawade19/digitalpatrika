<?php

namespace Tests\Feature\Content;

use App\Enums\BuilderStep;
use App\Enums\FamilySide;
use App\Models\Invitation;
use App\Models\User;
use App\Support\MapCoordinates;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class VenueAndFamilyTest extends TestCase
{
    use RefreshDatabase;

    public static function mapLinks(): array
    {
        return [
            ['https://www.google.com/maps/place/Jay+Shankar+Lawns/@20.0193,73.8167,17z', [20.0193, 73.8167]],
            ['https://www.google.com/maps/place/X/data=!3m1!4b1!4m6!3m5!1s0x0:0x0!8m2!3d20.0201!4d73.8155', [20.0201, 73.8155]],
            ['https://maps.google.com/?q=18.5204,73.8567', [18.5204, 73.8567]],
            ['https://www.google.com/maps/search/?api=1&query=19.076%2C72.8777', [19.076, 72.8777]],
            ['https://maps.app.goo.gl/abc123XYZ', null],
            ['javascript:alert("@20.1,73.1")', null],
        ];
    }

    #[DataProvider('mapLinks')]
    public function test_coordinates_are_extracted_from_google_maps_links(string $url, ?array $expected): void
    {
        $this->assertSame($expected, MapCoordinates::fromUrl($url));
    }

    public function test_venue_is_saved_and_coordinates_filled_from_pasted_link(): void
    {
        $invitation = Invitation::factory()->create();

        $this->actingAs($invitation->user)
            ->putJson(route('invitations.venue.update', $invitation), [
                'name' => 'Jay Shankar Festival Lawns',
                'name_mr' => 'जय शंकर फेस्टिवल लॉन्स',
                'address_mr' => 'पंचवटी, नाशिक',
                'google_maps_url' => 'https://www.google.com/maps/place/X/@20.0193,73.8167,17z',
            ])
            ->assertOk()
            ->assertJson(['saved' => true])
            ->assertJsonPath('embed', 'https://maps.google.com/maps?q=20.0193000%2C73.8167000&z=15&output=embed');

        $venue = $invitation->fresh()->venue;
        $this->assertSame('जय शंकर फेस्टिवल लॉन्स', $venue->name_mr);
        $this->assertEquals(20.0193, (float) $venue->latitude);

        // Saving again updates the same single venue row.
        $this->actingAs($invitation->user)->put(route('invitations.venue.update', $invitation), ['name' => 'New Hall']);
        $this->assertSame(1, $invitation->venue()->count());
        $this->assertSame('New Hall', $invitation->fresh()->venue->name);
    }

    public function test_venue_validation_rejects_unsafe_links_and_bad_coordinates(): void
    {
        $invitation = Invitation::factory()->create();

        $this->actingAs($invitation->user)
            ->put(route('invitations.venue.update', $invitation), [
                'name' => '', 'google_maps_url' => 'javascript:alert(1)', 'latitude' => 200, 'longitude' => 73,
            ])
            ->assertSessionHasErrors(['name', 'google_maps_url', 'latitude']);
    }

    public function test_public_page_shows_map_button_with_venue(): void
    {
        $invitation = Invitation::factory()->published()->create();
        $invitation->venue()->create(['name' => 'Hall', 'name_mr' => 'मंगल कार्यालय', 'latitude' => 18.5204, 'longitude' => 73.8567]);

        $this->get('/'.$invitation->slug)
            ->assertSee('मंगल कार्यालय')
            ->assertSee('नकाशावर स्थळ पहा')
            ->assertSee('https://www.google.com/maps/search/?api=1&amp;query=18.5204000%2C73.8567000', false);
    }

    public function test_family_members_crud_and_move_within_side(): void
    {
        $invitation = Invitation::factory()->create();
        $this->actingAs($invitation->user);

        $this->get(route('invitations.builder', [$invitation, BuilderStep::Family]))->assertOk()->assertSee('आजी-आजोबा');

        foreach ([['bride', 'आई-वडील', 'सौ. सुनिता व श्री. श्रावण'], ['bride', 'आजी-आजोबा', 'सौ. मथुराबाई व कै. रतन'], ['groom', 'आई-वडील', 'सौ. संजीवनी व श्री. सुधाकर']] as [$side, $rel, $names]) {
            $this->post(route('invitations.family.store', $invitation), ['side' => $side, 'relation_mr' => $rel, 'names_mr' => $names, 'note_mr' => 'यांची कन्या'])
                ->assertSessionHasNoErrors();
        }

        $bride = $invitation->familyMembers()->where('side', 'bride')->get();
        $this->post(route('invitations.family.move', [$invitation, $bride[1]]), ['direction' => 'up']);

        $order = $invitation->fresh()->familyMembers->where('side', FamilySide::Bride)->pluck('relation_mr')->values()->all();
        $this->assertSame(['आजी-आजोबा', 'आई-वडील'], $order);

        $this->putJson(route('invitations.family.update', [$invitation, $bride[0]]), ['side' => 'bride', 'names_mr' => 'नवीन नावे'])->assertOk();
        $this->assertSame('नवीन नावे', $bride[0]->fresh()->names_mr);

        $this->delete(route('invitations.family.destroy', [$invitation, $bride[0]]));
        $this->assertModelMissing($bride[0]);

        $this->post(route('invitations.family.store', $invitation), ['side' => 'cousin', 'names_mr' => ''])
            ->assertSessionHasErrors(['side', 'names_mr']);
    }

    public function test_other_customers_cannot_edit_venue_or_family(): void
    {
        $invitation = Invitation::factory()->create();
        $member = $invitation->familyMembers()->create(['side' => 'bride', 'names_mr' => 'मूळ', 'sort_order' => 1]);
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->put(route('invitations.venue.update', $invitation), ['name' => 'Hacked'])->assertNotFound();
        $this->actingAs($intruder)->put(route('invitations.family.update', [$invitation, $member]), ['side' => 'bride', 'names_mr' => 'हॅक'])->assertNotFound();

        $this->assertNull($invitation->fresh()->venue);
        $this->assertSame('मूळ', $member->fresh()->names_mr);
    }
}
