<?php

namespace App\Services\Admin;

use App\Enums\InvitationStatus;
use App\Enums\OrderStatus;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Aggregated numbers for the admin dashboard. Each metric is a single
 * aggregate query; nothing is hardcoded.
 */
class DashboardStats
{
    public function summary(): array
    {
        $invitationCounts = Invitation::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $paid = Order::where('status', OrderStatus::Paid->value);

        return [
            'total_users' => User::customers()->count(),
            'total_invitations' => (int) $invitationCounts->sum(),
            'published_invitations' => (int) ($invitationCounts[InvitationStatus::Published->value] ?? 0),
            'draft_invitations' => (int) ($invitationCounts[InvitationStatus::Draft->value] ?? 0),
            // "Active plans" = invitations currently live on a paid plan.
            'active_paid_invitations' => Invitation::live()
                ->whereHas('plan', fn ($q) => $q->where('price', '>', 0))
                ->count(),
            'total_orders' => Order::count(),
            'paid_orders' => (clone $paid)->count(),
            'revenue' => (int) (clone $paid)->sum('total'),
        ];
    }

    public function recentUsers(int $limit = 5)
    {
        return User::customers()->latest()->limit($limit)->get(['id', 'name', 'email', 'phone', 'created_at']);
    }

    public function recentInvitations(int $limit = 5)
    {
        return Invitation::with(['user:id,name,email', 'template:id,name,name_mr'])
            ->latest()
            ->limit($limit)
            ->get();
    }
}
