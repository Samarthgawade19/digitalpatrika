@php($autosaveMessages = ['saving' => __('builder.saving'), 'saved' => __('builder.autosaved'), 'failed' => __('builder.save_failed'), 'network' => __('builder.network_error'), 'unsaved' => __('builder.unsaved_warning')])
@php($v = $invitation->venue)
@php($embed = $v ? \App\Support\SafeUrl::mapEmbed($v->latitude, $v->longitude, $v->address) : null)
@php($mapLink = $v ? \App\Support\SafeUrl::mapLink($v->google_maps_url, $v->latitude, $v->longitude) : null)

<form method="POST" action="{{ route('invitations.venue.update', $invitation) }}" class="space-y-6"
    x-data="{ ...autosaveForm(@js($autosaveMessages)), embed: @js($embed) }"
    @autosaved="embed = $event.detail.embed; if ($event.detail.latitude !== null) { $refs.lat.value = $event.detail.latitude ?? ''; $refs.lng.value = $event.detail.longitude ?? ''; }">
    @csrf
    @method('PUT')

    <p class="text-sm text-gray-600">{{ __('content.venue.intro') }}</p>

    <div class="grid gap-4 sm:grid-cols-2">
        <x-input name="name_mr" :label="__('content.venue.name_mr')" :value="$v?->name_mr" maxlength="200" lang="mr" placeholder="जय शंकर फेस्टिवल लॉन्स" />
        <x-input name="name" :label="__('content.venue.name')" :value="$v?->name" required maxlength="200" placeholder="Jay Shankar Festival Lawns" />
        <x-textarea name="address_mr" :label="__('content.venue.address_mr')" :value="$v?->address_mr" rows="2" maxlength="1000" lang="mr" />
        <x-textarea name="address" :label="__('content.venue.address')" :value="$v?->address" rows="2" maxlength="1000" />
        <x-input name="city" :label="__('content.venue.city')" :value="$v?->city" maxlength="100" />
    </div>

    <section class="space-y-4 rounded-xl bg-cream/60 p-4">
        <x-input name="google_maps_url" type="url" :label="__('content.venue.google_maps_url')" :hint="__('content.venue.maps_hint')" :value="$v?->google_maps_url" maxlength="2048" inputmode="url" placeholder="https://maps.app.goo.gl/…" />
        <details>
            <summary class="cursor-pointer text-sm font-medium text-gray-700">{{ __('content.venue.coordinates') }}</summary>
            <div class="mt-3 grid gap-4 sm:grid-cols-2">
                <x-input name="latitude" :label="__('content.venue.latitude')" :value="$v?->latitude" inputmode="decimal" x-ref="lat" placeholder="20.0193" />
                <x-input name="longitude" :label="__('content.venue.longitude')" :value="$v?->longitude" inputmode="decimal" x-ref="lng" placeholder="73.8167" />
            </div>
        </details>
    </section>

    <section x-show="embed" x-cloak>
        <h2 class="mb-2 text-sm font-medium text-gray-700">{{ __('content.venue.preview') }}</h2>
        <div class="aspect-[4/3] overflow-hidden rounded-xl border border-gray-200 sm:aspect-[16/7]">
            <template x-if="embed">
                <iframe :src="embed" class="h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="{{ __('content.venue.preview') }}"></iframe>
            </template>
        </div>
        @if ($mapLink)
            <a href="{{ $mapLink }}" target="_blank" rel="noopener nofollow" class="mt-2 inline-block text-sm text-brand-700 hover:underline">{{ __('content.venue.open_maps') }} ↗</a>
        @endif
    </section>

    @include('customer.invitations.partials.form-footer')
</form>
