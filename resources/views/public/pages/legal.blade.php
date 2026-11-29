{{-- Privacy / Terms / Refund. Content lives in lang/{locale}/site.php; review it before going live. --}}
<x-layouts.public :title="__('site.'.$page.'.title')">
    <article class="mx-auto max-w-3xl px-4 py-12 sm:py-16">
        <h1 class="font-display text-3xl text-brand-800 sm:text-4xl">{{ __('site.'.$page.'.title') }}</h1>
        <div class="mt-8 space-y-6">
            @foreach (__('site.'.$page.'.sections') as $section)
                <section>
                    <h2 class="text-lg font-semibold text-gray-900">{{ $section['h'] }}</h2>
                    <p class="mt-1 text-gray-700">{{ $section['p'] }}</p>
                </section>
            @endforeach
        </div>
        <p class="mt-10 text-xs text-gray-400">{{ __('site.legal_review_note', ['date' => '29-11-2026']) }}</p>
    </article>
</x-layouts.public>
