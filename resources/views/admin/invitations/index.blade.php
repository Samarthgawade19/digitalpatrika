<x-layouts.admin :title="__('admin.invitations.title')">
    <div class="mb-4 flex justify-end"><x-button :href="route('admin.invitations.create')">+ {{ __('admin.invitations.create') }}</x-button></div>
    @include('admin.partials.search', [
        'route' => route('admin.invitations.index'),
        'statuses' => collect(\App\Enums\InvitationStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all() + ['expired' => __('builder.publish.expires').' ✕'],
    ])

    <x-admin.table :empty="$invitations->isEmpty()">
        <x-slot:head>
            <th class="px-4 py-3">{{ __('admin.invitations.couple') }}</th>
            <th class="px-4 py-3">{{ __('admin.invitations.owner') }}</th>
            <th class="px-4 py-3">{{ __('admin.common.template') }}</th>
            <th class="px-4 py-3">{{ __('admin.common.plan') }}</th>
            <th class="px-4 py-3">{{ __('admin.common.status') }}</th>
            <th class="px-4 py-3">{{ __('admin.invitations.expires') }}</th>
            <th class="px-4 py-3">{{ __('admin.invitations.views') }}</th>
        </x-slot:head>
        @foreach ($invitations as $inv)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3"><a href="{{ route('admin.invitations.show', $inv) }}" class="font-medium text-brand-700 hover:underline">{{ $inv->brideDisplayName() }} ❤ {{ $inv->groomDisplayName() }}</a><br><span class="text-xs text-gray-500" dir="ltr">/{{ $inv->slug }}</span></td>
                <td class="px-4 py-3">
                    @if ($inv->client_name || $inv->client_phone)
                        {{ $inv->client_name ?: '—' }}<br><span class="text-xs text-gray-500">{{ $inv->client_phone }}</span>
                    @else
                        {{ $inv->user?->name }}<br><span class="text-xs text-gray-500">{{ $inv->user?->email }}</span>
                    @endif
                </td>
                <td class="px-4 py-3">{{ $inv->template?->displayName() }}</td>
                <td class="px-4 py-3">{{ $inv->plan?->displayName() ?? '—' }}</td>
                <td class="px-4 py-3"><x-status-badge :status="$inv->status" />@if ($inv->isExpired()) <x-badge color="red">⌛</x-badge>@endif</td>
                <td class="whitespace-nowrap px-4 py-3 text-gray-500">{{ $inv->expires_at?->format('d-m-Y') ?? '—' }}</td>
                <td class="px-4 py-3">{{ number_format($inv->views_count) }}</td>
            </tr>
        @endforeach
    </x-admin.table>
    <div class="mt-4">{{ $invitations->links() }}</div>
</x-layouts.admin>
