<x-layouts.admin :title="__('admin.plans.title')">
    <div class="mb-4 flex justify-end"><x-button :href="route('admin.plans.create')">+ {{ __('admin.common.create') }}</x-button></div>
    <x-admin.table :empty="$plans->isEmpty()">
        <x-slot:head>
            <th class="px-4 py-3">{{ __('admin.common.name') }}</th>
            <th class="px-4 py-3">{{ __('admin.plans.price') }}</th>
            <th class="px-4 py-3">{{ __('admin.plans.validity_days') }}</th>
            <th class="px-4 py-3">{{ __('admin.plans.max_gallery_images') }} / {{ __('admin.plans.max_events') }}</th>
            <th class="px-4 py-3">🎵 / 🎬 / 🎞️</th>
            <th class="px-4 py-3">{{ __('admin.users.invitations') }}</th>
            <th class="px-4 py-3">{{ __('admin.common.status') }}</th>
            <th class="px-4 py-3"></th>
        </x-slot:head>
        @foreach ($plans as $plan)
            <tr @class(['opacity-50' => $plan->trashed()])>
                <td class="px-4 py-3"><span class="font-medium">{{ $plan->name }}</span> <span class="text-gray-500">{{ $plan->name_mr }}</span><br><span class="font-mono text-xs text-gray-400">{{ $plan->code }}</span> @if ($plan->is_featured)<x-badge color="gold">★</x-badge>@endif</td>
                <td class="px-4 py-3 font-medium">{{ $plan->formattedPrice() }}</td>
                <td class="px-4 py-3">{{ $plan->validity_days ?? '∞' }}</td>
                <td class="px-4 py-3">{{ $plan->max_gallery_images }} / {{ $plan->max_events }}</td>
                <td class="px-4 py-3">{{ $plan->allows_music ? '✓' : '—' }} / {{ $plan->allows_video ? '✓' : '—' }} / {{ $plan->allows_background_video ? '✓' : '—' }}</td>
                <td class="px-4 py-3">{{ $plan->invitations_count }} ({{ $plan->orders_count }})</td>
                <td class="px-4 py-3"><x-badge :color="$plan->is_active && ! $plan->trashed() ? 'green' : 'gray'">{{ $plan->is_active && ! $plan->trashed() ? __('admin.common.active') : __('admin.common.inactive') }}</x-badge></td>
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    @unless ($plan->trashed())
                        <a href="{{ route('admin.plans.edit', $plan) }}" class="text-brand-700 hover:underline">{{ __('admin.common.edit') }}</a>
                        <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" class="ml-2 inline" x-data @submit="if (! confirm(@js(__('admin.common.confirm')))) $event.preventDefault()">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">{{ __('admin.common.delete') }}</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @endforeach
    </x-admin.table>
</x-layouts.admin>
