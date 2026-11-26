<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'नंदिनी लिंडायत',
            'email' => 'nandini@example.com',
            'phone' => '98765 43210',
            'password' => 'Secret-Pass-123',
            'password_confirmation' => 'Secret-Pass-123',
        ], $overrides);
    }

    public function test_registration_screen_renders(): void
    {
        $this->get('/register')->assertOk()->assertSee('नवीन खाते तयार करा');
    }

    public function test_new_customer_can_register(): void
    {
        $this->post('/register', $this->validPayload())
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();

        $user = User::where('email', 'nandini@example.com')->firstOrFail();
        $this->assertSame(UserRole::Customer, $user->role);
        $this->assertSame('नंदिनी लिंडायत', $user->name, 'Marathi Unicode names must round-trip intact');
        $this->assertSame('9876543210', $user->phone);
        $this->assertTrue($user->is_active);
    }

    public function test_registration_cannot_escalate_role_via_mass_assignment(): void
    {
        $this->post('/register', $this->validPayload(['role' => 'admin', 'is_active' => 0]));

        $user = User::where('email', 'nandini@example.com')->firstOrFail();
        $this->assertSame(UserRole::Customer, $user->role);
        $this->assertTrue($user->is_active);
    }

    public function test_registration_is_logged(): void
    {
        $this->post('/register', $this->validPayload());

        $this->assertDatabaseHas('activity_logs', ['action' => 'auth.registered']);
    }

    public function test_email_must_be_unique_case_insensitively(): void
    {
        User::factory()->create(['email' => 'nandini@example.com']);

        $this->post('/register', $this->validPayload(['email' => 'Nandini@Example.com']))
            ->assertSessionHasErrors('email');
    }

    public function test_invalid_indian_mobile_number_is_rejected(): void
    {
        $this->post('/register', $this->validPayload(['phone' => '12345']))
            ->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    public function test_phone_is_optional(): void
    {
        $this->post('/register', $this->validPayload(['phone' => '']))
            ->assertSessionHasNoErrors();
    }

    public function test_password_confirmation_must_match(): void
    {
        $this->post('/register', $this->validPayload(['password_confirmation' => 'different']))
            ->assertSessionHasErrors('password');
    }

    public function test_validation_messages_are_in_marathi(): void
    {
        $this->post('/register', $this->validPayload(['name' => '']))
            ->assertSessionHasErrors(['name' => 'नाव भरणे आवश्यक आहे.']);
    }

    public function test_html_is_stripped_from_name(): void
    {
        $this->post('/register', $this->validPayload(['name' => '<script>alert(1)</script>Nandini']));

        $this->assertSame('alert(1)Nandini', User::firstWhere('email', 'nandini@example.com')->name);
    }
}
