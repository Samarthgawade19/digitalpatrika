<x-layouts.app :title="__('app.nav.dashboard')">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">{{ __('app.dashboard.welcome', ['name' => auth()->user()->name]) }}</h1>
        <p class="text-sm text-gray-500">{{ __('app.dashboard.subtitle') }}</p>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-stat-card :label="__('app.dashboard.total_invitations')" :value="$totalInvitations" />
        <x-stat-card :label="__('app.dashboard.published')" :value="$publishedCount" tone="green" />
        <x-stat-card :label="__('app.dashboard.drafts')" :value="$draftCount" tone="gray" />
        <x-stat-card :label="__('app.dashboard.total_views')" :value="number_format($totalViews)" tone="gold" />
    </div>

    <section class="mt-8 rounded-xl border border-gray-200 bg-white shadow-sm">
        <h2 class="border-b border-gray-100 px-5 py-4 font-semibold">{{ __('app.dashboard.recent') }}</h2>

        @forelse ($recentInvitations as $invitation)
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 px-5 py-4 last:border-0">
                <div class="min-w-0">
                    <p class="truncate font-medium">{{ $invitation->brideDisplayName() }} ❤ {{ $invitation->groomDisplayName() }}</p>
                    <p class="text-xs text-gray-500">/{{ $invitation->slug }} · {{ $invitation->template->displayName() }}</p>
                </div>
                <div class="flex items-center gap-3 text-xs text-gray-500">
                    <x-status-badge :status="$invitation->status" />
                    <span>{{ __('app.dashboard.updated') }}: {{ $invitation->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        @empty
            <div class="px-5 py-12 text-center">
                <p class="font-display text-lg text-brand-800">{{ __('app.dashboard.empty_title') }}</p>
                <p class="mt-1 text-sm text-gray-500">{{ __('app.dashboard.empty_body') }}</p>
                {{-- Phase 2 adds the invitation builder; no fake "create" button until it exists. --}}
                <p class="mt-4 inline-block rounded-lg bg-gold-50 px-3 py-2 text-xs text-gold-700">{{ __('app.dashboard.coming_next') }}</p>
            </div>
        @endforelse
    </section>
</x-layouts.app>
