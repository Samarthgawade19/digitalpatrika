{{-- Search + status filter bar. Expects: $route, optional $statuses (value => label), $q --}}
<form method="GET" action="{{ $route }}" class="mb-4 flex flex-wrap items-end gap-2">
    <input type="search" name="q" value="{{ $q ?? request('q') }}" placeholder="{{ __('admin.common.search_placeholder') }}"
        class="min-w-0 flex-1 rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:max-w-xs" aria-label="{{ __('admin.common.search') }}">
    @isset($statuses)
        <select name="status" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" aria-label="{{ __('admin.common.status') }}">
            <option value="">{{ __('admin.common.all') }}</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    @endisset
    <x-button class="py-2">{{ __('admin.common.search') }}</x-button>
    @if (request()->hasAny(['q', 'status']))
        <a href="{{ $route }}" class="text-sm text-gray-500 hover:text-brand-700">{{ __('admin.common.reset') }}</a>
    @endif
</form>
