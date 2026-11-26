<?php

namespace Database\Factories;

use App\Enums\InvitationStatus;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Factories build models unguarded, so protected attributes (owner, slug, status)
 * can be set here for tests/seeding while staying protected from request input.
 *
 * @extends Factory<Invitation>
 */
class InvitationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'template_id' => Template::factory(),
            'slug' => 'nandini-weds-mahendra-'.Str::lower(Str::random(6)),
            'bride_name' => 'Nandini',
            'groom_name' => 'Mahendra',
            'bride_name_mr' => 'नंदिनी',
            'groom_name_mr' => 'महेंद्र',
            'wedding_at' => now()->addMonths(2)->setTime(12, 35),
            'headline_mr' => 'शुभविवाह',
            'message_mr' => 'आपली उपस्थिती लाभावी ही नम्र विनंती.',
            'status' => InvitationStatus::Draft,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => InvitationStatus::Published,
            'published_at' => now(),
        ]);
    }

    public function expired(): static
    {
        return $this->published()->state(fn () => ['expires_at' => now()->subDay()]);
    }

    public function suspended(): static
    {
        return $this->state(fn () => [
            'status' => InvitationStatus::Suspended,
            'suspended_at' => now(),
        ]);
    }
}
