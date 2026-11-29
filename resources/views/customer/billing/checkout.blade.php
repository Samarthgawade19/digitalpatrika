<x-layouts.app :title="__('billing.checkout_title')">
    <div class="mx-auto max-w-md rounded-2xl border border-gray-200 bg-white p-6 text-center shadow-sm">
        <p class="text-sm text-gray-500">{{ __('billing.order') }} <span class="font-mono">{{ $order->number }}</span></p>
        <h1 class="mt-1 text-xl font-semibold">{{ $order->plan->displayName() }}</h1>
        <dl class="mx-auto mt-4 max-w-xs space-y-1 text-sm">
            <div class="flex justify-between"><dt class="text-gray-500">{{ __('billing.subtotal') }}</dt><dd>{{ \App\Support\Money::format($order->subtotal) }}</dd></div>
            @if ($order->discount > 0)
                <div class="flex justify-between text-green-700"><dt>{{ __('billing.discount') }}</dt><dd>− {{ \App\Support\Money::format($order->discount) }}</dd></div>
            @endif
            <div class="flex justify-between border-t border-gray-100 pt-1 text-base font-semibold"><dt>{{ __('billing.total') }}</dt><dd>{{ $order->formattedTotal() }}</dd></div>
        </dl>

        @php($rzpOptions = [
            'key' => $checkout->checkout['key'],
            'order_id' => $checkout->providerOrderId,
            'amount' => $checkout->amount,
            'currency' => $checkout->currency,
            'name' => __('app.brand'),
            'description' => $order->plan->displayName().' · '.$order->number,
            'prefill' => ['name' => $order->user->name, 'email' => $order->user->email, 'contact' => (string) $order->user->phone],
            'theme' => ['color' => '#8c2530'],
        ])
        <button type="button" id="pay-button" class="mt-6 w-full rounded-lg bg-brand-700 px-4 py-3 font-semibold text-white hover:bg-brand-800"
            data-options="{{ json_encode($rzpOptions, JSON_UNESCAPED_UNICODE) }}"
            data-messages="{{ json_encode(['network' => __('builder.network_error'), 'cancelled' => __('billing.cancelled'), 'retry' => __('billing.retry')], JSON_UNESCAPED_UNICODE) }}">
            {{ __('billing.pay', ['amount' => $order->formattedTotal()]) }}
        </button>
        <p class="mt-3 text-xs text-gray-500">🔒 {{ __('billing.secure') }}</p>
        <p id="pay-message" class="mt-3 text-sm text-red-600" role="alert" hidden></p>

        {{-- The browser only relays Razorpay's ids + signature; the server verifies them with Razorpay. --}}
        <form id="verify-form" method="POST" action="{{ route('orders.verify', $order) }}" hidden>
            @csrf
            <input type="hidden" name="razorpay_order_id">
            <input type="hidden" name="razorpay_payment_id">
            <input type="hidden" name="razorpay_signature">
        </form>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
    @vite('resources/js/checkout.js')
</x-layouts.app>
