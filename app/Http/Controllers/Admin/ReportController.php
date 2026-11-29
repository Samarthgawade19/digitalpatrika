<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(): View
    {
        $since = now()->startOfMonth()->subMonths(11);

        $revenue = Order::where('status', OrderStatus::Paid->value)->where('paid_at', '>=', $since)
            ->selectRaw("DATE_FORMAT(paid_at, '%Y-%m') as month, COUNT(*) as orders, SUM(total) as revenue")
            ->groupBy('month')->orderBy('month')->get()->keyBy('month');

        $created = Invitation::withTrashed()->where('created_at', '>=', $since)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as c")
            ->groupBy('month')->pluck('c', 'month');

        $months = collect(range(0, 11))->map(fn ($i) => $since->copy()->addMonths($i)->format('Y-m'));

        return view('admin.reports.index', [
            'months' => $months,
            'revenue' => $revenue,
            'created' => $created,
            'templateUsage' => Invitation::join('templates', 'templates.id', '=', 'invitations.template_id')
                ->selectRaw('templates.name, COUNT(*) as c')->groupBy('templates.name')->orderByDesc('c')->get(),
            'planMix' => Invitation::leftJoin('plans', 'plans.id', '=', 'invitations.plan_id')
                ->selectRaw("COALESCE(plans.name, '-') as name, COUNT(*) as c")->groupBy('plans.name')->orderByDesc('c')->get(),
        ]);
    }

    public function activity(Request $request): View
    {
        $logs = ActivityLog::with('user:id,name,email')
            ->when($request->query('action'), fn ($q, $a) => $q->where('action', 'like', $a.'%'))
            ->when($request->query('user'), fn ($q, $u) => $q->where('user_id', $u))
            ->latest('id')
            ->paginate(50)
            ->withQueryString();

        return view('admin.activity.index', [
            'logs' => $logs,
            'actions' => ActivityLog::query()->select(DB::raw("SUBSTRING_INDEX(action, '.', 1) as prefix"))->distinct()->pluck('prefix'),
        ]);
    }
}
