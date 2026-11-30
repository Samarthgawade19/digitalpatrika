<?php

namespace Tests\Feature\Templates;

use App\Enums\MediaKind;
use App\Enums\SectionType;
use App\Models\GalleryImage;
use App\Models\Invitation;
use App\Models\MediaFile;
use App\Models\MusicTrack;
use App\Models\Template;
use App\Services\InvitationService;
use App\Templates\TemplateRegistry;
use Database\Seeders\DemoCustomerSeeder;
use Database\Seeders\DemoInvitationSeeder;
use Database\Seeders\PlanSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TemplateRenderingTest extends TestCase
{
    use RefreshDatabase;

    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([PlanSeeder::class, TemplateSeeder::class, DemoCustomerSeeder::class, DemoInvitationSeeder::class]);
        $this->invitation = Invitation::where('slug', DemoInvitationSeeder::SLUG)->firstOrFail();
    }

    public static function templateKeys(): array
    {
        return [['paramparik'], ['adhunik'], ['rajeshahi']];
    }

    private function useTemplate(string $key): void
    {
        $template = Template::where('key', $key)->firstOrFail();
        app(InvitationService::class)->changeTemplate($this->invitation, $template);
    }

    #[DataProvider('templateKeys')]
    public function test_each_template_renders_the_full_demo_invitation(string $key): void
    {
        $this->useTemplate($key);

        $response = $this->get('/'.DemoInvitationSeeder::SLUG)->assertOk();

        $response->assertSee('class="inv tpl-'.$key.'"', false)
            ->assertSee('नंदिनी')->assertSee('महेंद्र')
            ->assertSee('वधू - वर परिचय')
            ->assertSee('आतुरता लग्नाची')
            ->assertSee('हळदी समारंभ')->assertSee('विवाह सोहळा')->assertSee('स्वागत समारंभ')
            ->assertSee('विवाहस्थळ')
            ->assertSee('जय शंकर फेस्टिवल लॉन्स')
            ->assertSee('नकाशावर स्थळ पहा')
            ->assertSee('maps.google.com/maps?q=20.0193', false)
            ->assertSee('data-countdown', false);
    }

    #[DataProvider('templateKeys')]
    public function test_templates_are_genuinely_different_designs(string $key): void
    {
        $this->useTemplate($key);
        $html = $this->get('/'.DemoInvitationSeeder::SLUG)->getContent();

        $signature = ['paramparik' => 'pp-toran', 'adhunik' => 'ad-timeline', 'rajeshahi' => 'rj-arch-frame'];
        foreach ($signature as $tpl => $marker) {
            $tpl === $key ? $this->assertStringContainsString($marker, $html) : $this->assertStringNotContainsString($marker, $html);
        }
    }

    public function test_every_template_manifest_uses_only_conjunct_safe_fonts(): void
    {
        // These fonts were verified to break Marathi conjuncts (द्र, क्ष, ज्ञ, र्य, द्ध).
        $broken = ['Yatra+One', 'Amita', 'Kurale', 'Martel', 'Eczar', 'Sahitya']; // Sahitya: reph renders as a floating bar under lang=mr
        $registry = app(TemplateRegistry::class);

        foreach (Template::pluck('key') as $key) {
            $fonts = $registry->manifest($key)['fonts'];
            foreach ($broken as $font) {
                $this->assertStringNotContainsString("family={$font}", $fonts, "Template {$key} uses {$font}, which breaks Devanagari conjuncts");
            }
        }
    }

    public function test_template_css_never_uses_letter_spacing(): void
    {
        foreach (glob(resource_path('css/templates/*.css')) as $file) {
            $this->assertDoesNotMatchRegularExpression('/letter-spacing\s*:\s*(?!0|normal)/', file_get_contents($file), basename($file).' uses letter-spacing (breaks Devanagari)');
        }
    }

    public function test_disabled_sections_are_not_rendered_and_order_is_respected(): void
    {
        $this->useTemplate('adhunik');
        $this->invitation->sections()->where('section_type', 'countdown')->update(['enabled' => false]);
        $this->invitation->sections()->where('section_type', 'events')->update(['sort_order' => 1]);

        $html = $this->get('/'.DemoInvitationSeeder::SLUG)->getContent();

        $this->assertStringNotContainsString('आतुरता लग्नाची', $html);
        $this->assertLessThan(strpos($html, 'वधू - वर परिचय'), strpos($html, 'ad-timeline'), 'events moved before couple');
    }

    public function test_palette_override_sets_css_variables_and_invalid_palette_falls_back(): void
    {
        $this->invitation->forceFill(['theme_overrides' => ['palette' => 'haldi']])->save();
        $this->get('/'.DemoInvitationSeeder::SLUG)->assertSee('--primary:#1f6b3a', false);

        $this->invitation->forceFill(['theme_overrides' => ['palette' => 'red;}</style><script>alert(1)</script>']])->save();
        $this->get('/'.DemoInvitationSeeder::SLUG)
            ->assertSee('--primary:#b3123f', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_template_without_view_folder_falls_back_to_base_template(): void
    {
        $template = Template::factory()->create(['key' => 'future_template']);
        $this->invitation->forceFill(['template_id' => $template->id])->save();

        $this->get('/'.DemoInvitationSeeder::SLUG)->assertOk()->assertSee('नंदिनी');
    }

    public function test_countdown_target_carries_ist_offset(): void
    {
        $html = $this->get('/'.DemoInvitationSeeder::SLUG)->getContent();

        $this->assertMatchesRegularExpression('/data-target="\d{4}-\d{2}-\d{2}T12:35:00\+05:30"/', $html);
    }

    public function test_invitation_is_always_rendered_in_marathi(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get('/'.DemoInvitationSeeder::SLUG)
            ->assertSee('<html lang="mr">', false)
            ->assertSee('आतुरता लग्नाची');
    }

    public function test_unsafe_links_and_video_ids_are_never_rendered(): void
    {
        $this->invitation->events()->first()->update(['map_url' => 'javascript:alert(1)']);
        $this->invitation->venue->update(['google_maps_url' => 'javascript:alert(2)']);
        $this->invitation->forceFill(['video_provider' => 'youtube', 'video_id' => '"><script>'])->save();

        $html = $this->get('/'.DemoInvitationSeeder::SLUG)->getContent();

        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('youtube', $html);
    }

    public function test_valid_video_is_embedded_privately(): void
    {
        $this->invitation->forceFill(['video_provider' => 'youtube', 'video_id' => 'dQw4w9WgXcQ'])->save();

        $this->get('/'.DemoInvitationSeeder::SLUG)->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', false);
    }

    public function test_gallery_and_music_render_when_present(): void
    {
        $image = $this->media(MediaKind::Image, 'gallery/a.webp', ['md' => 'gallery/a-md.webp', 'lg' => 'gallery/a-lg.webp']);
        $gallery = new GalleryImage(['caption_mr' => 'हळदीचा क्षण', 'sort_order' => 1]);
        $gallery->invitation()->associate($this->invitation);
        $gallery->mediaFile()->associate($image);
        $gallery->save();

        $audio = $this->media(MediaKind::Audio, 'music/song.mp3');
        $track = new MusicTrack(['title' => 'Mangalashtak']);
        $track->mediaFile()->associate($audio);
        $track->save();
        $this->invitation->forceFill(['music_track_id' => $track->id])->save();

        $this->get('/'.DemoInvitationSeeder::SLUG)
            ->assertSee('data-lightbox', false)
            ->assertSee('loading="lazy"', false)
            ->assertSee('alt="हळदीचा क्षण"', false)
            ->assertSee('id="inv-music-toggle"', false)
            ->assertSee('data-autoplay="1"', false);

        $this->invitation->sections()->where('section_type', SectionType::Music->value)->first()->update(['enabled' => false]);
        $this->get('/'.DemoInvitationSeeder::SLUG)->assertDontSee('id="inv-music-toggle"', false);
    }

    #[DataProvider('templateKeys')]
    public function test_rendering_uses_a_bounded_number_of_queries(string $key): void
    {
        $this->useTemplate($key);

        DB::enableQueryLog();
        $this->get('/'.DemoInvitationSeeder::SLUG)->assertOk();
        $count = count(DB::getQueryLog());

        $this->assertLessThanOrEqual(16, $count, "Template {$key} ran {$count} queries");
    }

    private function media(MediaKind $kind, string $path, array $conversions = []): MediaFile
    {
        $media = new MediaFile([
            'kind' => $kind, 'collection' => $kind->value, 'mime_type' => $kind === MediaKind::Image ? 'image/webp' : 'audio/mpeg',
            'extension' => pathinfo($path, PATHINFO_EXTENSION), 'size_bytes' => 1000, 'conversions' => $conversions,
        ]);
        $media->forceFill(['user_id' => $this->invitation->user_id, 'disk' => 'public', 'path' => $path])->save();

        return $media;
    }
}
