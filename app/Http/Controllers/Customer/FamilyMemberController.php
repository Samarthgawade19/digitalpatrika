<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BuilderStep;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Customer\Concerns\RespondsToBuilder;
use App\Http\Requests\Invitation\FamilyMemberRequest;
use App\Models\FamilyMember;
use App\Models\Invitation;
use App\Services\InvitationContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FamilyMemberController extends Controller
{
    use RespondsToBuilder;

    public function __construct(private InvitationContentService $content) {}

    public function store(FamilyMemberRequest $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $this->content->addFamilyMember($invitation, $request->validated());

        return $this->done($request, $invitation, BuilderStep::Family, __('content.family.added'));
    }

    public function update(FamilyMemberRequest $request, Invitation $invitation, FamilyMember $familyMember): JsonResponse|RedirectResponse
    {
        $this->content->updateFamilyMember($familyMember, $request->validated());

        return $this->done($request, $invitation, BuilderStep::Family, __('builder.autosaved'));
    }

    public function destroy(Request $request, Invitation $invitation, FamilyMember $familyMember): JsonResponse|RedirectResponse
    {
        $this->content->deleteFamilyMember($familyMember);

        return $this->done($request, $invitation, BuilderStep::Family, __('content.family.deleted'));
    }

    public function move(Request $request, Invitation $invitation, FamilyMember $familyMember): JsonResponse|RedirectResponse
    {
        $direction = $request->validate(['direction' => ['required', 'in:up,down']])['direction'];
        $this->content->moveFamilyMember($familyMember, $direction);

        return $this->done($request, $invitation, BuilderStep::Family, __('content.moved'));
    }
}
