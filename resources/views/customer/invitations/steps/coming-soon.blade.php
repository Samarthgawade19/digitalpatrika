<div class="py-10 text-center">
    <span class="inline-block rounded-full bg-gold-100 px-3 py-1 text-xs font-semibold text-gold-700">{{ __('builder.coming_soon') }}</span>
    <h2 class="mt-3 font-display text-xl text-brand-800">{{ $step->label() }}</h2>
    <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">{{ __('builder.coming_soon_body') }}</p>
    <div class="mt-6 flex justify-center gap-3">
        @if ($prev = $step->previous())
            <x-button variant="secondary" :href="route('invitations.builder', [$invitation, $prev])">← {{ __('builder.previous') }}</x-button>
        @endif
        @if ($next = $step->next())
            <x-button :href="route('invitations.builder', [$invitation, $next])">{{ __('builder.skip') }} →</x-button>
        @endif
    </div>
</div>
