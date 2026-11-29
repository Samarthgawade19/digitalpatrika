{{-- Bride / groom / couple / cover photo uploaders. Separate forms (never nested in the autosave form). --}}
<section class="mt-8 border-t border-gray-100 pt-6">
    <h2 class="font-display text-lg text-brand-800">{{ __('content.photo.title') }}</h2>
    <p class="mb-4 text-sm text-gray-500">{{ __('content.photo.hint') }}</p>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach (['bride' => $invitation->bridePhoto, 'groom' => $invitation->groomPhoto, 'couple' => $invitation->couplePhoto, 'hero' => $invitation->heroBackground] as $slot => $media)
            @php($cfg = [
                'url' => $media?->url('sm'),
                'uploadUrl' => route('invitations.photos.store', [$invitation, $slot]),
                'deleteUrl' => route('invitations.photos.destroy', [$invitation, $slot]),
                'networkError' => __('builder.network_error'),
            ])
            <div x-data="photoSlot(@js($cfg))" class="rounded-xl border border-gray-200 p-3 text-center">
                <p class="mb-2 text-sm font-medium">{{ __('content.photo.'.$slot) }}</p>
                <div class="relative mx-auto mb-2 aspect-square w-full overflow-hidden rounded-lg bg-gray-100">
                    <template x-if="url"><img :src="url" alt="{{ __('content.photo.'.$slot) }}" class="h-full w-full object-cover"></template>
                    <div x-show="! url" class="grid h-full place-items-center text-3xl text-gray-300" aria-hidden="true">📷</div>
                    <div x-show="busy" x-cloak class="absolute inset-0 grid place-items-center bg-white/70 text-xs text-gray-600">{{ __('content.photo.uploading') }}</div>
                </div>
                <form method="POST" action="{{ $cfg['uploadUrl'] }}" enctype="multipart/form-data">
                    @csrf
                    <label class="inline-block cursor-pointer rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium hover:bg-gray-50">
                        <span x-text="url ? @js(__('content.photo.replace')) : @js(__('content.photo.upload'))">{{ __('content.photo.upload') }}</span>
                        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="upload($event)">
                    </label>
                    <noscript><button type="submit" class="mt-1 text-xs underline">{{ __('content.gallery.upload_button') }}</button></noscript>
                </form>
                <button type="button" x-show="url" x-cloak @click="remove()" class="mt-1 text-xs text-red-600 hover:underline">{{ __('content.photo.remove') }}</button>
                <p x-show="error" x-cloak x-text="error" class="mt-1 text-xs text-red-600" role="alert"></p>
            </div>
        @endforeach
    </div>
    @error('photo')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
</section>
