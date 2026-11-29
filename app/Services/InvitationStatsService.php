<?php

namespace App\Services;

use App\Models\Invitation;
use Illuminate\Support\Facades\DB;

/** Aggregated, privacy-friendly analytics for one invitation (all counts are aggregate queries). */
class InvitationStatsService
{
    public function summary(Invitation $invitation, int $days = 30): array
    {
        $since = now()->subDays($days - 1)->startOfDay();
        $views = $invitation->views();

        // Unique visitors = distinct (day, visitor hash) pairs: the hash is salted per day by design.
        $daily = (clone $views)->where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as visitors')
            ->groupBy('day')->orderBy('day')->get()->keyBy('day');

        $series = collect(range(0, $days - 1))->map(function ($i) use ($since, $daily) {
            $day = $since->copy()->addDays($i)->toDateString();

            return ['day' => $day, 'views' => (int) ($daily[$day]->views ?? 0), 'visitors' => (int) ($daily[$day]->visitors ?? 0)];
        });

        return [
            'total_views' => $invitation->views_count,
            'total_shares' => $invitation->shares_count,
            'unique_visitors' => (int) (clone $views)->selectRaw('COUNT(DISTINCT DATE(created_at), visitor_hash) as c')->value('c'),
            'today' => (int) ($daily[now()->toDateString()]->views ?? 0),
            'series' => $series,
            'devices' => (clone $views)->select('device', DB::raw('COUNT(*) as c'))->groupBy('device')->pluck('c', 'device'),
            'referrers' => (clone $views)->whereNotNull('referrer_host')->select('referrer_host', DB::raw('COUNT(*) as c'))
                ->groupBy('referrer_host')->orderByDesc('c')->limit(5)->pluck('c', 'referrer_host'),
            'shares' => $invitation->shares()->select('channel', DB::raw('COUNT(*) as c'))->groupBy('channel')->pluck('c', 'channel'),
        ];
    }
}
