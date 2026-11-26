<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardStats;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(DashboardStats $stats): View
    {
        return view('admin.dashboard', [
            'stats' => $stats->summary(),
            'recentUsers' => $stats->recentUsers(),
            'recentInvitations' => $stats->recentInvitations(),
        ]);
    }
}
