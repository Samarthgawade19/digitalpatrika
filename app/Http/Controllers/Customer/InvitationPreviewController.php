<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Services\InvitationRenderer;
use Symfony\Component\HttpFoundation\Response;

/**
 * Owner-only preview of the invitation in any status (draft included).
 * Rendered by the same renderer as the public page, marked noindex.
 */
class InvitationPreviewController extends Controller
{
    public function __invoke(Invitation $invitation, InvitationRenderer $renderer): Response
    {
        return response($renderer->render($invitation, preview: true))
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
