<?php

use App\Support\Features;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Scheduled tasks
|--------------------------------------------------------------------------
| Requires one cron entry on the server (see docs/DEPLOYMENT.md):
|   * * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
*/

// Remind customers 7 days before their invitation expires (data is never deleted).
Schedule::command('invitations:remind-expiring')->when(fn () => Features::expiryReminders())->dailyAt('09:00')->timezone('Asia/Kolkata')->withoutOverlapping()->onOneServer();

// Keep raw analytics tables small (totals are kept on each invitation).
Schedule::command('analytics:prune')->dailyAt('03:30')->timezone('Asia/Kolkata')->withoutOverlapping()->onOneServer();

// Housekeeping.
Schedule::command('auth:clear-resets')->daily();
