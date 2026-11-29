{{-- Expects $orders, $showCustomer (bool) --}}
<x-admin.table :empty="$orders->isEmpty()">
    <x-slot:head>
        <th class="px-4 py-3">{{ __('admin.orders.number') }}</th>
        @if ($showCustomer)<th class="px-4 py-3">{{ __('admin.common.customer') }}</th>@endif
        <th class="px-4 py-3">{{ __('admin.common.plan') }}</th>
        <th class="px-4 py-3">{{ __('admin.common.total') }}</th>
        <th class="px-4 py-3">{{ __('admin.common.status') }}</th>
        <th class="px-4 py-3">{{ __('admin.common.date') }}</th>
    </x-slot:head>
    @foreach ($orders as $order)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3"><a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-brand-700 hover:underline">{{ $order->number }}</a></td>
            @if ($showCustomer)<td class="px-4 py-3">{{ $order->user?->name }}<br><span class="text-xs text-gray-500">{{ $order->user?->email }}</span></td>@endif
            <td class="px-4 py-3">{{ $order->plan?->name }}</td>
            <td class="px-4 py-3 font-medium">{{ $order->formattedTotal() }}</td>
            <td class="px-4 py-3"><x-badge :color="$order->status->color()">{{ $order->status->label() }}</x-badge></td>
            <td class="whitespace-nowrap px-4 py-3 text-gray-500">{{ $order->created_at->format('d-m-Y H:i') }}</td>
        </tr>
    @endforeach
</x-admin.table>
