{{-- Previous / next links for steps without a single autosave form. Expects $step, $invitation --}}
<div class="flex items-center justify-between border-t border-gray-100 pt-5">
    @if ($prev = $step->previous())
        <a href="{{ route('invitations.builder', [$invitation, $prev]) }}" class="text-sm text-gray-600 hover:text-brand-700">← {{ __('builder.previous') }}</a>
    @else
        <span></span>
    @endif
    @if ($next = $step->nextAvailable())
        <x-button :href="route('invitations.builder', [$invitation, $next])">{{ __('builder.skip') }} →</x-button>
    @endif
</div>
