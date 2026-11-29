<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvitationStatus;
use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Plan;
use App\Services\ActivityLogger;
use App\Services\InvitationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvitationController extends Controller
{
    public function __construct(private InvitationService $invitations) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $invitations = Invitation::query()
            ->with(['user:id,name,email', 'template:id,name,name_mr', 'plan:id,name,name_mr'])
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('slug', 'like', "%{$q}%")
                ->orWhere('bride_name', 'like', "%{$q}%")->orWhere('groom_name', 'like', "%{$q}%")
                ->orWhere('bride_name_mr', 'like', "%{$q}%")->orWhere('groom_name_mr', 'like', "%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$q}%"))))
            ->when($request->query('status') === 'expired', fn ($query) => $query->whereNotNull('expires_at')->where('expires_at', '<', now()))
            ->when(in_array($request->query('status'), array_column(InvitationStatus::cases(), 'value'), true),
                fn ($query) => $query->where('status', $request->query('status')))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.invitations.index', compact('invitations', 'q'));
    }

    public function show(Invitation $invitation): View
    {
        $invitation->load(['user', 'template', 'plan', 'orders.plan', 'events', 'venue'])->loadCount(['galleryImages', 'familyMembers']);

        return view('admin.invitations.show', [
            'invitation' => $invitation,
            'plans' => Plan::orderBy('sort_order')->get(),
        ]);
    }

    public function suspend(Request $request, Invitation $invitation): RedirectResponse
    {
        $reason = $request->validate(['reason' => ['nullable', 'string', 'max:255']])['reason'] ?? null;
        $this->invitations->suspend($invitation, $reason, $request->user());

        return back()->with('success', __('admin.invitations.suspended'));
    }

    public function unsuspend(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->invitations->unsuspend($invitation, $request->user());

        return back()->with('success', __('admin.invitations.unsuspended'));
    }

    /** Admin override of plan / validity (e.g. support case, complimentary upgrade). */
    public function updatePlan(Request $request, Invitation $invitation, ActivityLogger $activity): RedirectResponse
    {
        $data = $request->validate([
            'plan_id' => ['required', 'integer', Rule::exists('plans', 'id')],
            'expires_at' => ['nullable', 'date'],
        ]);

        $before = ['plan_id' => $invitation->plan_id, 'expires_at' => $invitation->expires_at?->toDateTimeString()];
        $invitation->forceFill(['plan_id' => $data['plan_id'], 'expires_at' => $data['expires_at'] ?? null])->save();
        $activity->log('admin.invitation_plan_changed', $invitation, ['before' => $before, 'after' => $data]);

        return back()->with('success', __('admin.invitations.plan_updated'));
    }
}
