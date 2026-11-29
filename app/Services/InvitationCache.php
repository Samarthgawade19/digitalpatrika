<?php

namespace App\Services;

use App\Models\Invitation;
use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Cache for rendered public invitation pages.
 *
 * Invalidation is version-based (works on every cache store, no tags needed):
 *   key = invitation-page:{id}:{invitation version}:{global version}
 * - The invitation version is bumped whenever the invitation or any of its
 *   content (sections, events, venue, family, gallery…) changes.
 * - The global version is bumped when shared inputs change (templates, plans,
 *   settings, music library), invalidating every page at once.
 * Old entries simply expire (TTL).
 */
class InvitationCache
{
    private const TTL = 86400; // 1 day

    public function rememberPage(Invitation $invitation, Closure $render): string
    {
        return Cache::remember($this->pageKey($invitation->id), self::TTL, $render);
    }

    public function forget(int $invitationId): void
    {
        Cache::forever($this->versionKey($invitationId), $this->version($invitationId) + 1);
    }

    public function forgetAll(): void
    {
        Cache::forever('invitation-page:global-version', $this->globalVersion() + 1);
    }

    public function pageKey(int $invitationId): string
    {
        return sprintf('invitation-page:%d:%d:%d', $invitationId, $this->version($invitationId), $this->globalVersion());
    }

    private function version(int $invitationId): int
    {
        return (int) Cache::get($this->versionKey($invitationId), 0);
    }

    private function globalVersion(): int
    {
        return (int) Cache::get('invitation-page:global-version', 0);
    }

    private function versionKey(int $invitationId): string
    {
        return "invitation-page:{$invitationId}:version";
    }
}
