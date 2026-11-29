<x-layouts.admin :title="__('admin.coupons.title')">
    <div class="mb-4 flex justify-end"><x-button :href="route('admin.coupons.create')">+ {{ __('admin.common.create') }}</x-button></div>
    <x-admin.table :empty="$coupons->isEmpty()">
        <x-slot:head>
            <th class="px-4 py-3">{{ __('admin.coupons.code') }}</th>
            <th class="px-4 py-3">{{ __('admin.coupons.value') }}</th>
            <th class="px-4 py-3">{{ __('admin.coupons.plan') }}</th>
            <th class="px-4 py-3">{{ __('admin.coupons.used') }}</th>
            <th class="px-4 py-3">{{ __('admin.coupons.ends_at') }}</th>
            <th class="px-4 py-3">{{ __('admin.common.status') }}</th>
            <th class="px-4 py-3"></th>
        </x-slot:head>
        @foreach ($coupons as $coupon)
            <tr>
                <td class="px-4 py-3 font-mono font-semibold">{{ $coupon->code }}<br><span class="font-sans text-xs font-normal text-gray-500">{{ $coupon->description }}</span></td>
                <td class="px-4 py-3">{{ $coupon->type === \App\Enums\CouponType::Percent ? $coupon->value.'%' : \App\Support\Money::format($coupon->value) }}</td>
                <td class="px-4 py-3">{{ $coupon->plan?->name ?? __('admin.coupons.any_plan') }}</td>
                <td class="px-4 py-3">{{ $coupon->times_redeemed }}{{ $coupon->max_redemptions ? ' / '.$coupon->max_redemptions : '' }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-gray-500">{{ $coupon->ends_at?->format('d-m-Y') ?? '—' }}</td>
                <td class="px-4 py-3"><x-badge :color="$coupon->is_active ? 'green' : 'gray'">{{ $coupon->is_active ? __('admin.common.active') : __('admin.common.inactive') }}</x-badge></td>
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="text-brand-700 hover:underline">{{ __('admin.common.edit') }}</a>
                    <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" class="ml-2 inline" x-data @submit="if (! confirm(@js(__('admin.common.confirm')))) $event.preventDefault()">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">{{ __('admin.common.delete') }}</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </x-admin.table>
    <div class="mt-4">{{ $coupons->links() }}</div>
</x-layouts.admin>
