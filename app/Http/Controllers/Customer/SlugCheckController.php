<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Services\SlugService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Live "is this URL available?" check used by the builder (throttled route).
 */
class SlugCheckController extends Controller
{
    public function __invoke(Request $request, Invitation $invitation, SlugService $slugs): JsonResponse
    {
        $request->validate(['slug' => ['required', 'string', 'max:120']]);

        $raw = (string) $request->query('slug');
        $slug = $slugs->normalize($raw);

        $reason = match (true) {
            ! $slugs->isWellFormed($slug) => __('builder.slug.invalid', [
                'min' => config('nimantran.invitations.slug_min_length'),
                'max' => config('nimantran.invitations.slug_max_length'),
            ]),
            $slugs->isReserved($slug) => __('builder.slug.reserved'),
            $slugs->isTaken($slug, $invitation->id) => __('builder.slug.taken'),
            default => null,
        };

        return response()->json([
            'slug' => $slug,
            'available' => $reason === null,
            'message' => $reason ?? __('builder.slug.available'),
            'url' => url('/'.$slug),
            'suggestion' => $reason ? $slugs->unique($slug ?: 'shubh-vivah', $invitation->id) : null,
        ]);
    }
}
