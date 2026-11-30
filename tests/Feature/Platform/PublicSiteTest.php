<?php

namespace Tests\Feature\Platform;

use App\Models\Invitation;
use App\Models\Setting;
use App\Models\Template;
use App\Support\Fonts;
use Database\Seeders\PlanSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['cache.default' => 'array']);
        $this->seed([PlanSeeder::class, TemplateSeeder::class]);
    }

    public function test_all_public_pages_render_in_marathi(): void
    {
        $pages = [
            '/' => 'डिजिटल निमंत्रण', '/about' => 'आमच्याबद्दल', '/templates' => 'टेम्पलेट्स', '/pricing' => '₹499',
            '/faq' => 'प्रश्नोत्तरे', '/contact' => 'संपर्क', '/privacy' => 'गोपनीयता धोरण', '/terms' => 'अटी व शर्ती',
            '/refund-policy' => 'परतावा',
        ];

        foreach ($pages as $url => $text) {
            $this->get($url)->assertOk()->assertSee($text)->assertSee(route('pages.refund'), false);
        }
    }

    public function test_template_demo_uses_sample_data_without_touching_the_database(): void
    {
        $template = Template::where('key', 'rajeshahi')->firstOrFail();

        DB::enableQueryLog();
        $html = $this->get(route('pages.template-demo', $template))
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->getContent();
        $queries = count(DB::getQueryLog());

        $this->assertStringContainsString('rj-arch-frame', $html);
        $this->assertStringContainsString('नंदिनी', $html);
        $this->assertStringContainsString('हळदी समारंभ', $html);
        $this->assertSame(0, Invitation::count(), 'demo never creates invitations');
        $this->assertLessThanOrEqual(6, $queries);
    }

    public function test_inactive_template_has_no_demo(): void
    {
        $template = Template::where('key', 'adhunik')->first();
        $template->update(['is_active' => false]);

        $this->get(route('pages.template-demo', $template))->assertNotFound();
        $this->get('/templates')->assertDontSee(route('pages.template-demo', $template), false);
    }

    public function test_contact_page_shows_admin_configured_details_and_announcement(): void
    {
        Setting::put('support.phone', '+91 98765 43210');
        Setting::put('support.whatsapp', '919876543210');
        Setting::put('site.announcement', 'दिवाळी ऑफर — २०% सूट!');

        $this->get('/contact')
            ->assertSee('+91 98765 43210')
            ->assertSee('https://wa.me/919876543210', false)
            ->assertSee('दिवाळी ऑफर — २०% सूट!');
    }

    public function test_error_pages_are_marathi(): void
    {
        $this->get('/this-page-does-not-exist')->assertNotFound()->assertSee('पान सापडले नाही')->assertSee('मुख्यपृष्ठावर जा');
    }

    public function test_fonts_helper_prefers_self_hosted_files(): void
    {
        $query = 'family=Mukta:wght@400';
        $this->assertStringStartsWith('https://fonts.googleapis.com/css2?', Fonts::url($query), 'falls back to Google when not downloaded');

        $path = public_path('fonts/css/'.Fonts::key($query).'.css');
        @mkdir(dirname($path), 0777, true);
        file_put_contents($path, '/* test */');
        try {
            $this->assertStringStartsWith(asset('fonts/css/'), Fonts::url($query));
        } finally {
            unlink($path);
        }
    }

    public function test_production_check_command_runs(): void
    {
        $this->artisan('nimantran:check')->assertExitCode(1); // no admin seeded in this test → blocking
    }
}
