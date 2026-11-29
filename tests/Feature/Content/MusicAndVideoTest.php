<?php

namespace Tests\Feature\Content;

use App\Enums\BuilderStep;
use App\Enums\MediaKind;
use App\Models\Invitation;
use App\Models\MediaFile;
use App\Models\MusicTrack;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MusicAndVideoTest extends TestCase
{
    use RefreshDatabase;

    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        config(['nimantran.media_disk' => 'public']);
        $plan = Plan::factory()->create(['allows_music' => true, 'allows_video' => true, 'allows_background_video' => true]);
        $this->invitation = Invitation::factory()->published()->create(['plan_id' => $plan->id]);
    }

    private function mp3(string $name = 'mangalashtak.mp3'): UploadedFile
    {
        // ID3v2 header + an MPEG frame sync: a minimal real MP3 signature.
        return UploadedFile::fake()->createWithContent($name, "ID3\x04\x00\x00\x00\x00\x00\x00".str_repeat("\xFF\xFB\x90\x64".str_repeat("\x00", 413), 20));
    }

    private function mp4(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('hero.mp4', "\x00\x00\x00\x20ftypisom\x00\x00\x02\x00isomiso2avc1mp41".str_repeat("\x00", 4000));
    }

    private function libraryTrack(): MusicTrack
    {
        $media = new MediaFile(['kind' => MediaKind::Audio, 'collection' => 'library', 'mime_type' => 'audio/mpeg', 'extension' => 'mp3', 'size_bytes' => 100]);
        $media->forceFill(['disk' => 'public', 'path' => 'library/shehnai.mp3'])->save();
        $track = new MusicTrack(['title' => 'Shehnai', 'title_mr' => 'सनई']);
        $track->mediaFile()->associate($media);
        $track->save();

        return $track;
    }

    public function test_media_step_renders(): void
    {
        $this->libraryTrack();

        $this->actingAs($this->invitation->user)
            ->get(route('invitations.builder', [$this->invitation, BuilderStep::Media]))
            ->assertOk()->assertSee('सनई')->assertSee(__('content.media.autoplay'));
    }

    public function test_customer_uploads_mp3_which_is_selected_and_played_on_public_page(): void
    {
        $this->actingAs($this->invitation->user)
            ->postJson(route('invitations.music.upload', $this->invitation), ['music' => $this->mp3(), 'title' => 'मंगलाष्टक'])
            ->assertOk()->assertJsonPath('track.title', 'मंगलाष्टक');

        $track = MusicTrack::firstOrFail();
        $this->assertSame($this->invitation->user_id, $track->user_id);
        $this->assertSame($track->id, $this->invitation->fresh()->music_track_id);
        Storage::disk('public')->assertExists($track->mediaFile->path);
        $this->assertStringEndsWith('.mp3', $track->mediaFile->path);
        $this->assertStringNotContainsString('mangalashtak', $track->mediaFile->path);

        $this->get('/'.$this->invitation->slug)
            ->assertSee('id="inv-music"', false)
            ->assertSee($track->mediaFile->url(), false)
            ->assertSee('data-autoplay="1"', false);
    }

    public function test_fake_mp3_files_are_rejected(): void
    {
        $phpAsMp3 = UploadedFile::fake()->createWithContent('song.mp3', '<?php system($_GET["c"]); ?>');
        $wav = UploadedFile::fake()->createWithContent('song.mp3', 'RIFF'.str_repeat("\x00", 100).'WAVEfmt ');

        foreach ([$phpAsMp3, $wav] as $file) {
            $this->actingAs($this->invitation->user)
                ->postJson(route('invitations.music.upload', $this->invitation), ['music' => $file])
                ->assertStatus(422);
        }
        $this->assertSame(0, MediaFile::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_library_track_selection_autoplay_and_removal(): void
    {
        $track = $this->libraryTrack();
        $user = $this->invitation->user;

        $this->actingAs($user)->putJson(route('invitations.music.select', $this->invitation), ['music_track_id' => $track->id, 'music_autoplay' => 0])->assertOk();
        $fresh = $this->invitation->fresh();
        $this->assertSame($track->id, $fresh->music_track_id);
        $this->assertFalse($fresh->music_autoplay);
        $this->get('/'.$this->invitation->slug)->assertSee('data-autoplay="0"', false);

        $this->actingAs($user)->putJson(route('invitations.music.select', $this->invitation), ['music_track_id' => null])->assertOk();
        $this->assertNull($this->invitation->fresh()->music_track_id);
        $this->get('/'.$this->invitation->slug)->assertDontSee('id="inv-music"', false);
    }

    public function test_cannot_select_another_customers_private_track(): void
    {
        $other = User::factory()->create();
        $media = new MediaFile(['kind' => MediaKind::Audio, 'collection' => 'music', 'mime_type' => 'audio/mpeg', 'extension' => 'mp3', 'size_bytes' => 1]);
        $media->forceFill(['user_id' => $other->id, 'disk' => 'public', 'path' => 'x.mp3'])->save();
        $private = new MusicTrack(['title' => 'Private']);
        $private->mediaFile()->associate($media);
        $private->user()->associate($other);
        $private->save();

        $this->actingAs($this->invitation->user)
            ->putJson(route('invitations.music.select', $this->invitation), ['music_track_id' => $private->id])
            ->assertStatus(422)->assertJsonValidationErrors('music_track_id');

        $this->actingAs($this->invitation->user)
            ->deleteJson(route('invitations.music.delete', [$this->invitation, $private]))->assertNotFound();
        $this->assertModelExists($private);
    }

    public function test_own_track_can_be_deleted_with_its_file(): void
    {
        $this->actingAs($this->invitation->user)->postJson(route('invitations.music.upload', $this->invitation), ['music' => $this->mp3()]);
        $track = MusicTrack::firstOrFail();
        $path = $track->mediaFile->path;

        $this->actingAs($this->invitation->user)->deleteJson(route('invitations.music.delete', [$this->invitation, $track]))->assertOk();

        $this->assertModelMissing($track);
        $this->assertNull($this->invitation->fresh()->music_track_id);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_youtube_link_is_parsed_and_embedded_privately(): void
    {
        $this->actingAs($this->invitation->user)
            ->putJson(route('invitations.video.update', $this->invitation), ['video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=30'])
            ->assertOk()->assertJsonPath('embed', 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?rel=0&modestbranding=1&playsinline=1');

        $this->get('/'.$this->invitation->slug)->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false);

        $this->actingAs($this->invitation->user)->putJson(route('invitations.video.update', $this->invitation), ['video_url' => ''])->assertOk();
        $this->assertNull($this->invitation->fresh()->video_id);
    }

    public function test_invalid_video_links_are_rejected(): void
    {
        foreach (['https://evil.com/video.mp4', 'javascript:alert(1)', '<iframe src=x>'] as $url) {
            $this->actingAs($this->invitation->user)
                ->putJson(route('invitations.video.update', $this->invitation), ['video_url' => $url])
                ->assertStatus(422)->assertJsonValidationErrors('video_url');
        }
    }

    public function test_hero_video_upload_renders_muted_looping_background(): void
    {
        $this->actingAs($this->invitation->user)
            ->postJson(route('invitations.hero-video.upload', $this->invitation), ['video' => $this->mp4()])
            ->assertOk();

        $hero = $this->invitation->fresh()->heroBackground;
        $this->assertTrue($hero->isVideo());
        $this->assertSame('video/mp4', $hero->mime_type);

        $this->get('/'.$this->invitation->slug)
            ->assertSee('data-bg-video autoplay muted loop playsinline', false)
            ->assertSee($hero->url(), false);
    }

    public function test_fake_video_is_rejected(): void
    {
        $this->actingAs($this->invitation->user)
            ->postJson(route('invitations.hero-video.upload', $this->invitation), ['video' => UploadedFile::fake()->createWithContent('hero.mp4', str_repeat('A', 5000))])
            ->assertStatus(422);
        $this->assertNull($this->invitation->fresh()->hero_background_id);
    }

    public function test_plan_features_are_enforced_on_save_and_on_render(): void
    {
        $free = Plan::factory()->free()->create(['allows_music' => false, 'allows_video' => false, 'allows_background_video' => false]);
        $invitation = Invitation::factory()->published()->create(['plan_id' => $free->id]);
        $user = $invitation->user;

        $this->actingAs($user)->postJson(route('invitations.music.upload', $invitation), ['music' => $this->mp3()])
            ->assertStatus(422)->assertJsonValidationErrors(['music' => __('media.plan_feature')]);
        $this->actingAs($user)->putJson(route('invitations.video.update', $invitation), ['video_url' => 'https://youtu.be/dQw4w9WgXcQ'])
            ->assertStatus(422)->assertJsonValidationErrors('video_url');
        $this->actingAs($user)->postJson(route('invitations.hero-video.upload', $invitation), ['video' => $this->mp4()])
            ->assertStatus(422)->assertJsonValidationErrors('video');

        $this->actingAs($user)->get(route('invitations.builder', [$invitation, BuilderStep::Media]))->assertSee('🔒');

        // Data set while on a better plan is hidden after a downgrade.
        $invitation->forceFill(['video_provider' => 'youtube', 'video_id' => 'dQw4w9WgXcQ', 'music_track_id' => $this->libraryTrack()->id])->save();
        $this->get('/'.$invitation->slug)->assertDontSee('youtube-nocookie', false)->assertDontSee('id="inv-music"', false);
    }

    public function test_other_customers_cannot_change_music_or_video(): void
    {
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->putJson(route('invitations.video.update', $this->invitation), ['video_url' => 'https://youtu.be/dQw4w9WgXcQ'])->assertNotFound();
        $this->actingAs($intruder)->postJson(route('invitations.music.upload', $this->invitation), ['music' => $this->mp3()])->assertNotFound();
        $this->assertNull($this->invitation->fresh()->video_id);
    }
}
