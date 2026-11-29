<?php

namespace Tests\Feature\Platform;

use App\Enums\InvitationStatus;
use App\Models\Invitation;
use App\Models\Template;
use App\Services\InvitationContentService;
use App\Support\OrderedList;
use Database\Seeders\DemoCustomerSeeder;
use Database\Seeders\DemoInvitationSeeder;
use Database\Seeders\PlanSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPagePerformanceTest extends TestCase
{
    use RefreshDatabase;

    private Invitation $invitation;

    private string $url;

    protected function setUp(): void
    {
        parent::setUp();
        config(['cache.default' => 'array']);
        $this->seed([PlanSeeder::class, TemplateSeeder::class, DemoCustomerSeeder::class, DemoInvitationSeeder::class]);
        $this->invitation = Invitation::where('slug', DemoInvitationSeeder::SLUG)->firstOrFail();
        $this->url = '/'.DemoInvitationSeeder::SLUG;
    }

    private function queryCount(): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        // Link-preview agent: measures page work only (no after-response view recording).
        $this->withHeaders(['User-Agent' => 'WhatsApp/2.23'])->get($this->url)->assertOk();

        return count(DB::getQueryLog());
    }

    public function test_second_request_is_served_from_cache_with_far_fewer_queries(): void
    {
        $cold = $this->queryCount();
        $warm = $this->queryCount();

        $this->assertLessThanOrEqual(3, $warm, "cached page should need ~1 query, used {$warm}");
        $this->assertGreaterThan($warm, $cold);
    }

    public function test_editing_content_invalidates_the_cached_page(): void
    {
        $this->get($this->url)->assertSee('हळदी समारंभ');

        $this->invitation->events()->where('title_mr', 'हळदी समारंभ')->first()->update(['title_mr' => 'हळद व देवकार्य']);

        $this->get($this->url)->assertSee('हळद व देवकार्य')->assertDontSee('हळदी समारंभ');
    }

    public function test_reordering_invalidates_the_cached_page(): void
    {
        $html = $this->get($this->url)->getContent();
        $this->assertLessThan(strpos($html, 'स्वागत समारंभ'), strpos($html, 'हळदी समारंभ'));

        $ids = $this->invitation->events()->pluck('id')->reverse()->values()->all();
        OrderedList::apply($this->invitation->events(), $ids);

        $html = $this->get($this->url)->getContent();
        $this->assertLessThan(strpos($html, 'हळदी समारंभ'), strpos($html, 'स्वागत समारंभ'));
    }

    public function test_template_change_by_admin_invalidates_all_pages(): void
    {
        $this->get($this->url)->assertSee('pp-toran', false);

        Template::where('key', 'paramparik')->first()->update(['default_theme' => ['palette' => 'mor']]);

        $this->get($this->url)->assertSee('--primary:#0b5d6b', false);
    }

    public function test_unpublish_and_expiry_take_effect_even_when_cached(): void
    {
        $this->get($this->url)->assertOk();

        Invitation::whereKey($this->invitation->id)->toBase()->update(['status' => InvitationStatus::Unpublished->value]);
        $this->get($this->url)->assertNotFound();

        Invitation::whereKey($this->invitation->id)->toBase()->update(['status' => InvitationStatus::Published->value, 'expires_at' => now()->subMinute()]);
        $this->get($this->url)->assertStatus(410);
    }

    public function test_guests_get_no_session_or_cookies(): void
    {
        $sessionsBefore = DB::table('sessions')->count();

        $response = $this->get($this->url)->assertOk();

        $this->assertEmpty($response->headers->getCookies(), 'no Set-Cookie for guests');
        $this->assertSame($sessionsBefore, DB::table('sessions')->count());
    }

    public function test_etag_allows_304_revalidation(): void
    {
        $response = $this->get($this->url)->assertOk();
        $etag = $response->headers->get('ETag');
        $this->assertNotEmpty($etag);
        // Browsers must revalidate every time so edits/unpublish show immediately.
        $this->assertStringContainsString('no-cache', $response->headers->get('Cache-Control'));

        $this->withHeader('If-None-Match', $etag)->get($this->url)->assertStatus(304);
    }

    public function test_photo_upload_invalidates_cache(): void
    {
        Storage::fake('public');
        config(['nimantran.media_disk' => 'public']);
        $this->get($this->url)->assertDontSee('data-lightbox', false);

        app(InvitationContentService::class)->addGalleryImages($this->invitation->load('plan', 'user'), [UploadedFile::fake()->image('a.jpg', 400, 400)]);

        $this->get($this->url)->assertSee('data-lightbox', false);
    }
}
