<?php

namespace Tests\Feature\Admin;

use App\Enums\InvitationStatus;
use App\Enums\OrderStatus;
use App\Models\Coupon;
use App\Models\Invitation;
use App\Models\MusicTrack;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\Template;
use App\Models\User;
use Database\Seeders\PlanSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([PlanSeeder::class, TemplateSeeder::class]);
        $this->admin = User::factory()->admin()->create();
    }

    private function adminPages(): array
    {
        $invitation = Invitation::factory()->create(['template_id' => Template::first()->id]);
        $order = $this->order($invitation);

        return [
            route('admin.dashboard'), route('admin.users.index'), route('admin.users.show', $invitation->user),
            route('admin.invitations.index'), route('admin.invitations.show', $invitation),
            route('admin.templates.index'), route('admin.templates.edit', Template::first()),
            route('admin.plans.index'), route('admin.plans.create'), route('admin.plans.edit', Plan::first()),
            route('admin.coupons.index'), route('admin.coupons.create'),
            route('admin.orders.index'), route('admin.orders.show', $order), route('admin.payments.index'),
            route('admin.music.index'), route('admin.settings.edit'), route('admin.reports.index'), route('admin.activity.index'),
        ];
    }

    private function order(Invitation $invitation, OrderStatus $status = OrderStatus::Pending): Order
    {
        $order = new Order;
        $order->forceFill([
            'number' => 'DN-T-'.uniqid(), 'user_id' => $invitation->user_id, 'invitation_id' => $invitation->id,
            'plan_id' => Plan::where('code', 'premium')->value('id'), 'subtotal' => 99900, 'total' => 99900, 'status' => $status,
        ])->save();

        return $order;
    }

    public function test_every_admin_page_renders_for_admin_and_is_forbidden_for_customers(): void
    {
        $pages = $this->adminPages();
        $customer = User::factory()->create();

        foreach ($pages as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk();
            $this->actingAs($customer)->get($url)->assertForbidden();
        }
    }

    public function test_admin_can_deactivate_a_customer_but_not_themselves(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($this->admin)->post(route('admin.users.toggle', $customer))->assertSessionHas('success');
        $this->assertFalse($customer->fresh()->is_active);
        $this->assertDatabaseHas('activity_logs', ['action' => 'admin.user_deactivated', 'user_id' => $this->admin->id]);

        $this->actingAs($this->admin)->post(route('admin.users.toggle', $this->admin))->assertSessionHas('error');
        $this->assertTrue($this->admin->fresh()->is_active);
    }

    public function test_user_search(): void
    {
        User::factory()->create(['name' => 'Nandini Patil', 'email' => 'nandini@example.com']);
        User::factory()->create(['name' => 'Someone Else']);

        $this->actingAs($this->admin)->get(route('admin.users.index', ['q' => 'nandini']))
            ->assertSee('Nandini Patil')->assertDontSee('Someone Else');
    }

    public function test_suspend_and_unsuspend_invitation(): void
    {
        $invitation = Invitation::factory()->published()->create(['template_id' => Template::first()->id, 'slug' => 'suspend-me']);

        $this->actingAs($this->admin)->post(route('admin.invitations.suspend', $invitation), ['reason' => 'तक्रार आली'])->assertSessionHas('success');
        $this->assertSame(InvitationStatus::Suspended, $invitation->fresh()->status);
        $this->get('/suspend-me')->assertNotFound()->assertSee('हे डिजिटल निमंत्रण सध्या उपलब्ध नाही.');

        $this->actingAs($this->admin)->post(route('admin.invitations.unsuspend', $invitation));
        $this->assertSame(InvitationStatus::Published, $invitation->fresh()->status, 'restores published state');
        $this->get('/suspend-me')->assertOk();
    }

    public function test_admin_can_change_invitation_plan_and_expiry(): void
    {
        $invitation = Invitation::factory()->create(['template_id' => Template::first()->id]);
        $luxury = Plan::where('code', 'luxury')->first();

        $this->actingAs($this->admin)->put(route('admin.invitations.plan', $invitation), ['plan_id' => $luxury->id, 'expires_at' => '2027-12-31 23:59'])
            ->assertSessionHas('success');

        $fresh = $invitation->fresh();
        $this->assertSame($luxury->id, $fresh->plan_id);
        $this->assertSame('2027-12-31', $fresh->expires_at->format('Y-m-d'));
    }

    public function test_plan_crud_converts_rupees_to_paise_and_keeps_history(): void
    {
        $this->actingAs($this->admin)->post(route('admin.plans.store'), [
            'code' => 'diwali', 'name' => 'Diwali Special', 'name_mr' => 'दिवाळी विशेष', 'price' => '799.50',
            'validity_days' => 90, 'max_gallery_images' => 20, 'max_events' => 8, 'sort_order' => 9,
            'allows_music' => 1, 'is_active' => 1,
        ])->assertRedirect(route('admin.plans.index'));

        $plan = Plan::where('code', 'diwali')->firstOrFail();
        $this->assertSame(79950, $plan->price);
        $this->assertTrue($plan->allows_music);
        $this->assertFalse($plan->allows_video);

        $this->actingAs($this->admin)->post(route('admin.plans.store'), ['code' => 'bad code!', 'name' => '', 'price' => '-5'])
            ->assertSessionHasErrors(['code', 'name', 'price', 'max_events']);

        // Plan in use → deactivated, not deleted.
        Invitation::factory()->create(['template_id' => Template::first()->id, 'plan_id' => $plan->id]);
        $this->actingAs($this->admin)->delete(route('admin.plans.destroy', $plan))->assertSessionHas('success', __('admin.plans.in_use'));
        $this->assertNotSoftDeleted($plan);
        $this->assertFalse($plan->fresh()->is_active);
    }

    public function test_coupon_crud_and_validation(): void
    {
        $this->actingAs($this->admin)->post(route('admin.coupons.store'), [
            'code' => 'lagna10', 'type' => 'fixed', 'value' => '100', 'max_per_user' => 1, 'is_active' => 1,
        ])->assertRedirect(route('admin.coupons.index'));

        $coupon = Coupon::firstOrFail();
        $this->assertSame('LAGNA10', $coupon->code);
        $this->assertSame(10000, $coupon->value, '₹100 stored as paise');

        $this->actingAs($this->admin)->post(route('admin.coupons.store'), [
            'code' => 'LAGNA10', 'type' => 'percent', 'value' => '150', 'ends_at' => '2020-01-01', 'starts_at' => '2021-01-01',
        ])->assertSessionHasErrors(['code', 'value', 'ends_at']);

        $this->actingAs($this->admin)->delete(route('admin.coupons.destroy', $coupon));
        $this->assertSoftDeleted($coupon);
    }

    public function test_template_settings_and_registration_guard(): void
    {
        $template = Template::where('key', 'adhunik')->first();
        $sections = $template->sections->sortBy('sort_order')->mapWithKeys(fn ($s) => [$s->section_type->value => ['type' => $s->section_type->value, 'enabled' => 1]])->all();

        $this->actingAs($this->admin)->put(route('admin.templates.update', $template), [
            'name' => 'Adhunik', 'name_mr' => 'आधुनिक', 'sort_order' => 5, 'palette' => 'pista', 'is_active' => 0, 'is_premium' => 1, 'sections' => $sections,
        ])->assertSessionHasNoErrors();

        $fresh = $template->fresh();
        $this->assertFalse($fresh->is_active);
        $this->assertTrue($fresh->is_premium);
        $this->assertSame('pista', $fresh->default_theme['palette']);

        // Only existing, unregistered template folders can be registered.
        $this->actingAs($this->admin)->post(route('admin.templates.store'), ['key' => '../../etc', 'name' => 'Hack'])->assertSessionHasErrors('key');
        $this->actingAs($this->admin)->post(route('admin.templates.store'), ['key' => 'paramparik', 'name' => 'Dup'])->assertSessionHasErrors('key');
    }

    public function test_admin_records_offline_payment_and_cancels_orders(): void
    {
        $invitation = Invitation::factory()->published()->create(['template_id' => Template::first()->id]);
        $order = $this->order($invitation);

        $this->actingAs($this->admin)->post(route('admin.orders.mark-paid', $order), ['reference' => 'UPI-4455', 'method' => 'upi'])
            ->assertSessionHas('success');

        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
        $this->assertSame(Plan::where('code', 'premium')->value('id'), $invitation->fresh()->plan_id);
        $this->assertSame('manual', $order->payments()->first()->provider);
        $this->assertDatabaseHas('activity_logs', ['action' => 'admin.order_marked_paid', 'user_id' => $this->admin->id]);

        // A paid order can't be cancelled; a pending one can.
        $this->actingAs($this->admin)->post(route('admin.orders.cancel', $order))->assertSessionHasErrors('status');
        $pending = $this->order($invitation);
        $this->actingAs($this->admin)->post(route('admin.orders.cancel', $pending));
        $this->assertSame(OrderStatus::Cancelled, $pending->fresh()->status);
    }

    public function test_music_library_upload_and_delete(): void
    {
        Storage::fake('public');
        config(['nimantran.media_disk' => 'public']);
        $mp3 = UploadedFile::fake()->createWithContent('shehnai.mp3', "ID3\x04\x00\x00\x00\x00\x00\x00".str_repeat("\xFF\xFB\x90\x64".str_repeat("\x00", 413), 10));

        $this->actingAs($this->admin)->post(route('admin.music.store'), ['music' => $mp3, 'title' => 'Shehnai', 'title_mr' => 'सनई'])->assertSessionHas('success');

        $track = MusicTrack::firstOrFail();
        $this->assertNull($track->user_id, 'library tracks are shared');
        $customer = User::factory()->create();
        $this->assertTrue(MusicTrack::availableTo($customer)->whereKey($track->id)->exists());

        $this->actingAs($this->admin)->delete(route('admin.music.destroy', $track));
        $this->assertModelMissing($track);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_settings_are_saved_but_secrets_are_never_editable(): void
    {
        $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'support_phone' => '+91 98765 43210', 'support_email' => 'help@example.com', 'support_whatsapp' => '919876543210',
            'site_announcement' => 'दिवाळी ऑफर!', 'razorpay_key_secret' => 'evil',
        ])->assertSessionHas('success');

        $this->assertSame('help@example.com', Setting::get('support.email'));
        $this->assertSame('दिवाळी ऑफर!', Setting::get('site.announcement'));
        $this->assertDatabaseMissing('settings', ['key' => 'razorpay_key_secret']);

        $this->actingAs($this->admin)->get(route('admin.settings.edit'))->assertSee(route('webhooks.payment', 'razorpay'));
    }
}
