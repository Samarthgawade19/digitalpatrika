<x-layouts.app :title="__('billing.order').' '.$order->number">
    @php($support = array_filter([\App\Models\Setting::get('support.phone', config('nimantran.support.phone')), \App\Models\Setting::get('support.email', config('nimantran.support.email'))]))
    <div class="mx-auto max-w-lg rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="font-mono">{{ $order->number }}</p>
            <x-badge :color="$order->status->color()">{{ $order->status->label() }}</x-badge>
        </div>
        <h1 class="mt-2 text-xl font-semibold">{{ $order->plan->displayName() }}</h1>
        @if ($order->invitation)
            <p class="text-sm text-gray-500">{{ $order->invitation->brideDisplayName() }} ❤ {{ $order->invitation->groomDisplayName() }} · /{{ $order->invitation->slug }}</p>
        @endif
        <dl class="mt-4 space-y-1 text-sm">
            <div class="flex justify-between"><dt class="text-gray-500">{{ __('billing.subtotal') }}</dt><dd>{{ \App\Support\Money::format($order->subtotal) }}</dd></div>
            @if ($order->discount > 0)<div class="flex justify-between text-green-700"><dt>{{ __('billing.discount') }}</dt><dd>− {{ \App\Support\Money::format($order->discount) }}</dd></div>@endif
            <div class="flex justify-between border-t border-gray-100 pt-1 font-semibold"><dt>{{ __('billing.total') }}</dt><dd>{{ $order->formattedTotal() }}</dd></div>
        </dl>

        @if (in_array($order->status, [\App\Enums\OrderStatus::Pending, \App\Enums\OrderStatus::Failed], true) && auth()->id() === $order->user_id)
            @if ($gatewayConfigured)
                <x-button :href="route('orders.pay', $order)" class="mt-6 w-full">{{ __('billing.pay_now') }}</x-button>
            @elseif ($support)
                <p class="mt-6 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">{{ __('billing.contact') }}: {{ implode(' · ', $support) }}</p>
            @endif
        @endif
        <a href="{{ route('orders.index') }}" class="mt-4 inline-block text-sm text-brand-700 hover:underline">← {{ __('billing.my_orders') }}</a>
    </div>
</x-layouts.app>
