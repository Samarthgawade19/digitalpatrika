<x-layouts.public :title="__('site.faq.title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:py-16">
        <h1 class="font-display text-3xl text-brand-800 sm:text-4xl">{{ __('site.faq.title') }}</h1>
        <div class="mt-8 divide-y divide-gold-100 rounded-2xl border border-gold-100 bg-white">
            @foreach (__('site.faq.items') as $item)
                <details class="group p-5" @if ($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-gray-900">
                        {{ $item['q'] }}
                        <span class="text-brand-600 transition group-open:rotate-45" aria-hidden="true">+</span>
                    </summary>
                    <p class="mt-3 text-gray-600">{{ $item['a'] }}</p>
                </details>
            @endforeach
        </div>
    </section>
</x-layouts.public>
