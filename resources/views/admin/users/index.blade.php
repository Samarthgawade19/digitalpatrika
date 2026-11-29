<x-layouts.admin :title="__('admin.users.title')">
    @include('admin.partials.search', ['route' => route('admin.users.index'), 'statuses' => ['active' => __('admin.common.active'), 'inactive' => __('admin.common.inactive')]])

    <x-admin.table :empty="$users->isEmpty()">
        <x-slot:head>
            <th class="px-4 py-3">{{ __('admin.common.name') }}</th>
            <th class="px-4 py-3">{{ __('admin.common.phone') }}</th>
            <th class="px-4 py-3">{{ __('admin.users.role') }}</th>
            <th class="px-4 py-3">{{ __('admin.users.invitations') }}</th>
            <th class="px-4 py-3">{{ __('admin.users.orders') }}</th>
            <th class="px-4 py-3">{{ __('admin.common.status') }}</th>
            <th class="px-4 py-3">{{ __('admin.users.joined') }}</th>
        </x-slot:head>
        @foreach ($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3"><a href="{{ route('admin.users.show', $user) }}" class="font-medium text-brand-700 hover:underline">{{ $user->name }}</a><br><span class="text-xs text-gray-500">{{ $user->email }}</span></td>
                <td class="px-4 py-3">{{ $user->phone }}</td>
                <td class="px-4 py-3"><x-badge :color="$user->isAdmin() ? 'gold' : 'gray'">{{ $user->role->label() }}</x-badge></td>
                <td class="px-4 py-3">{{ $user->invitations_count }}</td>
                <td class="px-4 py-3">{{ $user->orders_count }}</td>
                <td class="px-4 py-3"><x-badge :color="$user->is_active ? 'green' : 'red'">{{ $user->is_active ? __('admin.common.active') : __('admin.common.inactive') }}</x-badge></td>
                <td class="whitespace-nowrap px-4 py-3 text-gray-500">{{ $user->created_at->format('d-m-Y') }}</td>
            </tr>
        @endforeach
    </x-admin.table>
    <div class="mt-4">{{ $users->links() }}</div>
</x-layouts.admin>
