<x-layouts.app :title="__('billing.my_orders')">
    <h1 class="mb-6 text-2xl font-semibold text-gray-900">{{ __('billing.my_orders') }}</h1>
    @if ($orders->isEmpty())
        <p class="rounded-xl border border-dashed border-gray-300 bg-white p-8 text-center text-sm text-gray-500">{{ __('billing.no_orders') }}</p>
    @else
        <div class="divide-y divide-gray-100 rounded-xl border border-gray-200 bg-white shadow-sm">
            @foreach ($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="flex flex-wrap items-center justify-between gap-2 px-5 py-4 hover:bg-gray-50">
                    <div>
                        <p class="font-mono text-sm">{{ $order->number }}</p>
                        <p class="text-xs text-gray-500">{{ $order->plan?->displayName() }} · {{ $order->invitation ? '/'.$order->invitation->slug : '' }} · {{ $order->created_at->format('d-m-Y') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-semibold">{{ $order->formattedTotal() }}</span>
                        <x-badge :color="$order->status->color()">{{ $order->status->label() }}</x-badge>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-4">{{ $orders->links() }}</div>
    @endif
</x-layouts.app>
