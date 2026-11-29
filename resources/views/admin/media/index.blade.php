<x-layouts.admin :title="__('admin.media.title')">
    <p class="mb-4 text-sm text-gray-600">{{ __('admin.media.intro') }}</p>

    <form method="POST" action="{{ route('admin.music.store') }}" enctype="multipart/form-data" class="mb-6 grid gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:grid-cols-2">
        @csrf
        <div class="sm:col-span-2">
            <label for="music" class="mb-1 block text-sm font-medium text-gray-700">{{ __('admin.media.upload') }} (MP3)</label>
            <input id="music" type="file" name="music" accept="audio/mpeg,.mp3" required class="block w-full text-sm">
            @error('music')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <x-input name="title" :label="__('admin.media.title_field')" required maxlength="150" />
        <x-input name="title_mr" :label="__('admin.media.title_mr')" maxlength="150" lang="mr" />
        <x-input name="artist" :label="__('admin.media.artist')" maxlength="150" />
        <div class="flex items-end"><x-button>{{ __('admin.media.upload') }}</x-button></div>
    </form>

    <x-admin.table :empty="$tracks->isEmpty()">
        <x-slot:head>
            <th class="px-4 py-3">{{ __('admin.common.name') }}</th>
            <th class="px-4 py-3"></th>
            <th class="px-4 py-3">{{ __('admin.templates.usage') }}</th>
            <th class="px-4 py-3">{{ __('admin.common.status') }}</th>
            <th class="px-4 py-3"></th>
        </x-slot:head>
        @foreach ($tracks as $track)
            <tr>
                <td class="px-4 py-3"><span class="font-medium">{{ $track->title_mr ?: $track->title }}</span><br><span class="text-xs text-gray-500">{{ $track->title }} {{ $track->artist ? '· '.$track->artist : '' }}</span></td>
                <td class="px-4 py-3"><audio controls preload="none" src="{{ $track->mediaFile?->url() }}" class="h-8 w-56"></audio></td>
                <td class="px-4 py-3">{{ __('admin.media.used_by', ['count' => $usage[$track->id] ?? 0]) }}</td>
                <td class="px-4 py-3">
                    <form method="POST" action="{{ route('admin.music.toggle', $track) }}">@csrf
                        <button><x-badge :color="$track->is_active ? 'green' : 'gray'">{{ $track->is_active ? __('admin.common.active') : __('admin.common.inactive') }}</x-badge></button>
                    </form>
                </td>
                <td class="px-4 py-3 text-right">
                    <form method="POST" action="{{ route('admin.music.destroy', $track) }}" x-data @submit="if (! confirm(@js(__('admin.common.confirm')))) $event.preventDefault()">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">{{ __('admin.common.delete') }}</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </x-admin.table>
</x-layouts.admin>
