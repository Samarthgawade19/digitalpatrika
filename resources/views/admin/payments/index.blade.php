<x-layouts.admin :title="__('admin.payments.title')">
    @include('admin.payments.partials.table', ['payments' => $payments, 'showOrder' => true])
    <div class="mt-4">{{ $payments->links() }}</div>
</x-layouts.admin>
