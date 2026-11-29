<?php

namespace App\Console\Commands;

use App\Enums\InvitationStatus;
use App\Models\Invitation;
use App\Notifications\InvitationExpiringSoon;
use App\Support\Features;
use Illuminate\Console\Command;

/**
 * Daily: email customers whose published invitation expires within N days.
 * Each invitation is reminded once (expiry_notified_at). Data is never deleted.
 */
class RemindExpiringInvitations extends Command
{
    protected $signature = 'invitations:remind-expiring {--days= : Override the reminder window}';

    protected $description = 'Send "expiring soon" reminders for published invitations';

    public function handle(): int
    {
        if (! Features::expiryReminders()) {
            $this->info('Expiry reminders are turned off (EXPIRY_REMINDERS=false).');

            return self::SUCCESS;
        }

        $days = (int) ($this->option('days') ?: config('nimantran.expiry_reminder_days'));
        $sent = 0;

        Invitation::query()
            ->with('user')
            ->where('status', InvitationStatus::Published->value)
            ->whereNull('expiry_notified_at')
            ->whereBetween('expires_at', [now(), now()->addDays($days)])
            ->chunkById(200, function ($invitations) use (&$sent) {
                foreach ($invitations as $invitation) {
                    if (! $invitation->user?->is_active) {
                        continue;
                    }
                    // Mark first (atomic) so overlapping runs never send twice.
                    $claimed = Invitation::whereKey($invitation->id)->whereNull('expiry_notified_at')
                        ->toBase()->update(['expiry_notified_at' => now()]);
                    if ($claimed) {
                        $invitation->user->notify(new InvitationExpiringSoon($invitation));
                        $sent++;
                    }
                }
            });

        $this->info("Expiry reminders sent: {$sent}");

        return self::SUCCESS;
    }
}
