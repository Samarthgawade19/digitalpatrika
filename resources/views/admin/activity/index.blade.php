<x-layouts.admin :title="__('admin.activity.title')">
    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <select name="action" class="rounded-lg border-gray-300 text-sm" aria-label="{{ __('admin.activity.action') }}">
            <option value="">{{ __('admin.common.all') }}</option>
            @foreach ($actions as $prefix)
                <option value="{{ $prefix }}" @selected(request('action') === $prefix)>{{ $prefix }}.*</option>
            @endforeach
        </select>
        <x-button class="py-2">{{ __('admin.common.filter') }}</x-button>
    </form>

    <x-admin.table :empty="$logs->isEmpty()">
        <x-slot:head>
            <th class="px-4 py-3">{{ __('admin.common.date') }}</th>
            <th class="px-4 py-3">{{ __('admin.activity.action') }}</th>
            <th class="px-4 py-3">{{ __('admin.activity.actor') }}</th>
            <th class="px-4 py-3">{{ __('admin.activity.subject') }}</th>
            <th class="px-4 py-3">{{ __('admin.activity.details') }}</th>
            <th class="px-4 py-3">{{ __('admin.activity.ip') }}</th>
        </x-slot:head>
        @foreach ($logs as $log)
            <tr class="align-top">
                <td class="whitespace-nowrap px-4 py-2 text-xs text-gray-500">{{ $log->created_at->format('d-m-Y H:i:s') }}</td>
                <td class="px-4 py-2 font-mono text-xs">{{ $log->action }}</td>
                <td class="px-4 py-2 text-xs">{{ $log->user?->name ?? __('admin.activity.system') }}</td>
                <td class="px-4 py-2 font-mono text-xs">{{ $log->subject_type ? class_basename($log->subject_type).'#'.$log->subject_id : '—' }}</td>
                <td class="max-w-xs break-words px-4 py-2 font-mono text-xs text-gray-600">{{ $log->properties ? json_encode($log->properties, JSON_UNESCAPED_UNICODE) : '' }}</td>
                <td class="px-4 py-2 font-mono text-xs text-gray-500">{{ $log->ip_address }}</td>
            </tr>
        @endforeach
    </x-admin.table>
    <div class="mt-4">{{ $logs->links() }}</div>
</x-layouts.admin>
