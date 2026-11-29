<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BuilderStep;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Customer\Concerns\RespondsToBuilder;
use App\Http\Requests\Invitation\VenueRequest;
use App\Models\Invitation;
use App\Services\InvitationContentService;
use App\Support\SafeUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class VenueController extends Controller
{
    use RespondsToBuilder;

    public function __construct(private InvitationContentService $content) {}

    public function update(VenueRequest $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $venue = $this->content->saveVenue($invitation, $request->validated());
        $next = $request->boolean('next') ? BuilderStep::Venue->nextAvailable() : BuilderStep::Venue;

        if ($request->expectsJson()) {
            return response()->json([
                'saved' => true,
                'message' => __('builder.autosaved'),
                'latitude' => $venue->latitude,
                'longitude' => $venue->longitude,
                'embed' => SafeUrl::mapEmbed($venue->latitude, $venue->longitude, $venue->address),
            ]);
        }

        return redirect()->route('invitations.builder', [$invitation, $next ?? BuilderStep::Venue])->with('success', __('builder.saved'));
    }
}
