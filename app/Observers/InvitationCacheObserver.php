<?php

namespace App\Observers;

use App\Models\Invitation;
use App\Models\MusicTrack;
use App\Services\InvitationCache;
use Illuminate\Database\Eloquent\Model;

/**
 * Invalidates the cached public page when an invitation or any of its
 * child records change. Registered for Invitation and its content models
 * in AppServiceProvider; shared models (Template, Plan, …) invalidate all.
 */
class InvitationCacheObserver
{
    public function __construct(private InvitationCache $cache) {}

    public function saved(Model $model): void
    {
        $this->invalidate($model);
    }

    public function deleted(Model $model): void
    {
        $this->invalidate($model);
    }

    private function invalidate(Model $model): void
    {
        if ($model instanceof Invitation) {
            $this->cache->forget($model->id);

            return;
        }

        if (isset($model->invitation_id)) {
            $this->cache->forget((int) $model->invitation_id);

            return;
        }

        // A customer's own uploaded track only matters once selected (which saves the invitation).
        if ($model instanceof MusicTrack && $model->user_id !== null) {
            return;
        }

        // Shared model (template, plan, setting, library music…).
        $this->cache->forgetAll();
    }
}
