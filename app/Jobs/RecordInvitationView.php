<?php

namespace App\Jobs;

use App\Models\Invitation;
use App\Models\InvitationView;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Records one public page view. Dispatched "after response" so the guest
 * never waits for it; can also run on a real queue worker (ShouldQueue).
 */
class RecordInvitationView implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $invitationId,
        public string $visitorHash,
        public string $device,
        public ?string $referrerHost,
    ) {}

    public function handle(): void
    {
        $view = new InvitationView([
            'visitor_hash' => $this->visitorHash,
            'device' => $this->device,
            'referrer_host' => $this->referrerHost,
        ]);
        $view->invitation_id = $this->invitationId;
        $view->save();

        // Query-builder increment: no model events, so the page cache is NOT invalidated.
        Invitation::whereKey($this->invitationId)->toBase()->increment('views_count');
    }
}
