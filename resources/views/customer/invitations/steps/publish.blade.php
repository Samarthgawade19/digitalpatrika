@php($slugMessages = ['checking' => __('builder.slug.checking')])
<div class="space-y-8">
    {{-- Link (slug) --}}
    <section>
        <h2 class="font-display text-lg text-brand-800">{{ __('builder.fields.slug') }}</h2>
        <form method="POST" action="{{ route('invitations.update.slug', $invitation) }}" class="mt-3"
            x-data="slugChecker(@js(route('invitations.slug.check', $invitation)), @js(old('slug', $invitation->slug)), @js($slugMessages))">
            @csrf
            @method('PUT')
            <label for="slug" class="sr-only">{{ __('builder.fields.slug') }}</label>
            <div class="flex flex-col gap-2 sm:flex-row">
                <div class="flex min-w-0 flex-1 items-stretch overflow-hidden rounded-lg border border-gray-300 focus-within:border-brand-500 focus-within:ring-1 focus-within:ring-brand-500" dir="ltr">
                    <span class="hidden items-center bg-gray-50 px-3 text-sm text-gray-500 sm:flex">{{ preg_replace('#^https?://#', '', url('/')) }}/</span>
                    <input id="slug" name="slug" type="text" x-model="slug" @input="check()" maxlength="80" autocomplete="off" spellcheck="false" inputmode="url"
                        class="min-w-0 flex-1 border-0 focus:ring-0" aria-describedby="slug-status">
                </div>
                <x-button variant="secondary">{{ __('builder.slug.save') }}</x-button>
            </div>
            <p id="slug-status" class="mt-2 text-sm" aria-live="polite"
                :class="{ 'text-green-700': status === 'ok', 'text-red-600': status === 'bad', 'text-gray-500': status === 'checking' }">
                <span x-text="message"></span>
                <template x-if="status === 'bad' && suggestion">
                    <span>{{ __('builder.slug.try') }} <button type="button" class="font-semibold underline" @click="useSuggestion()" x-text="suggestion"></button></span>
                </template>
            </p>
            @error('slug')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            @if ($invitation->published_at)
                <p class="mt-2 text-xs text-amber-700">⚠ {{ __('builder.slug.change_warning') }}</p>
            @endif
        </form>
    </section>

    {{-- Publish --}}
    <section class="border-t border-gray-100 pt-6">
        <h2 class="font-display text-lg text-brand-800">{{ __('builder.publish.title') }}</h2>

        <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
            <div><dt class="inline text-gray-500">{{ __('builder.publish.status') }}:</dt> <dd class="inline"><x-status-badge :status="$invitation->status" /></dd></div>
            <div><dt class="inline text-gray-500">{{ __('admin.common.plan') }}:</dt> <dd class="inline">{{ $invitation->plan?->displayName() ?? '—' }}@if (\App\Support\Features::onlinePayments()) · <a href="{{ route('invitations.upgrade', $invitation) }}" class="text-brand-700 underline">{{ __('billing.upgrade') }}</a>@endif</dd></div>
            <div><dt class="inline text-gray-500">{{ __('builder.publish.expires') }}:</dt>
                <dd class="inline">{{ $invitation->expires_at ? \App\Support\MarathiDate::date($invitation->expires_at) : __('builder.publish.no_expiry') }}</dd></div>
        </dl>

        @if ($invitation->expires_at && $invitation->wedding_at && $invitation->expires_at->lt($invitation->wedding_at))
            <p class="mt-3 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">⚠ {{ __('builder.publish.expires_before_wedding') }}@if (\App\Support\Features::onlinePayments()) <a href="{{ route('invitations.upgrade', $invitation) }}" class="font-semibold underline">{{ __('billing.upgrade') }} →</a>@endif</p>
        @endif

        @if ($invitation->isLive())
            <div class="mt-4 rounded-lg border border-green-200 bg-green-50 p-4 text-sm">
                <p class="text-green-800">{{ __('builder.publish.live_at') }}</p>
                <a href="{{ $invitation->publicUrl() }}" target="_blank" rel="noopener" class="mt-1 block break-all font-semibold text-green-900 underline" dir="ltr">{{ $invitation->publicUrl() }}</a>
            </div>
        @endif

        @if ($publishProblems)
            <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                <p class="font-medium">{{ __('builder.publish.not_ready') }}</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($publishProblems as $problem)
                        <li>{{ $problem }}</li>
                    @endforeach
                </ul>
            </div>
        @elseif (! $invitation->isPublished())
            <p class="mt-4 text-sm text-green-700">{{ __('builder.publish.ready') }}</p>
        @endif

        @foreach (['bride_name_mr', 'groom_name_mr', 'wedding_at', 'template_id', 'status', 'expires_at'] as $field)
            @error($field)<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        @endforeach

        <div class="mt-5 flex flex-wrap gap-3">
            @if ($invitation->isPublished())
                <form method="POST" action="{{ route('invitations.unpublish', $invitation) }}"
                    x-data @submit="if (! confirm(@js(__('builder.publish.unpublish_confirm')))) $event.preventDefault()">
                    @csrf
                    <x-button variant="secondary">{{ __('builder.publish.unpublish_button') }}</x-button>
                </form>
            @elseif (! $invitation->isSuspended())
                <form method="POST" action="{{ route('invitations.publish', $invitation) }}">
                    @csrf
                    <x-button :disabled="(bool) $publishProblems" class="px-6">{{ __('builder.publish.button') }}</x-button>
                </form>
            @endif
            <x-button variant="secondary" :href="route('invitations.preview', $invitation)" target="_blank" rel="noopener">{{ __('builder.preview') }} ↗</x-button>
        </div>
    </section>

    @include('customer.invitations.partials.share-panel')

    @if ($prev = $step->previous())
        <div class="border-t border-gray-100 pt-5">
            <a href="{{ route('invitations.builder', [$invitation, $prev]) }}" class="text-sm text-gray-600 hover:text-brand-700">← {{ __('builder.previous') }}</a>
        </div>
    @endif
</div>
