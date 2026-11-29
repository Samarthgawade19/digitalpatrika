<x-layouts.app :title="__('builder.my_invitations')">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-semibold text-gray-900">{{ __('builder.my_invitations') }}</h1>
        <x-button :href="route('invitations.create')">+ {{ __('app.nav.create_invitation') }}</x-button>
    </div>

    @if ($invitations->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center">
            <p class="font-display text-lg text-brand-800">{{ __('app.dashboard.empty_title') }}</p>
            <p class="mt-1 text-sm text-gray-500">{{ __('app.dashboard.empty_body') }}</p>
            <x-button :href="route('invitations.create')" class="mt-5">{{ __('builder.new') }}</x-button>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($invitations as $invitation)
                <article class="flex flex-col rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <h2 class="font-display text-lg leading-snug text-brand-800">
                            {{ $invitation->brideDisplayName() }} <span class="text-brand-400">❤</span> {{ $invitation->groomDisplayName() }}
                        </h2>
                        <x-status-badge :status="$invitation->status" class="shrink-0" />
                    </div>
                    <p class="mt-1 truncate text-xs text-gray-500" dir="ltr">/{{ $invitation->slug }}</p>
                    <p class="mt-1 text-xs text-gray-500">{{ $invitation->template->displayName() }} · {{ __('app.dashboard.updated') }} {{ $invitation->updated_at->diffForHumans() }}</p>

                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-gray-100 pt-4 text-sm">
                        <x-button :href="route('invitations.builder', [$invitation, \App\Enums\BuilderStep::Couple])" class="px-3 py-1.5">{{ __('builder.edit') }}</x-button>
                        <x-button variant="secondary" :href="route('invitations.preview', $invitation)" target="_blank" rel="noopener" class="px-3 py-1.5">{{ __('builder.preview') }}</x-button>
                        <a href="{{ route('invitations.stats', $invitation) }}" class="text-gray-600 hover:text-brand-700">📊 {{ number_format($invitation->views_count) }}</a>
                        @if ($invitation->isLive())
                            <a href="{{ $invitation->publicUrl() }}" target="_blank" rel="noopener" class="text-brand-700 hover:underline">{{ __('builder.open_public') }} ↗</a>
                        @endif
                        <form method="POST" action="{{ route('invitations.destroy', $invitation) }}" class="ml-auto"
                            x-data @submit="if (! confirm(@js(__('builder.delete_confirm')))) $event.preventDefault()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">{{ __('builder.delete') }}</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $invitations->links() }}</div>
    @endif
</x-layouts.app>
