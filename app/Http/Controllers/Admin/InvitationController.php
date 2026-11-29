<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BuilderStep;
use App\Enums\InvitationStatus;
use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Plan;
use App\Models\Template;
use App\Services\ActivityLogger;
use App\Services\InvitationService;
use App\Services\ShareService;
use App\Support\Features;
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
                ->orWhere('client_name', 'like', "%{$q}%")->orWhere('client_phone', 'like', "%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$q}%"))))
            ->when($request->query('status') === 'expired', fn ($query) => $query->whereNotNull('expires_at')->where('expires_at', '<', now()))
            ->when(in_array($request->query('status'), array_column(InvitationStatus::cases(), 'value'), true),
                fn ($query) => $query->where('status', $request->query('status')))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.invitations.index', compact('invitations', 'q'));
    }

    /** Managed service: the admin creates an invitation for a client who ordered on WhatsApp. */
    public function create(): View
    {
        return view('admin.invitations.create', ['templates' => Template::active()->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'template_id' => ['required', 'integer', Rule::exists('templates', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'bride_name_mr' => ['required', 'string', 'max:150'],
            'groom_name_mr' => ['required', 'string', 'max:150'],
            'bride_name' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
            'groom_name' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
            ...$this->clientRules(),
        ]);

        $invitation = $this->invitations->create(
            $request->user(),
            Template::findOrFail($data['template_id']),
            collect($data)->only(['bride_name_mr', 'groom_name_mr', 'bride_name', 'groom_name'])->all(),
        );
        $invitation->forceFill($this->clientData($data))->save();

        return redirect()
            ->route('invitations.builder', [$invitation, BuilderStep::Couple])
            ->with('success', __('builder.created'));
    }

    public function updateClient(Request $request, Invitation $invitation, ActivityLogger $activity): RedirectResponse
    {
        $data = $request->validate($this->clientRules());
        $invitation->forceFill($this->clientData($data))->save();
        $activity->log('admin.invitation_client_updated', $invitation);

        return back()->with('success', __('admin.common.saved'));
    }

    private function clientRules(): array
    {
        return [
            'client_name' => ['nullable', 'string', 'max:150'],
            // Indian mobile; spaces/dashes allowed ("+91 98765 43210"), digits kept on save.
            'client_phone' => ['nullable', 'string', 'max:20', 'regex:/^(\+?91)?[\s-]*[6-9](?:[\s-]*\d){9}$/'],
            'client_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    private function clientData(array $data): array
    {
        $phone = isset($data['client_phone']) ? preg_replace('/\D/', '', $data['client_phone']) : null;

        return [
            'client_name' => $data['client_name'] ?? null,
            // Stored as 10 digits; WhatsApp links add the 91 country code.
            'client_phone' => $phone ? substr($phone, -10) : null,
            'client_notes' => $data['client_notes'] ?? null,
        ];
    }

    public function show(Invitation $invitation): View
    {
        $invitation->load(['user', 'template', 'plan', 'orders.plan', 'events', 'venue'])->loadCount(['galleryImages', 'familyMembers']);

        return view('admin.invitations.show', [
            'invitation' => $invitation,
            'plans' => Plan::orderBy('sort_order')->get(),
            // Send the finished invitation to the client on WhatsApp (message + link prefilled).
            'clientWhatsapp' => $invitation->client_phone
                ? 'https://wa.me/91'.$invitation->client_phone.'?text='.rawurlencode(app(ShareService::class)->whatsappMessage($invitation))
                : null,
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
            // Managed mode: the package is only a label, so it may be left empty.
            'plan_id' => [Features::planLimits() ? 'required' : 'nullable', 'integer', Rule::exists('plans', 'id')],
            'expires_at' => ['nullable', 'date'],
        ]);

        $before = ['plan_id' => $invitation->plan_id, 'expires_at' => $invitation->expires_at?->toDateTimeString()];
        $invitation->forceFill(['plan_id' => $data['plan_id'], 'expires_at' => $data['expires_at'] ?? null])->save();
        $activity->log('admin.invitation_plan_changed', $invitation, ['before' => $before, 'after' => $data]);

        return back()->with('success', __('admin.invitations.plan_updated'));
    }
}
