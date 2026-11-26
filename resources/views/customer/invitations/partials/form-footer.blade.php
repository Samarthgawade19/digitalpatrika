{{-- Shared footer for autosave forms. Expects: $step --}}
<div class="mt-6 flex flex-wrap items-center gap-3 border-t border-gray-100 pt-5">
    @if ($prev = $step->previous())
        <a href="{{ route('invitations.builder', [$invitation, $prev]) }}" class="text-sm text-gray-600 hover:text-brand-700">← {{ __('builder.previous') }}</a>
    @endif

    <p class="text-sm" role="status" aria-live="polite"
        :class="{ 'text-gray-500': state === 'saving', 'text-green-700': state === 'saved', 'text-red-600': state === 'error' }"
        x-text="message"></p>

    <div class="ml-auto flex gap-2">
        <x-button variant="secondary">{{ __('builder.save') }}</x-button>
        @if ($step->nextAvailable())
            <x-button name="next" value="1">{{ __('builder.save_next') }} →</x-button>
        @endif
    </div>
</div>
