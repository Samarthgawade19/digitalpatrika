<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BuilderStep;
use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Services\InvitationService;
use Illuminate\Http\RedirectResponse;

class InvitationPublishController extends Controller
{
    public function __construct(private InvitationService $invitations) {}

    public function publish(Invitation $invitation): RedirectResponse
    {
        // Throws ValidationException (→ redirect back with Marathi errors) if not ready.
        $this->invitations->publish($invitation->load('template', 'plan'));

        return redirect()
            ->route('invitations.builder', [$invitation, BuilderStep::Publish])
            ->with('success', __('builder.publish.done'));
    }

    public function unpublish(Invitation $invitation): RedirectResponse
    {
        $this->invitations->unpublish($invitation);

        return redirect()
            ->route('invitations.builder', [$invitation, BuilderStep::Publish])
            ->with('success', __('builder.publish.undone'));
    }
}
