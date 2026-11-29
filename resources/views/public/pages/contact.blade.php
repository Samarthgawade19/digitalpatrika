<x-layouts.public :title="__('site.contact.title')">
    <section class="mx-auto max-w-2xl px-4 py-12 sm:py-16">
        <h1 class="font-display text-3xl text-brand-800 sm:text-4xl">{{ __('site.contact.title') }}</h1>
        <p class="mt-3 text-gray-600">{{ __('site.contact.lead') }}</p>

        @if ($phone || $email || $whatsapp)
            <dl class="mt-8 space-y-4 rounded-2xl border border-gold-100 bg-white p-6">
                @if ($phone)
                    <div><dt class="text-sm text-gray-500">{{ __('site.contact.phone') }}</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="text-lg font-semibold text-brand-700">{{ $phone }}</a></dd></div>
                @endif
                @if ($email)
                    <div><dt class="text-sm text-gray-500">{{ __('site.contact.email') }}</dt><dd><a href="mailto:{{ $email }}" class="text-lg font-semibold text-brand-700">{{ $email }}</a></dd></div>
                @endif
                @if ($whatsapp)
                    <div><a href="https://wa.me/{{ preg_replace('/\D/', '', $whatsapp) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg bg-[#25d366] px-4 py-2.5 font-semibold text-white">{{ __('site.contact.whatsapp') }}</a></div>
                @endif
            </dl>
        @else
            <p class="mt-8 rounded-xl bg-gold-50 p-4 text-sm text-gold-700">{{ __('site.contact.none') }}</p>
        @endif
    </section>
</x-layouts.public>
