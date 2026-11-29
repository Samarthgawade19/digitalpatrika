<x-layouts.admin :title="$user->name">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <div>
            <h2 class="text-xl font-semibold">{{ $user->name }}</h2>
            <p class="text-sm text-gray-600">{{ $user->email }} · {{ $user->phone ?: '—' }}</p>
            <p class="mt-1 text-xs text-gray-500">{{ __('admin.users.joined') }}: {{ $user->created_at->format('d-m-Y') }} · {{ __('admin.users.last_login') }}: {{ $user->last_login_at?->diffForHumans() ?? '—' }}</p>
        </div>
        <div class="flex items-center gap-3">
            <x-badge :color="$user->is_active ? 'green' : 'red'">{{ $user->is_active ? __('admin.common.active') : __('admin.common.inactive') }}</x-badge>
            @unless ($user->is(auth()->user()))
                <form method="POST" action="{{ route('admin.users.toggle', $user) }}" x-data @submit="if (! confirm(@js(__('admin.common.confirm')))) $event.preventDefault()">
                    @csrf
                    <x-button :variant="$user->is_active ? 'danger' : 'primary'">{{ $user->is_active ? __('admin.common.deactivate') : __('admin.common.activate') }}</x-button>
                </form>
            @endunless
        </div>
    </div>

    <h3 class="mb-2 font-semibold">{{ __('admin.users.invitations') }}</h3>
    <x-admin.table :empty="$user->invitations->isEmpty()">
        <x-slot:head>
            <th class="px-4 py-3">{{ __('admin.invitations.couple') }}</th>
            <th class="px-4 py-3">{{ __('admin.common.template') }}</th>
            <th class="px-4 py-3">{{ __('admin.common.plan') }}</th>
            <th class="px-4 py-3">{{ __('admin.common.status') }}</th>
        </x-slot:head>
        @foreach ($user->invitations as $inv)
            <tr>
                <td class="px-4 py-3"><a href="{{ route('admin.invitations.show', $inv) }}" class="text-brand-700 hover:underline">{{ $inv->brideDisplayName() }} ❤ {{ $inv->groomDisplayName() }}</a><br><span class="text-xs text-gray-500">/{{ $inv->slug }}</span></td>
                <td class="px-4 py-3">{{ $inv->template?->displayName() }}</td>
                <td class="px-4 py-3">{{ $inv->plan?->displayName() ?? '—' }}</td>
                <td class="px-4 py-3"><x-status-badge :status="$inv->status" /></td>
            </tr>
        @endforeach
    </x-admin.table>

    <h3 class="mb-2 mt-8 font-semibold">{{ __('admin.users.orders') }}</h3>
    @include('admin.orders.partials.table', ['orders' => $user->orders, 'showCustomer' => false])
</x-layouts.admin>
