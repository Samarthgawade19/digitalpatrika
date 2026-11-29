<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BuilderStep;
use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Services\ActivityLogger;
use App\Services\InvitationStatsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function show(Invitation $invitation, InvitationStatsService $stats): View
    {
        return view('customer.invitations.stats', [
            'invitation' => $invitation,
            'stats' => $stats->summary($invitation),
        ]);
    }

    /** Opt in/out of search-engine indexing (privacy-first default: off). */
    public function visibility(Request $request, Invitation $invitation, ActivityLogger $activity): JsonResponse|RedirectResponse
    {
        $indexable = (bool) $request->validate(['is_indexable' => ['required', 'boolean']])['is_indexable'];
        $invitation->forceFill(['is_indexable' => $indexable])->save();
        $activity->log('invitation.visibility_changed', $invitation, ['indexable' => $indexable]);

        return $request->expectsJson()
            ? response()->json(['saved' => true, 'message' => __('builder.autosaved')])
            : redirect()->route('invitations.builder', [$invitation, BuilderStep::Publish])->with('success', __('builder.saved'));
    }
}
