<?php

namespace App\Http\Controllers\Customer;

use App\Enums\InvitationStatus;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        // One grouped query for all status counts (scoped to the current user only).
        $counts = $user->invitations()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $recent = $user->invitations()
            ->with('template:id,name,name_mr')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return view('customer.dashboard', [
            'totalInvitations' => (int) $counts->sum(),
            'publishedCount' => (int) ($counts[InvitationStatus::Published->value] ?? 0),
            'draftCount' => (int) ($counts[InvitationStatus::Draft->value] ?? 0),
            'totalViews' => (int) $user->invitations()->sum('views_count'),
            'recentInvitations' => $recent,
        ]);
    }
}
