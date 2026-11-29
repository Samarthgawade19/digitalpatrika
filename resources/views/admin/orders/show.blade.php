<x-layouts.admin :title="__('admin.orders.number').' '.$order->number">
    <div class="grid gap-6 lg:grid-cols-3">
        <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="font-mono text-lg">{{ $order->number }}</h2>
                <x-badge :color="$order->status->color()">{{ $order->status->label() }}</x-badge>
            </div>
            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-gray-500">{{ __('admin.common.customer') }}</dt><dd><a href="{{ route('admin.users.show', $order->user) }}" class="text-brand-700 hover:underline">{{ $order->user->name }}</a> · {{ $order->user->email }}</dd></div>
                <div><dt class="text-gray-500">{{ __('admin.common.invitation') }}</dt><dd>@if ($order->invitation)<a href="{{ route('admin.invitations.show', $order->invitation) }}" class="text-brand-700 hover:underline">/{{ $order->invitation->slug }}</a>@else — @endif</dd></div>
                <div><dt class="text-gray-500">{{ __('admin.common.plan') }}</dt><dd>{{ $order->plan->name }}</dd></div>
                <div><dt class="text-gray-500">{{ __('admin.orders.coupon') }}</dt><dd>{{ $order->coupon?->code ?? '—' }}</dd></div>
                <div><dt class="text-gray-500">{{ __('admin.orders.subtotal') }}</dt><dd>{{ \App\Support\Money::format($order->subtotal) }}</dd></div>
                <div><dt class="text-gray-500">{{ __('admin.orders.discount') }}</dt><dd>{{ \App\Support\Money::format($order->discount) }}</dd></div>
                <div><dt class="text-gray-500">{{ __('admin.common.total') }}</dt><dd class="text-lg font-semibold">{{ $order->formattedTotal() }}</dd></div>
                <div><dt class="text-gray-500">{{ __('admin.orders.paid_at') }}</dt><dd>{{ $order->paid_at?->format('d-m-Y H:i') ?? '—' }}</dd></div>
            </dl>
        </section>

        @if (in_array($order->status, [\App\Enums\OrderStatus::Pending, \App\Enums\OrderStatus::Failed], true))
            <div class="space-y-6">
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h3 class="mb-3 font-semibold">{{ __('admin.orders.mark_paid') }}</h3>
                    <form method="POST" action="{{ route('admin.orders.mark-paid', $order) }}" class="space-y-3" x-data @submit="if (! confirm(@js(__('admin.common.confirm')))) $event.preventDefault()">
                        @csrf
                        <x-input name="reference" :label="__('admin.orders.reference')" required maxlength="100" />
                        <select name="method" class="block w-full rounded-lg border-gray-300 text-sm" aria-label="{{ __('admin.orders.method') }}">
                            @foreach (['upi' => 'UPI', 'cash' => 'Cash', 'bank_transfer' => 'Bank transfer', 'other' => 'Other'] as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-button class="w-full">{{ __('admin.orders.mark_paid') }}</x-button>
                    </form>
                </section>
                <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" x-data @submit="if (! confirm(@js(__('admin.common.confirm')))) $event.preventDefault()">
                    @csrf
                    <x-button variant="secondary" class="w-full">{{ __('admin.orders.cancel') }}</x-button>
                </form>
            </div>
        @endif
    </div>

    <h3 class="mb-2 mt-8 font-semibold">{{ __('admin.orders.payments') }}</h3>
    @include('admin.payments.partials.table', ['payments' => $order->payments])
</x-layouts.admin>
