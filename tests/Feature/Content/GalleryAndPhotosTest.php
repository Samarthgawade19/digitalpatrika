<?php

namespace Tests\Feature\Content;

use App\Enums\BuilderStep;
use App\Models\GalleryImage;
use App\Models\Invitation;
use App\Models\MediaFile;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryAndPhotosTest extends TestCase
{
    use RefreshDatabase;

    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        config(['nimantran.media_disk' => 'public']);
        $plan = Plan::factory()->create(['max_gallery_images' => 3]);
        $this->invitation = Invitation::factory()->create(['plan_id' => $plan->id]);
    }

    private function upload(array $files)
    {
        return $this->actingAs($this->invitation->user)
            ->postJson(route('invitations.gallery.store', $this->invitation), ['photos' => $files]);
    }

    public function test_gallery_step_renders(): void
    {
        $this->actingAs($this->invitation->user)
            ->get(route('invitations.builder', [$this->invitation, BuilderStep::Gallery]))
            ->assertOk()
            ->assertSee('galleryUploader', false);
    }

    public function test_photos_are_converted_to_responsive_webp_variants(): void
    {
        $response = $this->upload([UploadedFile::fake()->image('wedding.jpg', 3000, 2000), UploadedFile::fake()->image('haldi.png', 800, 1200)])
            ->assertOk()
            ->assertJsonCount(2, 'images');

        $media = MediaFile::orderBy('id')->get();
        $this->assertCount(2, $media);

        $first = $media[0];
        $this->assertSame('image/webp', $first->mime_type);
        $this->assertSame(1600, $first->width, 'longest edge scaled down to 1600');
        $this->assertSame(1067, $first->height);
        $this->assertSame(['lg', 'md', 'sm'], array_keys($first->conversions));
        foreach ($first->conversions as $path) {
            Storage::disk('public')->assertExists($path);
            $this->assertStringEndsWith('.webp', $path);
            $this->assertStringNotContainsString('wedding', $path, 'original filename never used as path');
            $this->assertSame('image/webp', getimagesizefromstring(Storage::disk('public')->get($path))['mime']);
        }
        $this->assertSame(800, $media[1]->width, 'small images are not upscaled');
        $this->assertSame('wedding.jpg', $first->original_name);
        $this->assertSame([1, 2], $this->invitation->galleryImages()->pluck('sort_order')->all());

        $response->assertJsonPath('images.0.thumb', Storage::disk('public')->url($first->conversions['sm']));
    }

    public function test_gallery_limit_is_enforced_server_side(): void
    {
        $this->upload([UploadedFile::fake()->image('1.jpg', 400, 400), UploadedFile::fake()->image('2.jpg', 400, 400)])->assertOk();

        $this->upload([UploadedFile::fake()->image('3.jpg', 400, 400), UploadedFile::fake()->image('4.jpg', 400, 400)])
            ->assertStatus(422)->assertJsonValidationErrors('photos');

        $this->assertSame(2, $this->invitation->galleryImages()->count());
    }

    public function test_dangerous_and_invalid_files_are_rejected(): void
    {
        $svg = UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"></svg>');
        $phpAsJpg = UploadedFile::fake()->createWithContent('shell.jpg', '<?php system($_GET["c"]); ?>');
        $doubleExt = UploadedFile::fake()->createWithContent('photo.jpg.php', '<?php echo 1; ?>');
        $tiny = UploadedFile::fake()->image('tiny.jpg', 50, 50);
        $huge = UploadedFile::fake()->image('big.jpg', 400, 400)->size(config('nimantran.uploads.max_image_kb') + 1);
        $gif = UploadedFile::fake()->image('anim.gif', 400, 400);

        foreach ([$svg, $phpAsJpg, $doubleExt, $tiny, $huge, $gif] as $file) {
            $this->upload([$file])->assertStatus(422);
        }

        $this->assertSame(0, MediaFile::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_pixel_bomb_is_rejected_before_decoding(): void
    {
        // 6000 x 6000 = 36 MP > MediaService::MAX_PIXELS (and within the dimension rule)
        $this->upload([UploadedFile::fake()->image('bomb.png', 6000, 6000)])
            ->assertStatus(422)->assertJsonValidationErrors('photos.0');

        $this->assertSame(0, MediaFile::count());
    }

    public function test_delete_removes_record_and_all_files(): void
    {
        $this->upload([UploadedFile::fake()->image('a.jpg', 500, 500)]);
        $image = GalleryImage::firstOrFail();
        $paths = array_values($image->mediaFile->conversions);

        $this->actingAs($this->invitation->user)
            ->deleteJson(route('invitations.gallery.destroy', [$this->invitation, $image]))->assertOk();

        $this->assertModelMissing($image);
        $this->assertSame(0, MediaFile::withTrashed()->count());
        foreach ($paths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
    }

    public function test_reorder_and_caption(): void
    {
        $this->upload([UploadedFile::fake()->image('a.jpg', 300, 300), UploadedFile::fake()->image('b.jpg', 300, 300), UploadedFile::fake()->image('c.jpg', 300, 300)]);
        [$a, $b, $c] = $this->invitation->galleryImages()->get();

        $this->actingAs($this->invitation->user)
            ->putJson(route('invitations.gallery.reorder', $this->invitation), ['order' => [$c->id, $a->id, $b->id, 999999]])
            ->assertOk();
        $this->assertSame([$c->id, $a->id, $b->id], $this->invitation->galleryImages()->pluck('id')->all());

        $this->actingAs($this->invitation->user)
            ->putJson(route('invitations.gallery.update', [$this->invitation, $a]), ['caption_mr' => 'हळदीचा क्षण'])->assertOk();
        $this->assertSame('हळदीचा क्षण', $a->fresh()->caption_mr);
    }

    public function test_reorder_cannot_touch_other_invitations_images(): void
    {
        $this->upload([UploadedFile::fake()->image('a.jpg', 300, 300)]);
        $other = Invitation::factory()->create();
        $otherImage = new GalleryImage(['sort_order' => 7]);
        $otherImage->invitation()->associate($other);
        $otherImage->mediaFile()->associate(MediaFile::first());
        $otherImage->save();

        $this->actingAs($this->invitation->user)
            ->putJson(route('invitations.gallery.reorder', $this->invitation), ['order' => [$otherImage->id]])->assertOk();

        $this->assertSame(7, $otherImage->fresh()->sort_order);
        $this->actingAs($this->invitation->user)
            ->deleteJson(route('invitations.gallery.destroy', [$this->invitation, $otherImage]))->assertNotFound();
        $this->actingAs(User::factory()->create())
            ->postJson(route('invitations.gallery.store', $this->invitation), ['photos' => [UploadedFile::fake()->image('x.jpg', 300, 300)]])
            ->assertNotFound();
    }

    public function test_couple_and_cover_photos_upload_replace_and_remove(): void
    {
        $user = $this->invitation->user;

        $this->actingAs($user)->postJson(route('invitations.photos.store', [$this->invitation, 'couple']), ['photo' => UploadedFile::fake()->image('c.jpg', 900, 1200)])
            ->assertOk()->assertJsonStructure(['url']);
        $first = $this->invitation->fresh()->couplePhoto;
        $this->assertNotNull($first);

        $this->actingAs($user)->postJson(route('invitations.photos.store', [$this->invitation, 'couple']), ['photo' => UploadedFile::fake()->image('c2.jpg', 900, 1200)])->assertOk();
        $this->assertModelMissing($first);
        foreach ($first->conversions as $path) {
            Storage::disk('public')->assertMissing($path);
        }

        $this->actingAs($user)->postJson(route('invitations.photos.store', [$this->invitation, 'hero']), ['photo' => UploadedFile::fake()->image('h.jpg', 1920, 1080)])->assertOk();
        $this->assertNotNull($this->invitation->fresh()->hero_background_id);

        $this->actingAs($user)->deleteJson(route('invitations.photos.destroy', [$this->invitation, 'couple']))->assertOk();
        $this->assertNull($this->invitation->fresh()->couple_photo_id);

        $this->actingAs($user)->post("/invitations/{$this->invitation->id}/photos/evil", ['photo' => UploadedFile::fake()->image('x.jpg', 300, 300)])->assertNotFound();
    }

    public function test_uploaded_photos_render_on_public_page(): void
    {
        $this->invitation->forceFill(['status' => 'published', 'published_at' => now()])->save();
        $user = $this->invitation->user;
        $this->actingAs($user)->postJson(route('invitations.photos.store', [$this->invitation, 'hero']), ['photo' => UploadedFile::fake()->image('h.jpg', 1920, 1080)]);
        $this->upload([UploadedFile::fake()->image('g.jpg', 1200, 800)]);

        $hero = $this->invitation->fresh()->heroBackground;
        $this->get('/'.$this->invitation->slug)
            ->assertSee('<link rel="preload" as="image" href="'.Storage::disk('public')->url($hero->conversions['lg']).'">', false)
            ->assertSee('data-lightbox', false)
            ->assertSee('srcset=', false);
    }
}
