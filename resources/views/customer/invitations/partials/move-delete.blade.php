{{-- Up / down / delete controls. Expects: $moveRoute, $deleteRoute, $first, $last --}}
<div class="flex shrink-0 items-center gap-1">
    <form method="POST" action="{{ $moveRoute }}">
        @csrf
        <input type="hidden" name="direction" value="up">
        <button type="submit" class="rounded-md border border-gray-200 px-2 py-1 text-sm hover:bg-gray-50 disabled:opacity-30" @disabled($first) aria-label="{{ __('content.move_up') }}">↑</button>
    </form>
    <form method="POST" action="{{ $moveRoute }}">
        @csrf
        <input type="hidden" name="direction" value="down">
        <button type="submit" class="rounded-md border border-gray-200 px-2 py-1 text-sm hover:bg-gray-50 disabled:opacity-30" @disabled($last) aria-label="{{ __('content.move_down') }}">↓</button>
    </form>
    <form method="POST" action="{{ $deleteRoute }}" x-data @submit="if (! confirm(@js(__('content.delete_confirm')))) $event.preventDefault()">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-md border border-red-200 px-2 py-1 text-sm text-red-600 hover:bg-red-50" aria-label="{{ __('content.delete') }}">✕</button>
    </form>
</div>
