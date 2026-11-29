<x-layouts.admin :title="__('admin.reports.title')">
    @php($maxRevenue = max(1, (int) $revenue->max('revenue')))
    @php($maxCreated = max(1, (int) $created->max()))
    <div class="grid gap-6 xl:grid-cols-2">
        <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-semibold">{{ __('admin.reports.revenue_by_month') }}</h2>
            <table class="w-full text-sm">
                <thead class="text-left text-xs text-gray-500"><tr><th class="py-1">{{ __('admin.reports.month') }}</th><th class="py-1">{{ __('admin.reports.orders') }}</th><th class="py-1">{{ __('admin.reports.revenue') }}</th><th class="w-1/2"></th></tr></thead>
                <tbody>
                    @foreach ($months as $month)
                        @php($row = $revenue->get($month))
                        <tr>
                            <td class="py-1 font-mono text-xs">{{ $month }}</td>
                            <td class="py-1">{{ $row->orders ?? 0 }}</td>
                            <td class="py-1 whitespace-nowrap">{{ \App\Support\Money::format((int) ($row->revenue ?? 0)) }}</td>
                            <td class="py-1"><div class="h-3 rounded bg-brand-500" style="width: {{ round(((int) ($row->revenue ?? 0)) / $maxRevenue * 100) }}%" aria-hidden="true"></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-semibold">{{ __('admin.reports.invitations_by_month') }}</h2>
            <table class="w-full text-sm">
                <thead class="text-left text-xs text-gray-500"><tr><th class="py-1">{{ __('admin.reports.month') }}</th><th class="py-1">{{ __('admin.reports.count') }}</th><th class="w-2/3"></th></tr></thead>
                <tbody>
                    @foreach ($months as $month)
                        <tr>
                            <td class="py-1 font-mono text-xs">{{ $month }}</td>
                            <td class="py-1">{{ $created[$month] ?? 0 }}</td>
                            <td class="py-1"><div class="h-3 rounded bg-gold-500" style="width: {{ round(($created[$month] ?? 0) / $maxCreated * 100) }}%" aria-hidden="true"></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        @foreach (['template_usage' => $templateUsage, 'plan_mix' => $planMix] as $title => $rows)
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-semibold">{{ __('admin.reports.'.$title) }}</h2>
                @forelse ($rows as $row)
                    <div class="flex justify-between border-b border-gray-100 py-2 text-sm last:border-0"><span>{{ $row->name }}</span><span class="font-semibold">{{ $row->c }}</span></div>
                @empty
                    <p class="text-sm text-gray-500">{{ __('admin.common.none') }}</p>
                @endforelse
            </section>
        @endforeach
    </div>
</x-layouts.admin>
