<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BuilderStep;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Customer\Concerns\RespondsToBuilder;
use App\Http\Requests\Invitation\EventRequest;
use App\Models\Event;
use App\Models\Invitation;
use App\Services\InvitationContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Routes use scoped bindings: {event} must belong to {invitation}, and the
 * invitation is authorised by InvitationPolicy (`can:update,invitation`).
 */
class EventController extends Controller
{
    use RespondsToBuilder;

    public function __construct(private InvitationContentService $content) {}

    public function store(EventRequest $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $this->content->addEvent($invitation, $request->validated());

        return $this->done($request, $invitation, BuilderStep::Events, __('content.events.added'));
    }

    public function update(EventRequest $request, Invitation $invitation, Event $event): JsonResponse|RedirectResponse
    {
        $this->content->updateEvent($event, $request->validated());

        return $this->done($request, $invitation, BuilderStep::Events, __('builder.autosaved'));
    }

    public function destroy(Request $request, Invitation $invitation, Event $event): JsonResponse|RedirectResponse
    {
        $this->content->deleteEvent($event);

        return $this->done($request, $invitation, BuilderStep::Events, __('content.events.deleted'));
    }

    public function move(Request $request, Invitation $invitation, Event $event): JsonResponse|RedirectResponse
    {
        $direction = $request->validate(['direction' => ['required', 'in:up,down']])['direction'];
        $this->content->moveEvent($event, $direction);

        return $this->done($request, $invitation, BuilderStep::Events, __('content.moved'));
    }
}
