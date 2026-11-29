<x-layouts.admin :title="__('app.admin.title')">
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-stat-card :label="__('app.admin.total_users')" :value="number_format($stats['total_users'])" />
        <x-stat-card :label="__('app.admin.total_invitations')" :value="number_format($stats['total_invitations'])" tone="gray" />
        <x-stat-card :label="__('app.admin.published_invitations')" :value="number_format($stats['published_invitations'])" tone="green" />
        <x-stat-card :label="__('app.admin.draft_invitations')" :value="number_format($stats['draft_invitations'])" tone="gray" />
        <x-stat-card :label="__('app.admin.active_plans')" :value="number_format($stats['active_paid_invitations'])" tone="gold" />
        @if (\App\Support\Features::onlinePayments())
            <x-stat-card :label="__('app.admin.orders')" :value="number_format($stats['total_orders'])" tone="gray" />
            <x-stat-card :label="__('app.admin.paid_orders')" :value="number_format($stats['paid_orders'])" tone="green" />
            <x-stat-card :label="__('app.admin.revenue')" :value="\App\Support\Money::format($stats['revenue'])" tone="gold" />
        @endif
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <h2 class="border-b border-gray-100 px-5 py-4 font-semibold">{{ __('app.admin.recent_registrations') }}</h2>
            @forelse ($recentUsers as $u)
                <div class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-3 text-sm last:border-0">
                    <div class="min-w-0">
                        <p class="truncate font-medium">{{ $u->name }}</p>
                        <p class="truncate text-xs text-gray-500">{{ $u->email }}{{ $u->phone ? ' · '.$u->phone : '' }}</p>
                    </div>
                    <span class="shrink-0 text-xs text-gray-500">{{ $u->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="px-5 py-8 text-center text-sm text-gray-500">{{ __('app.admin.no_records') }}</p>
            @endforelse
        </section>

        <section class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <h2 class="border-b border-gray-100 px-5 py-4 font-semibold">{{ __('app.admin.recent_invitations') }}</h2>
            @forelse ($recentInvitations as $invitation)
                <div class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-3 text-sm last:border-0">
                    <div class="min-w-0">
                        <p class="truncate font-medium">{{ $invitation->brideDisplayName() }} ❤ {{ $invitation->groomDisplayName() }}</p>
                        <p class="truncate text-xs text-gray-500">/{{ $invitation->slug }} · {{ $invitation->user?->name }}</p>
                    </div>
                    <x-status-badge :status="$invitation->status" />
                </div>
            @empty
                <p class="px-5 py-8 text-center text-sm text-gray-500">{{ __('app.admin.no_records') }}</p>
            @endforelse
        </section>
    </div>
</x-layouts.admin>
