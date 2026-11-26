<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Services\InvitationRenderer;
use Symfony\Component\HttpFoundation\Response;

/**
 * Public invitation at https://domain/{slug}.
 *
 * - never published / unknown / deleted slug → 404
 * - expired → 410 with the Marathi "unavailable" message (data is kept)
 * - unpublished or suspended → 404 with the same friendly message
 */
class InvitationPageController extends Controller
{
    public function __invoke(string $slug, InvitationRenderer $renderer): Response
    {
        $invitation = Invitation::where('slug', $slug)->first();

        if (! $invitation || $invitation->published_at === null) {
            abort(404);
        }

        if (! $invitation->isLive()) {
            return response()
                ->view('public.invitation-unavailable', [], $invitation->isExpired() ? 410 : 404)
                ->header('X-Robots-Tag', 'noindex');
        }

        return response($renderer->render($invitation));
    }
}
