<?php

namespace App\Http\Controllers\Customer\Concerns;

use App\Enums\BuilderStep;
use App\Models\Invitation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** JSON for fetch/autosave callers, redirect back to the builder step otherwise. */
trait RespondsToBuilder
{
    protected function done(Request $request, Invitation $invitation, BuilderStep $step, string $message, array $json = []): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['saved' => true, 'message' => $message] + $json);
        }

        return redirect()->route('invitations.builder', [$invitation, $step])->with('success', $message);
    }
}
