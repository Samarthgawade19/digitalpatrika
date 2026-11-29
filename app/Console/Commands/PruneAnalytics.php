<?php

namespace App\Console\Commands;

use App\Models\InvitationShare;
use App\Models\InvitationView;
use Illuminate\Console\Command;

/** Keeps analytics tables small. Totals stay on invitations.views_count / shares_count. */
class PruneAnalytics extends Command
{
    protected $signature = 'analytics:prune {--days=400}';

    protected $description = 'Delete raw view/share rows older than N days';

    public function handle(): int
    {
        $before = now()->subDays((int) $this->option('days'));
        $views = InvitationView::where('created_at', '<', $before)->delete();
        $shares = InvitationShare::where('created_at', '<', $before)->delete();

        $this->info("Pruned {$views} views and {$shares} shares.");

        return self::SUCCESS;
    }
}
