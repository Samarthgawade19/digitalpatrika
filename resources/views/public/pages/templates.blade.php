<x-layouts.public :title="__('site.templates.title')">
    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <h1 class="text-center font-display text-3xl text-brand-800 sm:text-4xl">{{ __('site.templates.title') }}</h1>
        <p class="mx-auto mt-3 max-w-2xl text-center text-gray-600">{{ __('site.templates.lead') }}</p>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($templates as $template)
                <article class="overflow-hidden rounded-2xl border border-gold-100 bg-white shadow-sm">
                    @if ($template->preview_image_path)
                        <a href="{{ route('pages.template-demo', $template) }}" target="_blank" rel="noopener">
                            <img src="{{ asset($template->preview_image_path) }}" alt="{{ $template->displayName() }}" class="aspect-[3/4] w-full object-cover object-top" loading="lazy" width="390" height="520">
                        </a>
                    @endif
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="font-display text-xl text-brand-800">{{ $template->displayName() }}</h2>
                            @if ($template->is_premium)<x-badge color="gold">{{ __('site.templates.premium') }}</x-badge>@endif
                        </div>
                        <p class="mt-2 text-sm text-gray-600">{{ app()->getLocale() === 'mr' ? ($template->description_mr ?? $template->description) : ($template->description ?? $template->description_mr) }}</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <x-button variant="secondary" :href="route('pages.template-demo', $template)" target="_blank" rel="noopener">{{ __('site.templates.demo') }} ↗</x-button>
                            @if (\App\Support\Features::selfService())
                                <x-button :href="auth()->check() ? route('invitations.create') : route('register')">{{ __('site.templates.use') }}</x-button>
                            @else
                                <x-button :href="\App\Support\Features::orderUrl($template->displayName())" target="_blank" rel="noopener">{{ __('order.cta_template') }}</x-button>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.public>
