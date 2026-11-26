<?php

namespace Tests\Feature\Invitation;

use App\Models\Invitation;
use App\Models\User;
use App\Services\SlugService;
use App\Support\MarathiTransliterator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SlugTest extends TestCase
{
    use RefreshDatabase;

    public static function marathiNames(): array
    {
        return [
            ['नंदिनी', 'nandini'], ['महेंद्र', 'mahendra'], ['राहुल', 'rahul'], ['प्रिया', 'priya'],
            ['अमित', 'amit'], ['नेहा', 'neha'], ['ज्ञानेश्वर', 'dnyaneshwar'], ['क्षितिज', 'kshitij'],
            ['श्रेया', 'shreya'], ['स्वाती', 'swati'], ['लक्ष्मी', 'lakshmi'], ['ऐश्वर्या', 'aishwarya'],
        ];
    }

    #[DataProvider('marathiNames')]
    public function test_marathi_names_transliterate_to_readable_latin(string $marathi, string $latin): void
    {
        $this->assertSame($latin, MarathiTransliterator::toLatin($marathi));
    }

    public function test_suggest_builds_weds_slug_from_english_or_marathi_names(): void
    {
        $slugs = app(SlugService::class);

        $this->assertSame('nandini-weds-mahendra', $slugs->suggest('Nandini', 'Mahendra'));
        $this->assertSame('nandini-weds-mahendra', $slugs->suggest('नंदिनी', 'महेंद्र'));
        $this->assertSame('rahul-weds-priya', $slugs->suggest('Rahul Patil', 'Priya Joshi'), 'first names only');
        $this->assertSame('shubh-vivah', $slugs->suggest(null, null));
    }

    public function test_suggest_appends_number_on_collision_including_soft_deleted(): void
    {
        Invitation::factory()->create(['slug' => 'amit-weds-neha']);
        Invitation::factory()->create(['slug' => 'amit-weds-neha-2'])->delete();

        $this->assertSame('amit-weds-neha-3', app(SlugService::class)->suggest('Amit', 'Neha'));
    }

    public function test_availability_rules(): void
    {
        $slugs = app(SlugService::class);
        Invitation::factory()->create(['slug' => 'taken-slug']);

        $this->assertTrue($slugs->isAvailable('my-wedding-2026'));
        $this->assertFalse($slugs->isAvailable('taken-slug'));
        $this->assertFalse($slugs->isAvailable('login'), 'reserved');
        $this->assertFalse($slugs->isAvailable('admin'), 'reserved');
        $this->assertFalse($slugs->isAvailable('ab'), 'too short');
        $this->assertFalse($slugs->isAvailable(str_repeat('a', 81)), 'too long');
        $this->assertFalse($slugs->isAvailable('Upper-Case'));
        $this->assertFalse($slugs->isAvailable('-leading'));
        $this->assertFalse($slugs->isAvailable('double--hyphen'));
        $this->assertFalse($slugs->isAvailable('../etc/passwd'));
        $this->assertFalse($slugs->isAvailable('नंदिनी'));
    }

    public function test_customer_can_change_slug(): void
    {
        $invitation = Invitation::factory()->create();

        $this->actingAs($invitation->user)
            ->put(route('invitations.update.slug', $invitation), ['slug' => '  Nandini-Mahendra-2026 '])
            ->assertSessionHasNoErrors();

        $this->assertSame('nandini-mahendra-2026', $invitation->fresh()->slug);
        $this->assertDatabaseHas('activity_logs', ['action' => 'invitation.slug_changed']);
    }

    public function test_slug_collision_and_reserved_words_are_rejected_on_save(): void
    {
        Invitation::factory()->create(['slug' => 'rahul-weds-priya']);
        $invitation = Invitation::factory()->create(['slug' => 'original-slug']);

        foreach (['rahul-weds-priya', 'dashboard', 'bad slug!', 'x'] as $bad) {
            $this->actingAs($invitation->user)
                ->put(route('invitations.update.slug', $invitation), ['slug' => $bad])
                ->assertSessionHasErrors('slug');
        }

        $this->assertSame('original-slug', $invitation->fresh()->slug);
    }

    public function test_saving_the_same_slug_is_allowed(): void
    {
        $invitation = Invitation::factory()->create(['slug' => 'same-slug']);

        $this->actingAs($invitation->user)
            ->put(route('invitations.update.slug', $invitation), ['slug' => 'same-slug'])
            ->assertSessionHasNoErrors();
    }

    public function test_live_slug_check_endpoint(): void
    {
        Invitation::factory()->create(['slug' => 'amit-weds-neha']);
        $invitation = Invitation::factory()->create();
        $this->actingAs($invitation->user);

        $this->getJson(route('invitations.slug.check', [$invitation, 'slug' => 'Amit Weds Neha']))
            ->assertOk()
            ->assertJson(['slug' => 'amit-weds-neha', 'available' => false, 'suggestion' => 'amit-weds-neha-2']);

        $this->getJson(route('invitations.slug.check', [$invitation, 'slug' => 'राहुल प्रिया']))
            ->assertJson(['slug' => 'rahul-priya', 'available' => true]);

        $this->getJson(route('invitations.slug.check', [$invitation, 'slug' => 'admin']))
            ->assertJson(['available' => false]);
    }

    public function test_slug_check_is_not_available_for_other_users_invitations(): void
    {
        $invitation = Invitation::factory()->create();

        $this->actingAs(User::factory()->create())
            ->getJson(route('invitations.slug.check', [$invitation, 'slug' => 'anything']))
            ->assertNotFound();
    }
}
