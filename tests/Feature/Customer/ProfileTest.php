<?php

namespace Tests\Feature\Customer;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_renders(): void
    {
        $this->actingAs(User::factory()->create())->get('/profile')->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/profile')
            ->put('/user/profile-information', [
                'name' => 'नंदिनी',
                'email' => 'New@Example.com',
                'phone' => '+919876543210',
            ])
            ->assertRedirect('/profile')
            ->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('नंदिनी', $user->name);
        $this->assertSame('new@example.com', $user->email);
        $this->assertSame('+919876543210', $user->phone);
    }

    public function test_profile_update_cannot_change_role(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/user/profile-information', [
            'name' => 'X', 'email' => $user->email, 'role' => 'admin',
        ]);

        $this->assertSame(UserRole::Customer, $user->fresh()->role);
    }

    public function test_password_can_be_updated_with_current_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/user/password', [
            'current_password' => 'password',
            'password' => 'New-Secret-456',
            'password_confirmation' => 'New-Secret-456',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('New-Secret-456', $user->fresh()->password));
    }

    public function test_password_update_requires_correct_current_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/user/password', [
            'current_password' => 'wrong',
            'password' => 'New-Secret-456',
            'password_confirmation' => 'New-Secret-456',
        ])->assertSessionHasErrorsIn('updatePassword', 'current_password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }
}
