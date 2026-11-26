<?php

namespace Tests\Feature\Customer;

use App\Models\Invitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_view_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_empty_dashboard_renders(): void
    {
        $this->actingAs(User::factory()->create(['name' => 'महेंद्र']))
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('नमस्कार, महेंद्र')
            ->assertSee('अजून एकही निमंत्रण नाही');
    }

    public function test_dashboard_only_shows_the_customers_own_invitations(): void
    {
        $me = User::factory()->create();
        $other = User::factory()->create();

        Invitation::factory()->for($me)->published()->create(['slug' => 'my-own-wedding', 'views_count' => 7]);
        Invitation::factory()->for($me)->create(['slug' => 'my-draft']);
        Invitation::factory()->for($other)->published()->create(['slug' => 'someone-elses-wedding', 'views_count' => 100]);

        $response = $this->actingAs($me)->get('/dashboard')->assertOk();

        $response->assertSee('/my-own-wedding')
            ->assertSee('/my-draft')
            ->assertDontSee('someone-elses-wedding');

        $this->assertSame(2, $response->viewData('totalInvitations'));
        $this->assertSame(1, $response->viewData('publishedCount'));
        $this->assertSame(1, $response->viewData('draftCount'));
        $this->assertSame(7, $response->viewData('totalViews'));
    }
}
