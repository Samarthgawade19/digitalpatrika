<x-admin.table :empty="$payments->isEmpty()">
    <x-slot:head>
        <th class="px-4 py-3">{{ __('admin.payments.provider') }}</th>
        <th class="px-4 py-3">{{ __('admin.payments.provider_payment') }}</th>
        <th class="px-4 py-3">{{ __('admin.common.amount') }}</th>
        <th class="px-4 py-3">{{ __('admin.common.status') }}</th>
        <th class="px-4 py-3">{{ __('admin.orders.method') }}</th>
        <th class="px-4 py-3">{{ __('admin.common.date') }}</th>
    </x-slot:head>
    @foreach ($payments as $payment)
        <tr>
            <td class="px-4 py-3">{{ $payment->provider }}
                @isset($showOrder)<br><a href="{{ route('admin.orders.show', $payment->order_id) }}" class="font-mono text-xs text-brand-700 hover:underline">{{ $payment->order?->number }}</a>@endisset
            </td>
            <td class="px-4 py-3 font-mono text-xs">{{ $payment->provider_payment_id ?? $payment->provider_order_id ?? '—' }}
                @if ($payment->failure_reason)<br><span class="text-red-600">{{ $payment->failure_reason }}</span>@endif
                @if (! empty($payment->payload['reference']))<br><span class="text-gray-500">{{ $payment->payload['reference'] }}</span>@endif
            </td>
            <td class="px-4 py-3">{{ $payment->formattedAmount() }}</td>
            <td class="px-4 py-3"><x-badge :color="$payment->status->color()">{{ $payment->status->label() }}</x-badge></td>
            <td class="px-4 py-3">{{ $payment->method ?? '—' }}</td>
            <td class="whitespace-nowrap px-4 py-3 text-gray-500">{{ $payment->created_at->format('d-m-Y H:i') }}</td>
        </tr>
    @endforeach
</x-admin.table>
