<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BuilderStep;
use App\Enums\SectionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invitation\UpdateCoupleRequest;
use App\Http\Requests\Invitation\UpdateDesignRequest;
use App\Http\Requests\Invitation\UpdateDetailsRequest;
use App\Http\Requests\Invitation\UpdateSlugRequest;
use App\Http\Requests\Invitation\UpdateTemplateRequest;
use App\Models\Invitation;
use App\Models\MusicTrack;
use App\Models\Template;
use App\Services\InvitationContentService;
use App\Services\InvitationMediaService;
use App\Services\InvitationService;
use App\Services\ShareService;
use App\Templates\TemplateRegistry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Step-by-step invitation builder. Every save endpoint works both as a normal
 * form submit (redirect) and as a JSON autosave target.
 */
class InvitationBuilderController extends Controller
{
    public function __construct(
        private InvitationService $invitations,
        private TemplateRegistry $templates,
        private InvitationContentService $content,
        private InvitationMediaService $media,
        private ShareService $share,
    ) {}

    public function show(Invitation $invitation, BuilderStep $step): View|RedirectResponse
    {
        $this->invitations->markStepReached($invitation, $step);
        $invitation->load(array_filter([
            'template', 'plan',
            $step === BuilderStep::Couple ? 'bridePhoto' : null,
            $step === BuilderStep::Couple ? 'groomPhoto' : null,
            $step === BuilderStep::Couple ? 'couplePhoto' : null,
            $step === BuilderStep::Couple ? 'heroBackground' : null,
            $step === BuilderStep::Events ? 'events' : null,
            $step === BuilderStep::Venue ? 'venue' : null,
            $step === BuilderStep::Family ? 'familyMembers' : null,
            $step === BuilderStep::Gallery ? 'galleryImages.mediaFile' : null,
            $step === BuilderStep::Media ? 'heroBackground' : null,
            $step === BuilderStep::Media ? 'user' : null,
        ]));

        return view('customer.invitations.builder', [
            'invitation' => $invitation,
            'step' => $step,
            'steps' => BuilderStep::cases(),
            'templates' => $step === BuilderStep::Template ? Template::active()->get() : collect(),
            'publishProblems' => $step === BuilderStep::Publish ? $this->invitations->publishProblems($invitation) : [],
            'palettes' => $step === BuilderStep::Design ? $this->templates->palettes($invitation->template->key) : [],
            'currentPalette' => $step === BuilderStep::Design ? $this->templates->paletteKey($invitation) : null,
            'sectionRows' => $step === BuilderStep::Design ? $this->designSections($invitation) : collect(),
            'limits' => $this->content->limits($invitation),
            'features' => $this->media->features($invitation),
            'tracks' => $step === BuilderStep::Media ? MusicTrack::availableTo($invitation->user)->with('mediaFile')->get() : collect(),
            'share' => $step === BuilderStep::Publish ? [
                'whatsappUrl' => $this->share->whatsappUrl($invitation),
                'message' => $this->share->whatsappMessage($invitation),
            ] : null,
        ]);
    }

    public function updateTemplate(UpdateTemplateRequest $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $this->invitations->changeTemplate($invitation, $request->template());

        return $this->saved($request, $invitation, BuilderStep::Template);
    }

    public function updateCouple(UpdateCoupleRequest $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $this->invitations->update($invitation, $request->validated());

        return $this->saved($request, $invitation, BuilderStep::Couple);
    }

    public function updateDetails(UpdateDetailsRequest $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $this->invitations->update($invitation, $request->invitationData($invitation->timezone));

        return $this->saved($request, $invitation, BuilderStep::Details);
    }

    public function updateDesign(UpdateDesignRequest $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $this->invitations->updateDesign($invitation, $request->validated('palette'), $request->sectionOrder());

        return $this->saved($request, $invitation, BuilderStep::Design);
    }

    public function updateSlug(UpdateSlugRequest $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $this->invitations->changeSlug($invitation, $request->validated('slug'));

        return $this->saved($request, $invitation, BuilderStep::Publish);
    }

    /**
     * Sections offered in the Design step: only those the template can render
     * (no dead toggles), with the cover pinned first and the footer pinned last.
     */
    private function designSections(Invitation $invitation)
    {
        return $invitation->sections()->get()
            ->filter(fn ($s) => $this->templates->sectionView($invitation->template->key, $s->section_type) !== null)
            ->sortBy(fn ($s) => match ($s->section_type) {
                SectionType::Hero => -1,
                SectionType::Footer => PHP_INT_MAX,
                default => $s->sort_order,
            })
            ->values();
    }

    private function saved(Request $request, Invitation $invitation, BuilderStep $step): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'saved' => true,
                'saved_at' => now()->toIso8601String(),
                'message' => __('builder.autosaved'),
                'slug' => $invitation->slug,
            ]);
        }

        $target = $request->boolean('next') ? ($step->nextAvailable() ?? $step) : $step;

        return redirect()
            ->route('invitations.builder', [$invitation, $target])
            ->with('success', __('builder.saved'));
    }
}
