<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BuilderStep;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Customer\Concerns\RespondsToBuilder;
use App\Http\Requests\Invitation\PhotoUploadRequest;
use App\Models\Invitation;
use App\Services\InvitationContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Bride / groom / couple photo and hero background image ({slot} is route-constrained). */
class PhotoController extends Controller
{
    use RespondsToBuilder;

    public function __construct(private InvitationContentService $content) {}

    public function store(PhotoUploadRequest $request, Invitation $invitation, string $slot): JsonResponse|RedirectResponse
    {
        $this->content->setPhoto($invitation->loadMissing('user'), $slot, $request->file('photo'));
        $media = $invitation->fresh()->{$this->relationFor($slot)};

        return $this->done($request, $invitation, BuilderStep::Couple, __('content.photo.saved'), [
            'url' => $media?->url('sm'),
        ]);
    }

    public function destroy(Request $request, Invitation $invitation, string $slot): JsonResponse|RedirectResponse
    {
        $this->content->removePhoto($invitation, $slot);

        return $this->done($request, $invitation, BuilderStep::Couple, __('content.photo.removed'));
    }

    private function relationFor(string $slot): string
    {
        return match ($slot) {
            'bride' => 'bridePhoto',
            'groom' => 'groomPhoto',
            'couple' => 'couplePhoto',
            'hero' => 'heroBackground',
        };
    }
}
