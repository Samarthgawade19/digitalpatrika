<?php

namespace Tests\Feature\Templates;

use App\Models\MusicTrack;
use App\Models\Template;
use App\Support\DemoMedia;
use App\Support\SampleInvitation;
use Database\Seeders\MusicLibrarySeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoMediaTest extends TestCase
{
    use RefreshDatabase;

    private string $photos;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TemplateSeeder::class);
        // Isolated demo folder: the real public/demo is never touched by tests.
        $root = storage_path('framework/testing/demo');
        File::deleteDirectory($root);
        File::copyDirectory(public_path('demo/music'), $root.'/music');
        config(['filesystems.disks.demo.root' => $root]);
        $this->photos = $root.'/photos';
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(storage_path('framework/testing/demo'));
        parent::tearDown();
    }

    private function importSample(array $names): void
    {
        $src = storage_path('framework/testing/demo-src');
        File::ensureDirectoryExists($src);
        foreach ($names as $name) {
            $im = imagecreatetruecolor(1200, 900);
            imagefill($im, 0, 0, imagecolorallocate($im, 180, 60, 80));
            imagejpeg($im, "{$src}/{$name}.jpg");
        }
        $this->artisan('demo:photos', ['folder' => $src])->assertSuccessful();
        File::deleteDirectory($src);
    }

    public function test_command_converts_named_photos_and_skips_others(): void
    {
        $this->importSample(['couple', 'gallery-1', 'hero-kokan', 'holiday']);

        foreach (['couple', 'gallery-1', 'hero-kokan'] as $name) {
            foreach (DemoMedia::SIZES as $size) {
                $this->assertFileExists("{$this->photos}/{$name}-{$size}.webp");
            }
        }
        $this->assertFileDoesNotExist("{$this->photos}/holiday-lg.webp");
        [$w] = getimagesize("{$this->photos}/couple-sm.webp");
        $this->assertSame(480, $w);
    }

    public function test_demo_uses_photos_with_template_specific_overrides(): void
    {
        $this->importSample(['hero', 'hero-kokan', 'bride', 'gallery-1', 'gallery-2']);
        $kokan = Template::where('key', 'kokan')->first();
        $mangal = Template::where('key', 'mangal')->first();

        $this->assertStringContainsString('hero-kokan-lg.webp', SampleInvitation::make($kokan)->heroBackground->url('lg'));
        $this->assertStringContainsString('/demo/photos/hero-lg.webp', SampleInvitation::make($mangal)->heroBackground->url('lg'));
        $this->assertCount(2, SampleInvitation::make($mangal)->galleryImages);
        $this->assertNull(SampleInvitation::make($mangal)->groomPhoto);

        $bare = SampleInvitation::make($mangal, withMedia: false);
        $this->assertNull($bare->heroBackground);
        $this->assertCount(0, $bare->galleryImages);
    }

    public function test_every_template_demo_renders_with_and_without_photos(): void
    {
        $this->importSample(['hero', 'couple', 'bride', 'groom', 'gallery-1', 'gallery-2', 'gallery-3']);
        config(['app.debug' => true]);

        foreach (Template::where('is_active', true)->get() as $template) {
            $this->get(route('pages.template-demo', $template))->assertOk()->assertSee('demo/photos/', false);
            $this->get(route('pages.template-demo', $template).'?nophotos=1')->assertOk()->assertDontSee('demo/photos/', false);
        }
    }

    public function test_demo_music_follows_the_manifest(): void
    {
        $track = SampleInvitation::make(Template::where('key', 'paramparik')->first())->musicTrack;

        $this->assertNotNull($track, 'public/demo/music ships with the repo');
        $this->assertStringEndsWith('/demo/music/shehnai-mangal.mp3', $track->mediaFile->url());
    }

    public function test_music_library_seeder_adds_original_tracks_once(): void
    {
        Storage::fake('public');

        $this->seed(MusicLibrarySeeder::class);
        $this->seed(MusicLibrarySeeder::class);

        $this->assertSame(count(MusicLibrarySeeder::TRACKS), MusicTrack::whereNull('user_id')->count());
        $track = MusicTrack::with('mediaFile')->where('title_mr', 'सनई — मंगल धून')->sole();
        Storage::disk('public')->assertExists($track->mediaFile->path);
    }
}
