<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_customer_is_forbidden_from_admin_panel(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_view_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin')
            ->assertOk()
            ->assertSee('ॲडमिन डॅशबोर्ड');
    }

    public function test_admin_dashboard_shows_real_aggregates(): void
    {
        $admin = User::factory()->admin()->create();
        $customers = User::factory()->count(3)->create();
        $plan = Plan::factory()->paid(99900)->create();

        Invitation::factory()->published()->for($customers[0])->create(['plan_id' => $plan->id]);
        Invitation::factory()->for($customers[1])->create();
        Invitation::factory()->for($customers[1])->create();

        $this->makeOrder($customers[0], $plan, OrderStatus::Paid, 99900);
        $this->makeOrder($customers[1], $plan, OrderStatus::Pending, 99900);

        $response = $this->actingAs($admin)->get('/admin')->assertOk();

        $stats = $response->viewData('stats');
        $this->assertSame(3, $stats['total_users'], 'admins are not counted as customers');
        $this->assertSame(3, $stats['total_invitations']);
        $this->assertSame(1, $stats['published_invitations']);
        $this->assertSame(2, $stats['draft_invitations']);
        $this->assertSame(1, $stats['active_paid_invitations']);
        $this->assertSame(2, $stats['total_orders']);
        $this->assertSame(1, $stats['paid_orders']);
        $this->assertSame(99900, $stats['revenue'], 'only paid orders count as revenue');
        $response->assertSee('₹999');
    }

    private function makeOrder(User $user, Plan $plan, OrderStatus $status, int $total): Order
    {
        $order = new Order;
        $order->forceFill([
            'number' => 'DN-TEST-'.uniqid(),
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'subtotal' => $total,
            'total' => $total,
            'status' => $status,
            'paid_at' => $status === OrderStatus::Paid ? now() : null,
        ])->save();

        return $order;
    }
}
