@php($autosaveMessages = ['saving' => __('builder.saving'), 'saved' => __('builder.autosaved'), 'failed' => __('builder.save_failed'), 'network' => __('builder.network_error'), 'unsaved' => __('builder.unsaved_warning')])
@php($events = $invitation->events)
@php($max = $limits['events'])

<div class="space-y-6">
    <div class="flex flex-wrap items-start justify-between gap-2">
        <p class="text-sm text-gray-600">{{ __('content.events.intro') }}</p>
        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">{{ __('content.count', ['count' => $events->count(), 'max' => $max]) }}</span>
    </div>

    {{-- Existing events --}}
    @forelse ($events as $event)
        <details class="group rounded-xl border border-gray-200 bg-white" @if ($loop->last && session('success') === __('content.events.added')) open @endif>
            <summary class="flex cursor-pointer list-none items-center gap-3 p-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-700">
                    @include('templates._shared.parts.icon', ['icon' => $event->icon ?: 'default'])
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate font-semibold text-gray-900">{{ $event->title_mr }}</span>
                    <span class="block truncate text-xs text-gray-500">
                        {{ $event->date_text_mr ?: \App\Support\MarathiDate::date($event->event_date) }}
                        @if ($event->start_time) · {{ \App\Support\MarathiDate::time(\Illuminate\Support\Carbon::parse($event->start_time)) }}@endif
                        @if ($event->venue_name) · {{ $event->venue_name }}@endif
                    </span>
                </span>
                <span class="text-xs text-brand-700 group-open:hidden">{{ __('content.edit') }}</span>
            </summary>
            <div class="border-t border-gray-100 p-4">
                <form method="POST" action="{{ route('invitations.events.update', [$invitation, $event]) }}" x-data="autosaveForm(@js($autosaveMessages))">
                    @csrf
                    @method('PUT')
                    @include('customer.invitations.partials.event-fields', ['p' => 'e'.$event->id.'_', 'event' => $event, 'useOld' => false])
                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <x-button variant="secondary">{{ __('builder.save') }}</x-button>
                        <p class="text-sm" role="status" aria-live="polite" :class="{ 'text-green-700': state === 'saved', 'text-red-600': state === 'error', 'text-gray-500': state === 'saving' }" x-text="message"></p>
                    </div>
                </form>
                <div class="mt-4 flex justify-end border-t border-gray-100 pt-3">
                    @include('customer.invitations.partials.move-delete', [
                        'moveRoute' => route('invitations.events.move', [$invitation, $event]),
                        'deleteRoute' => route('invitations.events.destroy', [$invitation, $event]),
                        'first' => $loop->first, 'last' => $loop->last,
                    ])
                </div>
            </div>
        </details>
    @empty
        <p class="rounded-xl border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500">{{ __('content.events.empty') }}</p>
    @endforelse

    {{-- Add event --}}
    @if ($events->count() < $max)
        <section class="rounded-xl border border-brand-100 bg-brand-50/40 p-4 sm:p-5"
            x-data="{ pick(p) { $refs.title_mr.value = p.title_mr; $refs.title.value = p.title; $refs.icon.value = p.icon; $refs.title_mr.focus(); } }">
            <h2 class="font-display text-lg text-brand-800">{{ __('content.events.add_title') }}</h2>
            <div class="mt-2 flex flex-wrap items-center gap-2 text-sm">
                <span class="text-gray-500">{{ __('content.events.quick') }}</span>
                @foreach (__('content.events.presets') as $preset)
                    <button type="button" class="rounded-full border border-brand-200 bg-white px-3 py-1 text-brand-800 hover:bg-brand-50" @click="pick(@js($preset))">{{ $preset['title_mr'] }}</button>
                @endforeach
            </div>
            <form method="POST" action="{{ route('invitations.events.store', $invitation) }}" class="mt-4">
                @csrf
                @include('customer.invitations.partials.event-fields', ['p' => 'new_', 'event' => null, 'useOld' => true])
                <x-button class="mt-4">+ {{ __('content.events.add') }}</x-button>
            </form>
        </section>
    @else
        <p class="rounded-lg bg-amber-50 p-3 text-sm text-amber-800">{{ __('content.events.limit_reached', ['max' => $max]) }}</p>
    @endif

    @include('customer.invitations.partials.step-nav')
</div>
