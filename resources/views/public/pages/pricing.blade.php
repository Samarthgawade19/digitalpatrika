<x-layouts.public :title="__('site.pricing.title')">
    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <h1 class="text-center font-display text-3xl text-brand-800 sm:text-4xl">{{ __('site.pricing.title') }}</h1>
        <p class="mx-auto mt-3 max-w-2xl text-center text-gray-600">{{ __('site.pricing.lead') }}</p>

        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($plans as $plan)
                <article @class(['flex flex-col rounded-2xl border bg-white p-6 shadow-sm', 'border-gold-500 ring-2 ring-gold-300' => $plan->is_featured, 'border-gold-100' => ! $plan->is_featured])>
                    <h2 class="text-lg font-semibold">{{ $plan->displayName() }}</h2>
                    <p class="mt-2 text-3xl font-bold text-brand-700">{{ $plan->formattedPrice() }}</p>
                    <p class="text-xs text-gray-500">{{ __('billing.per_invitation') }}@if (\App\Support\Features::planLimits()) · {{ $plan->validity_days ? __('billing.validity', ['days' => $plan->validity_days]) : __('billing.no_expiry') }}@endif</p>
                    @if (\App\Support\Features::planLimits())
                    <ul class="my-5 flex-1 space-y-1.5 text-sm">
                        <li>✓ {{ __('billing.features.photos', ['count' => $plan->max_gallery_images]) }}</li>
                        <li>✓ {{ __('billing.features.events', ['count' => $plan->max_events]) }}</li>
                        @foreach (['allows_music' => 'music', 'allows_video' => 'video', 'allows_background_video' => 'background_video', 'allows_premium_templates' => 'premium_templates', 'removes_branding' => 'no_branding'] as $flag => $label)
                            <li @class(['text-gray-400' => ! $plan->{$flag}])>{{ $plan->{$flag} ? '✓' : '✕' }} {{ __('billing.features.'.$label) }}</li>
                        @endforeach
                    </ul>
                    @else
                        <p class="my-5 flex-1 text-sm text-gray-600">{{ app()->getLocale() === 'mr' ? ($plan->description_mr ?? $plan->description) : ($plan->description ?? $plan->description_mr) }}</p>
                    @endif
                    @if (\App\Support\Features::selfService())
                        <x-button :href="auth()->check() ? route('invitations.create') : route('register')" class="w-full">{{ __('site.pricing.start') }}</x-button>
                    @else
                        <x-button :href="\App\Support\Features::orderUrl(plan: $plan->displayName())" target="_blank" rel="noopener" class="w-full">{{ __('order.cta') }}</x-button>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.public>
