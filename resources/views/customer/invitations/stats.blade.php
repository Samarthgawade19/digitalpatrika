<x-layouts.app :title="__('stats.title')">
    @php($max = max(1, $stats['series']->max('views')))
    <a href="{{ route('invitations.builder', [$invitation, \App\Enums\BuilderStep::Publish]) }}" class="text-xs text-gray-500 hover:text-brand-700">← {{ $invitation->brideDisplayName() }} ❤ {{ $invitation->groomDisplayName() }}</a>
    <h1 class="mb-6 text-2xl font-semibold text-gray-900">{{ __('stats.title') }}</h1>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-stat-card :label="__('stats.total_views')" :value="number_format($stats['total_views'])" />
        <x-stat-card :label="__('stats.unique_visitors')" :value="number_format($stats['unique_visitors'])" tone="gold" />
        <x-stat-card :label="__('stats.today')" :value="number_format($stats['today'])" tone="green" />
        <x-stat-card :label="__('stats.shares')" :value="number_format($stats['total_shares'])" tone="gray" />
    </div>

    <section class="mt-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <h2 class="mb-4 font-semibold">{{ __('stats.last_30_days') }}</h2>
        <div class="flex h-40 items-end gap-1" role="img" aria-label="{{ __('stats.last_30_days') }}">
            @foreach ($stats['series'] as $point)
                <div class="group relative flex-1">
                    <div class="w-full rounded-t bg-brand-500/80 hover:bg-brand-600" style="height: {{ max(2, round($point['views'] / $max * 150)) }}px"></div>
                    <span class="pointer-events-none absolute bottom-full left-1/2 mb-1 hidden -translate-x-1/2 whitespace-nowrap rounded bg-gray-900 px-2 py-1 text-xs text-white group-hover:block">
                        {{ \Illuminate\Support\Carbon::parse($point['day'])->format('d M') }}: {{ $point['views'] }} / {{ $point['visitors'] }}
                    </span>
                </div>
            @endforeach
        </div>
        <div class="mt-1 flex justify-between text-xs text-gray-400">
            <span>{{ \Illuminate\Support\Carbon::parse($stats['series']->first()['day'])->format('d M') }}</span>
            <span>{{ \Illuminate\Support\Carbon::parse($stats['series']->last()['day'])->format('d M') }}</span>
        </div>
        <p class="mt-2 text-xs text-gray-500">{{ __('stats.privacy_note') }}</p>
    </section>

    <div class="mt-6 grid gap-6 md:grid-cols-3">
        @foreach (['devices' => $stats['devices'], 'shares_by_channel' => $stats['shares'], 'referrers' => $stats['referrers']] as $title => $rows)
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="mb-3 font-semibold">{{ __('stats.'.$title) }}</h2>
                @forelse ($rows as $label => $count)
                    <div class="flex justify-between border-b border-gray-100 py-1.5 text-sm last:border-0">
                        <span>{{ __('stats.labels.'.$label) !== 'stats.labels.'.$label ? __('stats.labels.'.$label) : $label }}</span>
                        <span class="font-semibold">{{ $count }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">{{ __('stats.none') }}</p>
                @endforelse
            </section>
        @endforeach
    </div>
</x-layouts.app>
