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

        <button type="button" id="pay-button" class="mt-6 w-full rounded-lg bg-brand-700 px-4 py-3 font-semibold text-white hover:bg-brand-800">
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
    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            const message = document.getElementById('pay-message');
            if (typeof Razorpay === 'undefined') { message.hidden = false; message.textContent = @js(__('builder.network_error')); return; }
            const form = document.getElementById('verify-form');
            const rzp = new Razorpay({
                key: @js($checkout->checkout['key']),
                order_id: @js($checkout->providerOrderId),
                amount: @js($checkout->amount),
                currency: @js($checkout->currency),
                name: @js(__('app.brand')),
                description: @js($order->plan->displayName().' · '.$order->number),
                prefill: { name: @js($order->user->name), email: @js($order->user->email), contact: @js((string) $order->user->phone) },
                theme: { color: '#8c2530' },
                handler: function (response) {
                    form.razorpay_order_id.value = response.razorpay_order_id;
                    form.razorpay_payment_id.value = response.razorpay_payment_id;
                    form.razorpay_signature.value = response.razorpay_signature;
                    form.submit();
                },
                modal: { ondismiss: function () { message.hidden = false; message.textContent = @js(__('billing.cancelled')); } },
            });
            rzp.on('payment.failed', function (r) { message.hidden = false; message.textContent = r.error && r.error.description ? r.error.description : @js(__('billing.retry')); });
            rzp.open();
        });
    </script>
</x-layouts.app>
