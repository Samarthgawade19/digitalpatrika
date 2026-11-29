<x-layouts.admin :title="__('admin.orders.title')">
    @include('admin.partials.search', [
        'route' => route('admin.orders.index'),
        'statuses' => collect(\App\Enums\OrderStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all(),
    ])
    @include('admin.orders.partials.table', ['orders' => $orders, 'showCustomer' => true])
    <div class="mt-4">{{ $orders->links() }}</div>
</x-layouts.admin>
