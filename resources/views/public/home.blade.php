<x-layouts.public>
    <section class="relative overflow-hidden">
        <div class="mx-auto max-w-6xl px-4 py-16 text-center sm:py-24">
            <p class="font-display text-lg text-gold-700">{{ __('app.home.kicker') }}</p>
            <h1 class="mx-auto mt-3 max-w-3xl font-display text-3xl leading-snug text-brand-800 sm:text-5xl sm:leading-tight">
                {{ __('app.home.hero_title') }}
            </h1>
            <p class="mx-auto mt-5 max-w-2xl text-base text-gray-600 sm:text-lg">{{ __('app.home.hero_body') }}</p>
            <div class="mt-8">
                @if (! \App\Support\Features::selfService())
                    <x-button :href="\App\Support\Features::orderUrl()" target="_blank" rel="noopener" class="px-6 py-3 text-base">{{ __('order.hero_cta') }}</x-button>
                    <x-button variant="secondary" :href="route('pages.templates')" class="px-6 py-3 text-base">{{ __('site.templates.title') }}</x-button>
                @elseif (auth()->check())
                    <x-button :href="route('dashboard')" class="px-6 py-3 text-base">{{ __('app.home.cta_dashboard') }}</x-button>
                @else
                    <x-button :href="route('register')" class="px-6 py-3 text-base">{{ __('app.home.cta') }}</x-button>
                @endif
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4">
        <h2 class="text-center font-display text-2xl text-brand-800 sm:text-3xl">{{ __('app.home.features_title') }}</h2>
        <div class="mt-8 grid gap-4 sm:grid-cols-3">
            @foreach (['marathi', 'share', 'media'] as $feature)
                <div class="rounded-2xl border border-gold-100 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-brand-800">{{ __("app.home.feature_{$feature}") }}</h3>
                    <p class="mt-2 text-sm text-gray-600">{{ __("app.home.feature_{$feature}_body") }}</p>
                </div>
            @endforeach
        </div>
    </section>

    @unless (\App\Support\Features::selfService())
        <section class="mx-auto mt-16 max-w-6xl px-4">
            <h2 class="text-center font-display text-2xl text-brand-800 sm:text-3xl">{{ __('order.how_title') }}</h2>
            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                @foreach (__('order.how') as $step)
                    <div class="rounded-2xl border border-gold-100 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-brand-800">{{ $step['h'] }}</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $step['p'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endunless

    @if ($templates->isNotEmpty())
        <section class="mx-auto mt-16 max-w-6xl px-4">
            <h2 class="text-center font-display text-2xl text-brand-800 sm:text-3xl">{{ __('site.templates.title') }}</h2>
            <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3">
                @foreach ($templates as $template)
                    <a href="{{ route('pages.template-demo', $template) }}" target="_blank" rel="noopener" class="group overflow-hidden rounded-2xl border border-gold-100 bg-white shadow-sm">
                        @if ($template->preview_image_path)
                            <img src="{{ asset($template->preview_image_path) }}" alt="{{ $template->displayName() }}" loading="lazy" width="390" height="520" class="aspect-[3/4] w-full object-cover object-top transition group-hover:scale-[1.02]">
                        @endif
                        <p class="px-4 py-3 text-center font-semibold text-brand-800">{{ $template->displayName() }} · <span class="text-sm font-normal text-brand-600">{{ __('site.templates.demo') }} ↗</span></p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($plans->isNotEmpty())
        <section id="plans" class="mx-auto mt-16 max-w-6xl scroll-mt-20 px-4">
            <h2 class="text-center font-display text-2xl text-brand-800 sm:text-3xl">{{ __('app.home.plans_title') }}</h2>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($plans as $plan)
                    <div @class([
                        'rounded-2xl border bg-white p-6 shadow-sm',
                        'border-gold-500 ring-2 ring-gold-300' => $plan->is_featured,
                        'border-gold-100' => ! $plan->is_featured,
                    ])>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $plan->displayName() }}</h3>
                        <p class="mt-2 text-3xl font-bold text-brand-700">{{ $plan->formattedPrice() }}</p>
                        <p class="text-xs text-gray-500">{{ __('app.home.per_invitation') }}</p>
                        @if ($plan->description_mr || $plan->description)
                            <p class="mt-3 text-sm text-gray-600">{{ app()->getLocale() === 'mr' ? ($plan->description_mr ?? $plan->description) : ($plan->description ?? $plan->description_mr) }}</p>
                        @endif
                        @unless (\App\Support\Features::selfService())
                            <x-button :href="\App\Support\Features::orderUrl(plan: $plan->displayName())" target="_blank" rel="noopener" class="mt-4 w-full">{{ __('order.cta') }}</x-button>
                        @endunless
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.public>
