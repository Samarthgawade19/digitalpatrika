<x-layouts.app :title="__('billing.title')">
    <a href="{{ route('invitations.builder', [$invitation, \App\Enums\BuilderStep::Publish]) }}" class="text-xs text-gray-500 hover:text-brand-700">← {{ $invitation->brideDisplayName() }} ❤ {{ $invitation->groomDisplayName() }}</a>
    <h1 class="text-2xl font-semibold text-gray-900">{{ __('billing.title') }}</h1>
    <p class="mb-6 text-sm text-gray-500">{{ __('billing.subtitle') }} {{ __('billing.current') }}: <strong>{{ $invitation->plan?->displayName() ?? '—' }}</strong></p>

    <div class="grid gap-4 md:grid-cols-3">
        @foreach ($plans as $plan)
            @php($isCurrent = $invitation->plan_id === $plan->id)
            <section @class(['flex flex-col rounded-2xl border bg-white p-5 shadow-sm', 'border-gold-500 ring-2 ring-gold-300' => $plan->is_featured, 'border-gray-200' => ! $plan->is_featured])
                x-data="{ coupon: '', quote: null, error: '', busy: false,
                    async apply() {
                        this.busy = true; this.error = ''; this.quote = null;
                        const res = await fetch(@js(route('invitations.quote', $invitation)), { method: 'POST', credentials: 'same-origin',
                            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                            body: JSON.stringify({ plan_id: {{ $plan->id }}, coupon: this.coupon }) });
                        const data = await res.json().catch(() => ({}));
                        if (res.ok) this.quote = data; else this.error = data.errors ? Object.values(data.errors)[0][0] : @js(__('builder.network_error'));
                        this.busy = false;
                    } }">
                <h2 class="text-lg font-semibold">{{ $plan->displayName() }}</h2>
                <p class="mt-1 text-3xl font-bold text-brand-700">{{ $plan->formattedPrice() }}</p>
                <p class="text-xs text-gray-500">{{ __('billing.per_invitation') }} · {{ $plan->validity_days ? __('billing.validity', ['days' => $plan->validity_days]) : __('billing.no_expiry') }}</p>
                <ul class="my-4 flex-1 space-y-1 text-sm">
                    <li>✓ {{ __('billing.features.photos', ['count' => $plan->max_gallery_images]) }}</li>
                    <li>✓ {{ __('billing.features.events', ['count' => $plan->max_events]) }}</li>
                    @foreach (['allows_music' => 'music', 'allows_video' => 'video', 'allows_background_video' => 'background_video', 'allows_premium_templates' => 'premium_templates', 'removes_branding' => 'no_branding'] as $flag => $label)
                        <li @class(['text-gray-400 line-through' => ! $plan->{$flag}])>{{ $plan->{$flag} ? '✓' : '✕' }} {{ __('billing.features.'.$label) }}</li>
                    @endforeach
                </ul>

                @if ($isCurrent)
                    <x-badge color="green" class="self-start">{{ __('billing.current') }}</x-badge>
                @else
                    <form method="POST" action="{{ route('invitations.checkout', $invitation) }}" class="space-y-2">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                        <div class="flex gap-2">
                            <input type="text" name="coupon" x-model="coupon" maxlength="40" placeholder="{{ __('billing.coupon_label') }}" aria-label="{{ __('billing.coupon_label') }}"
                                class="min-w-0 flex-1 rounded-lg border-gray-300 text-sm uppercase">
                            <button type="button" @click="apply()" :disabled="! coupon || busy" class="rounded-lg border border-gray-300 px-3 text-sm disabled:opacity-50">{{ __('billing.apply') }}</button>
                        </div>
                        <p x-show="error" x-cloak x-text="error" class="text-xs text-red-600"></p>
                        <div x-show="quote" x-cloak class="rounded-lg bg-green-50 p-2 text-xs text-green-800">
                            <p x-text="quote?.message"></p>
                            <p>{{ __('billing.total') }}: <strong x-text="quote?.total"></strong></p>
                        </div>
                        @error('coupon')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                        <x-button class="w-full">{{ __('billing.choose') }}</x-button>
                    </form>
                @endif
            </section>
        @endforeach
    </div>
</x-layouts.app>
