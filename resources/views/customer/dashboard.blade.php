<x-layouts.app :title="__('app.nav.dashboard')">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">{{ __('app.dashboard.welcome', ['name' => auth()->user()->name]) }}</h1>
            <p class="text-sm text-gray-500">{{ __('app.dashboard.subtitle') }}</p>
        </div>
        <x-button :href="route('invitations.create')">+ {{ __('app.nav.create_invitation') }}</x-button>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-stat-card :label="__('app.dashboard.total_invitations')" :value="$totalInvitations" />
        <x-stat-card :label="__('app.dashboard.published')" :value="$publishedCount" tone="green" />
        <x-stat-card :label="__('app.dashboard.drafts')" :value="$draftCount" tone="gray" />
        <x-stat-card :label="__('app.dashboard.total_views')" :value="number_format($totalViews)" tone="gold" />
    </div>

    <section class="mt-8 rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <h2 class="font-semibold">{{ __('app.dashboard.recent') }}</h2>
            @if ($totalInvitations > 0)
                <a href="{{ route('invitations.index') }}" class="text-sm text-brand-700 hover:underline">{{ __('app.nav.my_invitations') }} →</a>
            @endif
        </div>

        @forelse ($recentInvitations as $invitation)
            <a href="{{ route('invitations.builder', [$invitation, \App\Enums\BuilderStep::Couple]) }}"
                class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 px-5 py-4 last:border-0 hover:bg-gray-50">
                <div class="min-w-0">
                    <p class="truncate font-medium">{{ $invitation->brideDisplayName() }} ❤ {{ $invitation->groomDisplayName() }}</p>
                    <p class="text-xs text-gray-500" dir="ltr">/{{ $invitation->slug }} · {{ $invitation->template->displayName() }}</p>
                </div>
                <div class="flex items-center gap-3 text-xs text-gray-500">
                    <x-status-badge :status="$invitation->status" />
                    <span>{{ __('app.dashboard.updated') }}: {{ $invitation->updated_at->diffForHumans() }}</span>
                </div>
            </a>
        @empty
            <div class="px-5 py-12 text-center">
                <p class="font-display text-lg text-brand-800">{{ __('app.dashboard.empty_title') }}</p>
                <p class="mt-1 text-sm text-gray-500">{{ __('app.dashboard.empty_body') }}</p>
                <x-button :href="route('invitations.create')" class="mt-5">{{ __('builder.new') }}</x-button>
            </div>
        @endforelse
    </section>
</x-layouts.app>
