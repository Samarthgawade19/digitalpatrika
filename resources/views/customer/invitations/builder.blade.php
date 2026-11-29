<x-layouts.app :title="$step->label()">
    {{-- Header --}}
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div class="min-w-0">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.invitations.show', $invitation) }}" class="text-xs text-gray-500 hover:text-brand-700">← {{ __('admin.nav.invitations') }} (admin)</a>
            @else
                <a href="{{ route('invitations.index') }}" class="text-xs text-gray-500 hover:text-brand-700">← {{ __('builder.my_invitations') }}</a>
            @endif
            <h1 class="truncate font-display text-xl text-brand-800 sm:text-2xl">
                {{ $invitation->brideDisplayName() }} <span class="text-brand-400">❤</span> {{ $invitation->groomDisplayName() }}
            </h1>
        </div>
        <div class="flex items-center gap-2">
            <x-status-badge :status="$invitation->status" />
            <a href="{{ route('invitations.stats', $invitation) }}" class="text-sm text-brand-700 hover:underline">📊 {{ __('stats.link') }}</a>
            <x-button variant="secondary" :href="route('invitations.preview', $invitation)" target="_blank" rel="noopener" class="px-3 py-2">{{ __('builder.preview') }} ↗</x-button>
        </div>
    </div>

    {{-- Progress --}}
    <div class="mb-6">
        <div class="mb-2 flex items-center justify-between text-sm">
            <span class="font-medium text-gray-700">{{ __('builder.step_of', ['current' => $step->number(), 'total' => \App\Enums\BuilderStep::total()]) }} · {{ $step->label() }}</span>
        </div>
        <div class="h-2 overflow-hidden rounded-full bg-gray-200" role="progressbar" aria-valuemin="1" aria-valuemax="{{ \App\Enums\BuilderStep::total() }}" aria-valuenow="{{ $step->number() }}">
            <div class="h-full rounded-full bg-brand-600 transition-all" style="width: {{ round($step->number() / \App\Enums\BuilderStep::total() * 100) }}%"></div>
        </div>
        <nav class="-mx-4 mt-3 overflow-x-auto px-4" aria-label="{{ __('builder.steps.template') }}">
            <ol class="flex min-w-max gap-1.5 text-xs">
                @foreach ($steps as $s)
                    <li>
                        <a href="{{ route('invitations.builder', [$invitation, $s]) }}"
                            @if ($s === $step) aria-current="step" @endif
                            @class([
                                'inline-flex items-center gap-1 rounded-full border px-3 py-1.5 transition',
                                'border-brand-600 bg-brand-600 text-white' => $s === $step,
                                'border-gray-200 bg-white text-gray-700 hover:border-brand-300' => $s !== $step && $s->isAvailable(),
                                'border-dashed border-gray-200 bg-gray-50 text-gray-400' => ! $s->isAvailable() && $s !== $step,
                            ])>
                            <span>{{ $s->number() }}.</span> {{ $s->label() }}
                            @if ($s->number() < $invitation->builder_step && $s->isAvailable() && $s !== $step)
                                <span aria-hidden="true">✓</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ol>
        </nav>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
        @if ($step->isAvailable())
            @include('customer.invitations.steps.'.$step->value)
        @else
            @include('customer.invitations.steps.coming-soon')
        @endif
    </div>
</x-layouts.app>
