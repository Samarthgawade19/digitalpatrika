<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_defaults_to_marathi(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('lang="mr"', false)
            ->assertSee('डिजिटल निमंत्रण');
    }

    public function test_guest_can_switch_to_english(): void
    {
        $this->from('/')->post('/locale', ['locale' => 'en'])->assertRedirect('/');

        $this->get('/')->assertSee('lang="en"', false)->assertSee('Digital Nimantran');
    }

    public function test_logged_in_users_locale_is_persisted(): void
    {
        $user = User::factory()->create(['locale' => 'mr']);

        $this->actingAs($user)->post('/locale', ['locale' => 'en']);

        $this->assertSame('en', $user->fresh()->locale);
        $this->actingAs($user->fresh())->get('/dashboard')->assertSee('Overview of your digital invitations');
    }

    public function test_unsupported_locale_is_rejected(): void
    {
        $this->post('/locale', ['locale' => 'fr'])->assertSessionHasErrors('locale');
    }

    public function test_locale_switch_never_redirects_off_site(): void
    {
        $location = $this->withHeader('referer', 'https://evil.example.com/phish')
            ->post('/locale', ['locale' => 'en'])
            ->assertRedirect()
            ->headers->get('Location');

        $this->assertStringStartsWith(config('app.url'), $location);
        $this->assertStringNotContainsString('evil.example.com', $location);
    }

    public function test_locale_switch_returns_to_same_site_page(): void
    {
        $this->withHeader('referer', config('app.url').'/profile?tab=1')
            ->post('/locale', ['locale' => 'en'])
            ->assertRedirect(config('app.url').'/profile?tab=1');
    }

    public function test_home_lists_active_plans_from_database_with_rupee_price(): void
    {
        Plan::factory()->paid(49900)->create(['name' => 'Basic', 'name_mr' => 'बेसिक', 'sort_order' => 1]);
        Plan::factory()->create(['name' => 'Hidden', 'name_mr' => 'लपलेला', 'is_active' => false]);

        $this->get('/')->assertSee('बेसिक')->assertSee('₹499')->assertDontSee('लपलेला');
    }
}
