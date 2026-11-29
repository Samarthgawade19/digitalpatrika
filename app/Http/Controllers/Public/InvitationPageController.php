<?php

namespace App\Http\Controllers\Public;

use App\Enums\ShareChannel;
use App\Http\Controllers\Controller;
use App\Jobs\RecordInvitationView;
use App\Models\Invitation;
use App\Models\InvitationShare;
use App\Services\InvitationCache;
use App\Services\InvitationRenderer;
use App\Support\Visitor;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

/**
 * Public invitation at https://domain/{slug} — the high-traffic page.
 *
 * - Runs WITHOUT session/cookie/CSRF middleware (see routes): no session row
 *   is written per guest and responses are cacheable.
 * - Live state (published / not expired / not suspended) is checked on every
 *   request with one indexed query; only the rendered HTML is cached.
 * - ETag lets returning browsers revalidate with a 304.
 * - Views are recorded after the response is sent (guests never wait).
 */
class InvitationPageController extends Controller
{
    public function __invoke(Request $request, string $slug, InvitationRenderer $renderer, InvitationCache $cache): Response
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

        $html = $cache->rememberPage($invitation, fn () => $renderer->render($invitation));

        if (! Visitor::isBot($request)) {
            $job = new RecordInvitationView($invitation->id, Visitor::hash($request), Visitor::device($request), Visitor::referrerHost($request));
            // With a queue worker (ANALYTICS_QUEUE=true) it is queued; otherwise it runs
            // after the response has been sent, so the guest never waits.
            config('nimantran.analytics_queue') ? dispatch($job) : \Illuminate\Support\defer(fn () => dispatch_sync($job));
        }

        $response = new HttpResponse($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
        $response->setEtag(md5($html));
        // Always revalidate (cheap 304 via ETag): edits, unpublish and suspension must be
        // visible immediately — the expensive rendering is already cached server-side.
        $response->headers->set('Cache-Control', 'public, no-cache');
        if (! $invitation->is_indexable) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }
        $response->isNotModified($request);

        return $response;
    }

    /** Share-click beacon from the guest page (no CSRF: the page is cached and sessionless). */
    public function share(Request $request, string $slug): Response
    {
        $data = $request->validate(['channel' => ['required', Rule::enum(ShareChannel::class)]]);
        $invitation = Invitation::live()->where('slug', $slug)->first();

        if ($invitation && ! Visitor::isBot($request)) {
            $hash = Visitor::hash($request);
            $already = InvitationShare::where('invitation_id', $invitation->id)->where('visitor_hash', $hash)
                ->where('channel', $data['channel'])->where('created_at', '>=', now()->startOfDay())->exists();

            if (! $already) {
                $share = new InvitationShare(['channel' => $data['channel'], 'visitor_hash' => $hash]);
                $share->invitation_id = $invitation->id;
                $share->save();
                Invitation::whereKey($invitation->id)->toBase()->increment('shares_count');
            }
        }

        return response()->noContent();
    }
}
