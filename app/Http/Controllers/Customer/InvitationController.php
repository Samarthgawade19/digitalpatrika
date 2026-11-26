<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BuilderStep;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invitation\StoreInvitationRequest;
use App\Models\Invitation;
use App\Models\Template;
use App\Services\InvitationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    public function __construct(private InvitationService $invitations) {}

    public function index(Request $request): View
    {
        return view('customer.invitations.index', [
            'invitations' => $request->user()->invitations()
                ->with('template:id,key,name,name_mr')
                ->latest('updated_at')
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('customer.invitations.create', [
            'templates' => Template::active()->get(),
        ]);
    }

    public function store(StoreInvitationRequest $request): RedirectResponse
    {
        $invitation = $this->invitations->create($request->user(), $request->template(), $request->invitationData());

        return redirect()
            ->route('invitations.builder', [$invitation, BuilderStep::Couple])
            ->with('success', __('builder.created'));
    }

    public function destroy(Invitation $invitation): RedirectResponse
    {
        $this->invitations->delete($invitation);

        return redirect()->route('invitations.index')->with('success', __('builder.deleted'));
    }
}
