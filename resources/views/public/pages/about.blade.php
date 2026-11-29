<x-layouts.public :title="__('site.about.title')">
    <article class="mx-auto max-w-3xl px-4 py-12 sm:py-16">
        <h1 class="font-display text-3xl text-brand-800 sm:text-4xl">{{ __('site.about.title') }}</h1>
        <p class="mt-4 text-lg text-gold-700">{{ __('site.about.lead') }}</p>
        <div class="mt-6 space-y-4 text-gray-700">
            @foreach (__('site.about.body') as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
        <x-button :href="route('register')" class="mt-8">{{ __('app.home.cta') }}</x-button>
    </article>
</x-layouts.public>
