<?php

namespace App\Policies;

use App\Models\Invitation;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Customers may only touch their own invitations; admins may manage any.
 * Non-owners get a 404 (not 403) so invitation IDs cannot be probed (IDOR).
 */
class InvitationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Invitation $invitation): Response
    {
        return $this->ownerOrAdmin($user, $invitation);
    }

    public function update(User $user, Invitation $invitation): Response
    {
        return $this->ownerOrAdmin($user, $invitation);
    }

    public function delete(User $user, Invitation $invitation): Response
    {
        return $this->ownerOrAdmin($user, $invitation);
    }

    /** Suspended invitations can only be changed by an admin. */
    public function publish(User $user, Invitation $invitation): Response
    {
        $base = $this->ownerOrAdmin($user, $invitation);
        if ($base->denied()) {
            return $base;
        }

        return $invitation->isSuspended() && ! $user->isAdmin()
            ? Response::deny(__('builder.publish.suspended'))
            : Response::allow();
    }

    private function ownerOrAdmin(User $user, Invitation $invitation): Response
    {
        return $user->isAdmin() || $invitation->user_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
