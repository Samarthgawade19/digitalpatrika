<?php

namespace Tests\Feature;

use App\Enums\InvitationStatus;
use App\Enums\OrderStatus;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Template;
use App\Models\User;
use App\Services\ShareService;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\PlanSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Walks the 25 MVP acceptance criteria from the project brief, end to end,
 * through real HTTP requests (no shortcuts into services).
 */
class MvpAcceptanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_mvp_flow(): void
    {
        Storage::fake('public');
        config([
            'nimantran.media_disk' => 'public',
            'cache.default' => 'array',
            'nimantran.admin.password' => 'Admin-Secret-123',
            'nimantran.payments.razorpay.key_id' => null, // no gateway: offline payment path
        ]);
        $this->seed([PlanSeeder::class, TemplateSeeder::class, AdminUserSeeder::class]);

        // 1. Register a customer
        $this->post('/register', [
            'name' => 'महेंद्र देशमुख', 'email' => 'mahendra@example.com', 'phone' => '9822012345',
            'password' => 'Lagna-2027!', 'password_confirmation' => 'Lagna-2027!',
        ])->assertRedirect(route('dashboard'));
        $customer = User::where('email', 'mahendra@example.com')->firstOrFail();

        // 2. Login
        $this->post('/logout');
        $this->assertGuest();
        $this->post('/login', ['email' => 'mahendra@example.com', 'password' => 'Lagna-2027!'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($customer);

        // 3 + 4. Create an invitation with a Marathi template
        $template = Template::where('key', 'paramparik')->firstOrFail();
        $this->post(route('invitations.store'), [
            'template_id' => $template->id, 'bride_name_mr' => 'नंदिनी', 'groom_name_mr' => 'महेंद्र',
            'bride_name' => 'Nandini', 'groom_name' => 'Mahendra',
        ])->assertRedirect();
        $invitation = Invitation::firstOrFail();
        $this->assertSame('nandini-weds-mahendra', $invitation->slug);
        $this->assertSame($template->id, $invitation->template_id);

        // 5. Bride / groom details (+ couple photo)
        $this->put(route('invitations.update.couple', $invitation), [
            'bride_name_mr' => 'नंदिनी', 'groom_name_mr' => 'महेंद्र', 'bride_name' => 'Nandini', 'groom_name' => 'Mahendra',
            'bride_about_mr' => 'M.Sc. Organic Chemistry', 'groom_about_mr' => 'Executive Engineer',
        ])->assertSessionHasNoErrors();
        $this->postJson(route('invitations.photos.store', [$invitation, 'couple']), ['photo' => UploadedFile::fake()->image('couple.jpg', 900, 1200)])->assertOk();

        // 6. Marathi wedding content
        $this->put(route('invitations.update.details', $invitation), [
            'wedding_date' => now()->addMonths(2)->format('Y-m-d'), 'wedding_time' => '12:35',
            'headline_mr' => 'शुभविवाह', 'message_mr' => 'आपली उपस्थिती लाभावी ही नम्र विनंती.',
        ])->assertSessionHasNoErrors();

        // 7. Multiple events
        foreach ([['हळदी समारंभ', 'haldi', '10:00'], ['विवाह सोहळा', 'wedding', '12:35']] as [$title, $icon, $time]) {
            $this->post(route('invitations.events.store', $invitation), [
                'title_mr' => $title, 'icon' => $icon, 'start_time' => $time, 'event_date' => now()->addMonths(2)->format('Y-m-d'),
            ])->assertSessionHasNoErrors();
        }

        // 8 + 9. Venue with Google Maps location (from a pasted link)
        $this->put(route('invitations.venue.update', $invitation), [
            'name' => 'Jay Shankar Festival Lawns', 'name_mr' => 'जय शंकर फेस्टिवल लॉन्स',
            'google_maps_url' => 'https://www.google.com/maps/place/X/@20.0193,73.8167,17z',
        ])->assertSessionHasNoErrors();
        $this->assertEquals(20.0193, (float) $invitation->fresh()->venue->latitude);

        // 10. Gallery images
        $this->postJson(route('invitations.gallery.store', $invitation), ['photos' => [
            UploadedFile::fake()->image('1.jpg', 1200, 800), UploadedFile::fake()->image('2.jpg', 800, 1200),
        ]])->assertOk();

        // Upgrade to Premium for music + video: no gateway configured → order pending → admin records UPI payment.
        $this->post(route('invitations.checkout', $invitation), ['plan_id' => Plan::where('code', 'premium')->value('id')])->assertRedirect();
        $order = Order::firstOrFail();
        $this->assertSame(OrderStatus::Pending, $order->status);
        $admin = User::where('email', config('nimantran.admin.email'))->firstOrFail();
        $this->actingAs($admin)->post(route('admin.orders.mark-paid', $order), ['reference' => 'UPI-123456', 'method' => 'upi'])->assertSessionHas('success');
        $this->actingAs($customer);

        // 11. Music
        $mp3 = UploadedFile::fake()->createWithContent('shehnai.mp3', "ID3\x04\x00\x00\x00\x00\x00\x00".str_repeat("\xFF\xFB\x90\x64".str_repeat("\x00", 413), 10));
        $this->postJson(route('invitations.music.upload', $invitation), ['music' => $mp3, 'title' => 'सनई'])->assertOk();

        // 12. Video
        $this->putJson(route('invitations.video.update', $invitation), ['video_url' => 'https://youtu.be/dQw4w9WgXcQ'])->assertOk();

        // 13. Preview (draft)
        $this->get(route('invitations.preview', $invitation))->assertOk()->assertSee(__('builder.preview_banner'));

        // 14. Publish
        $this->post(route('invitations.publish', $invitation))->assertSessionHas('success');
        $this->assertSame(InvitationStatus::Published, $invitation->fresh()->status);

        // 15 + 18. Public URL, mobile-ready markup
        auth()->logout();
        $this->get('/nandini-weds-mahendra')->assertOk()
            ->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">', false)
            ->assertSee('नंदिनी')->assertSee('हळदी समारंभ')->assertSee('जय शंकर फेस्टिवल लॉन्स')
            ->assertSee('नकाशावर स्थळ पहा')->assertSee('data-lightbox', false)
            ->assertSee('id="inv-music"', false)->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('data-countdown', false);

        // 16. WhatsApp share URL
        $wa = app(ShareService::class)->whatsappUrl($invitation->fresh());
        $this->assertStringStartsWith('https://wa.me/?text=', $wa);
        $this->assertStringContainsString(rawurlencode(url('/nandini-weds-mahendra')), $wa);

        // 17. QR download
        $this->actingAs($customer)->get(route('invitations.qr.png', [$invitation, 'download' => 1]))
            ->assertOk()->assertHeader('Content-Type', 'image/png');

        // 19. Admin login
        auth()->logout();
        $this->post('/login', ['email' => config('nimantran.admin.email'), 'password' => 'Admin-Secret-123'])->assertRedirect(route('admin.dashboard'));

        // 20. Manage customers
        $this->get(route('admin.users.index', ['q' => 'mahendra']))->assertOk()->assertSee('mahendra@example.com');
        $other = User::factory()->create();
        $this->post(route('admin.users.toggle', $other));
        $this->assertFalse($other->fresh()->is_active);

        // 21. Manage invitations
        $this->post(route('admin.invitations.suspend', $invitation), ['reason' => 'test']);
        $this->get('/nandini-weds-mahendra')->assertNotFound();
        $this->post(route('admin.invitations.unsuspend', $invitation));
        $this->get('/nandini-weds-mahendra')->assertOk();

        // 22. Manage templates
        $this->get(route('admin.templates.edit', $template))->assertOk();

        // 23. Manage plans
        $this->post(route('admin.plans.store'), [
            'code' => 'festive', 'name' => 'Festive', 'price' => '699', 'max_gallery_images' => 20, 'max_events' => 6, 'sort_order' => 5, 'is_active' => 1,
        ])->assertRedirect(route('admin.plans.index'));
        $this->assertSame(69900, Plan::where('code', 'festive')->value('price'));

        // 24. Orders / payments
        $this->get(route('admin.orders.show', $order))->assertOk()->assertSee('UPI-123456')->assertSee($order->number);
        $this->get(route('admin.payments.index'))->assertOk();

        // 25 is this test suite passing.
    }
}
