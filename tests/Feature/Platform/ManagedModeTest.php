<?php

namespace Tests\Feature\Platform;

use App\Enums\BuilderStep;
use App\Enums\InvitationStatus;
use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\Template;
use App\Models\User;
use App\Services\InvitationContentService;
use App\Services\InvitationMediaService;
use App\Services\InvitationService;
use App\Support\Features;
use Database\Seeders\PlanSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Managed-service mode (all business flags off): customers only browse templates
 * and order on WhatsApp; the admin builds every invitation.
 */
class ManagedModeTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'cache.default' => 'array',
            'nimantran.features' => [
                'self_service' => false, 'online_payments' => false,
                'plan_limits' => false, 'expiry_reminders' => false,
            ],
        ]);
        $this->seed([PlanSeeder::class, TemplateSeeder::class]);
        Setting::put('support.whatsapp', '+91 98765 43210', 'string', 'support');
        $this->admin = User::factory()->admin()->create();
    }

    public function test_registration_is_closed(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'X', 'email' => 'x@example.com', 'password' => 'Secret#12345', 'password_confirmation' => 'Secret#12345',
        ])->assertNotFound();
        $this->assertSame(1, User::count());
    }

    public function test_customer_login_is_refused_but_admin_login_works(): void
    {
        $customer = User::factory()->create();

        $this->post('/login', ['email' => $customer->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $this->admin->email, 'password' => 'password']);
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_existing_customer_session_is_logged_out(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get(route('dashboard'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_payment_routes_are_disabled(): void
    {
        $invitation = Invitation::factory()->create(['user_id' => $this->admin->id, 'template_id' => Template::first()->id]);
        $this->actingAs($this->admin);

        $this->get(route('invitations.upgrade', $invitation))->assertNotFound();
        $this->post(route('invitations.checkout', $invitation), ['plan_id' => Plan::first()->id])->assertNotFound();
        $this->get(route('orders.index'))->assertNotFound();
        $this->post(route('webhooks.payment', 'razorpay'))->assertNotFound();
    }

    public function test_admin_creates_an_invitation_for_a_client(): void
    {
        $template = Template::first();

        $this->actingAs($this->admin)->get(route('admin.invitations.create'))->assertOk();

        $response = $this->post(route('admin.invitations.store'), [
            'template_id' => $template->id,
            'bride_name_mr' => 'नंदिनी', 'groom_name_mr' => 'महेंद्र',
            'client_name' => 'सुनील पाटील', 'client_phone' => '+91 98765-43210', 'client_notes' => '₹999 ठरले',
        ]);

        $invitation = Invitation::sole();
        $response->assertRedirect(route('invitations.builder', [$invitation, BuilderStep::Couple]));
        $this->assertSame($this->admin->id, $invitation->user_id);
        $this->assertSame('9876543210', $invitation->client_phone);
        $this->assertNull($invitation->plan_id, 'managed invitations have no plan');

        $this->get(route('admin.invitations.index', ['q' => '98765']))->assertOk()->assertSee('सुनील पाटील');
        $this->get(route('admin.invitations.show', $invitation))->assertOk()
            ->assertSee('https://wa.me/919876543210', false);
        $this->get(route('invitations.builder', [$invitation, BuilderStep::Couple]))->assertOk();
    }

    public function test_client_phone_is_validated(): void
    {
        $this->actingAs($this->admin)->post(route('admin.invitations.store'), [
            'template_id' => Template::first()->id, 'bride_name_mr' => 'अ', 'groom_name_mr' => 'ब', 'client_phone' => '12345',
        ])->assertSessionHasErrors('client_phone');
    }

    public function test_every_feature_is_available_and_nothing_expires(): void
    {
        $invitation = Invitation::factory()->create([
            'user_id' => $this->admin->id, 'template_id' => Template::first()->id, 'plan_id' => null,
        ]);

        $this->assertTrue(collect(app(InvitationMediaService::class)->features($invitation))->every(fn ($on) => $on === true));
        $this->assertSame(200, app(InvitationContentService::class)->limits($invitation)['gallery']);

        app(InvitationService::class)->publish($invitation);

        $this->assertSame(InvitationStatus::Published, $invitation->fresh()->status);
        $this->assertNull($invitation->fresh()->expires_at);
    }

    public function test_public_site_shows_whatsapp_order_buttons_and_prices(): void
    {
        $template = Template::first();
        $orderTemplate = 'https://wa.me/919876543210?text='.rawurlencode(__('order.message_template', ['template' => $template->displayName()], 'mr'));

        $home = $this->get('/')->assertOk();
        $home->assertSee(__('order.how_title'))->assertSee('https://wa.me/919876543210', false)
            ->assertDontSee(route('register'), false)->assertDontSee(__('app.home.cta'));

        $this->get(route('pages.templates'))->assertOk()->assertSee(e($orderTemplate), false);

        $plan = Plan::active()->first();
        $this->get(route('pages.pricing'))->assertOk()
            ->assertSee($plan->formattedPrice())
            ->assertSee(e('https://wa.me/919876543210?text='.rawurlencode(__('order.message_plan', ['plan' => $plan->displayName()], 'mr'))), false);

        $this->get(route('pages.template-demo', $template))->assertOk()
            ->assertSee('inv-order-bar', false)->assertSee(e($orderTemplate), false)
            ->assertDontSee('inv-guest-share', false);

        $this->get('/login')->assertOk()->assertDontSee(route('register'), false);
    }

    public function test_order_links_fall_back_to_contact_page_without_a_number(): void
    {
        Setting::put('support.whatsapp', '', 'string', 'support');
        config(['nimantran.support.whatsapp' => null]);

        $this->assertSame(route('pages.contact'), Features::orderUrl());
    }

    public function test_expiry_reminders_are_off(): void
    {
        $this->artisan('invitations:remind-expiring')->assertSuccessful();
        $this->assertSame(0, ActivityLog::count());
    }
}
