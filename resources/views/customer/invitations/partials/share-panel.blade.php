{{-- Sharing: WhatsApp, copy link, native share, custom message, QR. Expects $invitation, $share --}}
@php($autosaveMessages = ['saving' => __('builder.saving'), 'saved' => __('builder.autosaved'), 'failed' => __('builder.save_failed'), 'network' => __('builder.network_error'), 'unsaved' => __('builder.unsaved_warning')])
<section class="border-t border-gray-100 pt-6" id="share"
    x-data="{ waUrl: @js($share['whatsappUrl']), preview: @js($share['message']), copied: false,
              url: @js($invitation->publicUrl()),
              async copy() { try { await navigator.clipboard.writeText(this.url); this.copied = true; setTimeout(() => this.copied = false, 2500); } catch (e) { prompt('', this.url); } },
              async nativeShare() { try { await navigator.share({ title: document.title, text: this.preview }); } catch (e) {} } }">
    <h2 class="font-display text-lg text-brand-800">{{ __('share.title') }}</h2>
    <p class="mb-4 text-sm text-gray-500">{{ __('share.intro') }}</p>

    @unless ($invitation->isLive())
        <p class="mb-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">⚠ {{ __('share.not_published') }}</p>
    @endunless

    <div class="flex flex-wrap gap-2">
        <a :href="waUrl" href="{{ $share['whatsappUrl'] }}" target="_blank" rel="noopener"
            class="inline-flex items-center gap-2 rounded-lg bg-[#25d366] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:brightness-95">
            <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.2c-.2.6-1.3 1.2-1.8 1.3-.5.1-1 .1-3.3-.8-2.8-1.1-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.9 0-1.4.7-2 1-2.3.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .6l-.4.6-.4.4c-.1.2-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.7-.1l.9-1c.2-.3.4-.2.7-.1l1.9.9c.3.1.5.2.5.3.1.2.1.7-.1 1.3z"/></svg>
            {{ __('share.whatsapp') }}
        </a>
        <button type="button" @click="copy()" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold hover:bg-gray-50">
            <span x-show="! copied">🔗 {{ __('share.copy') }}</span><span x-show="copied" x-cloak class="text-green-700">✓ {{ __('share.copied') }}</span>
        </button>
        <button type="button" x-show="navigator.share" x-cloak @click="nativeShare()" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold hover:bg-gray-50">📤 {{ __('share.native') }}</button>
    </div>

    {{-- Personalised link: ?to=Guest shows "प्रिय <name>" on the opening cover --}}
    <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50/60 p-4"
        x-data="{ guest: '', gCopied: false,
                  get guestUrl() { const n = this.guest.replace(/\s+/g, ' ').trim().slice(0, 60); if (! n) return url; /* readable: Devanagari kept, spaces as + */ return url + '?to=' + encodeURIComponent(n).replace(/%20/g, '+').replace(/(%E0(%[0-9A-F]{2}){2})+/g, decodeURIComponent); },
                  get guestWa() { return 'https://wa.me/?text=' + encodeURIComponent(preview.split(url).join(this.guestUrl)); },
                  async gCopy() { try { await navigator.clipboard.writeText(this.guestUrl); this.gCopied = true; setTimeout(() => this.gCopied = false, 2500); } catch (e) { prompt('', this.guestUrl); } } }">
        <h3 class="font-semibold text-gray-900">✨ {{ __('share.guest_title') }}</h3>
        <p class="mb-3 text-sm text-gray-600">{{ __('share.guest_hint') }}</p>
        <label class="block text-sm font-medium text-gray-700" for="share-guest">{{ __('share.guest_name') }}</label>
        <input id="share-guest" type="text" x-model="guest" maxlength="60" lang="mr" placeholder="{{ __('share.guest_placeholder') }}"
            class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
        <p class="mt-2 break-all text-xs text-gray-500" dir="ltr" x-text="guestUrl"></p>
        <div class="mt-3 flex flex-wrap gap-2" x-show="guest.trim()" x-cloak>
            <a :href="guestWa" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg bg-[#25d366] px-4 py-2 text-sm font-semibold text-white">{{ __('share.guest_send') }}</a>
            <button type="button" @click="gCopy()" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold hover:bg-gray-50">
                <span x-show="! gCopied">🔗 {{ __('share.copy') }}</span><span x-show="gCopied" x-cloak class="text-green-700">✓ {{ __('share.copied') }}</span>
            </button>
        </div>
    </div>

    {{-- Custom WhatsApp message --}}
    <form method="POST" action="{{ route('invitations.share.message', $invitation) }}" class="mt-5"
        x-data="autosaveForm(@js($autosaveMessages))" @autosaved="waUrl = $event.detail.whatsapp_url; preview = $event.detail.preview">
        @csrf
        @method('PUT')
        <x-textarea name="share_message_mr" :label="__('share.message')" :hint="__('share.message_hint')" :value="$invitation->share_message_mr" rows="4" maxlength="1000" lang="mr" />
        <p class="text-xs" role="status" aria-live="polite" :class="{ 'text-green-700': state === 'saved', 'text-red-600': state === 'error' }" x-text="message"></p>
    </form>
    <div class="mt-3">
        <p class="mb-1 text-xs font-medium text-gray-500">{{ __('share.message_preview') }}</p>
        <div class="max-w-md whitespace-pre-line rounded-2xl rounded-tl-none bg-[#dcf8c6] p-3 text-sm text-gray-800 shadow-sm" lang="mr" x-text="preview">{{ $share['message'] }}</div>
    </div>

    {{-- Search-engine visibility (privacy-first: off by default) --}}
    <form method="POST" action="{{ route('invitations.visibility', $invitation) }}" class="mt-5 rounded-xl border border-gray-200 p-4" x-data="autosaveForm(@js($autosaveMessages))">
        @csrf
        @method('PUT')
        <input type="hidden" name="is_indexable" value="0">
        <label class="flex items-start gap-3">
            <input type="checkbox" name="is_indexable" value="1" class="mt-1 rounded border-gray-300 text-brand-700 focus:ring-brand-500" @checked($invitation->is_indexable)>
            <span>
                <span class="block text-sm font-semibold">{{ __('stats.visibility') }}</span>
                <span class="block text-xs text-gray-500">{{ __('stats.visibility_hint') }}</span>
            </span>
        </label>
        <p class="mt-1 text-xs" role="status" aria-live="polite" :class="{ 'text-green-700': state === 'saved', 'text-red-600': state === 'error' }" x-text="message"></p>
    </form>

    {{-- QR --}}
    <div class="mt-6 flex flex-col gap-4 rounded-xl border border-gray-200 p-4 sm:flex-row sm:items-center">
        <img src="{{ route('invitations.qr.png', [$invitation, 'size' => 400]) }}" alt="{{ __('share.qr_title') }}: {{ $invitation->publicUrl() }}"
            width="180" height="180" class="mx-auto h-44 w-44 rounded-lg border border-gray-100 sm:mx-0" loading="lazy">
        <div class="space-y-2">
            <h3 class="font-semibold">{{ __('share.qr_title') }}</h3>
            <p class="text-sm text-gray-500">{{ __('share.qr_hint') }}</p>
            <div class="flex flex-wrap gap-2 text-sm">
                <a href="{{ route('invitations.qr.png', [$invitation, 'size' => 1000, 'download' => 1]) }}" class="rounded-lg bg-brand-700 px-3 py-2 font-semibold text-white hover:bg-brand-800">⬇ {{ __('share.qr_download') }}</a>
                <a href="{{ route('invitations.qr.svg', $invitation) }}" class="rounded-lg border border-gray-300 px-3 py-2 hover:bg-gray-50">{{ __('share.qr_download_svg') }}</a>
                <a href="{{ route('invitations.qr.card', $invitation) }}" target="_blank" rel="noopener" class="rounded-lg border border-gray-300 px-3 py-2 hover:bg-gray-50">🖨 {{ __('share.qr_print') }}</a>
            </div>
        </div>
    </div>
</section>
