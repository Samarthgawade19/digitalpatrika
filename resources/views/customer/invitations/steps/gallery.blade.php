@php($maxKb = config('nimantran.uploads.max_image_kb'))
@php($images = $invitation->galleryImages->filter(fn ($g) => $g->mediaFile)->map(fn ($g) => [
    'id' => $g->id,
    'thumb' => $g->mediaFile->url('sm'),
    'caption' => $g->caption_mr,
    'update_url' => route('invitations.gallery.update', [$invitation, $g]),
    'delete_url' => route('invitations.gallery.destroy', [$invitation, $g]),
])->values())
@php($config = [
    'images' => $images,
    'max' => $limits['gallery'],
    'maxKb' => $maxKb,
    'uploadUrl' => route('invitations.gallery.store', $invitation),
    'reorderUrl' => route('invitations.gallery.reorder', $invitation),
    'messages' => [
        'invalid' => __('media.invalid_image'),
        'tooBig' => __('validation.max.file', ['attribute' => __('validation.attributes.photo'), 'max' => $maxKb]),
        'limit' => __('media.limit_reached', ['max' => $limits['gallery']]),
        'network' => __('builder.network_error'),
        'uploaded' => __('builder.saved'),
        'confirm' => __('content.delete_confirm'),
    ],
])

<div class="space-y-6" x-data="galleryUploader(@js($config))">
    <div class="flex flex-wrap items-start justify-between gap-2">
        <p class="text-sm text-gray-600">{{ __('content.gallery.intro') }}</p>
        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600"
            x-text="@js(__('content.count', ['count' => '__C__', 'max' => $limits['gallery']])).replace('__C__', images.length)">{{ __('content.count', ['count' => $images->count(), 'max' => $limits['gallery']]) }}</span>
    </div>

    {{-- Upload zone (works as a plain multi-file form without JavaScript) --}}
    <form method="POST" action="{{ route('invitations.gallery.store', $invitation) }}" enctype="multipart/form-data"
        x-show="remaining > 0"
        @dragover.prevent="dragOver = true" @dragleave.prevent="dragOver = false" @drop.prevent="drop($event)"
        :class="dragOver ? 'border-brand-500 bg-brand-50' : 'border-gray-300 bg-gray-50'"
        class="rounded-xl border-2 border-dashed p-6 text-center transition">
        @csrf
        <svg class="mx-auto h-10 w-10 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 7.5m0 0L7.5 12M12 7.5V18"/></svg>
        <p class="mt-2 text-sm text-gray-700">
            {{ __('content.gallery.drop') }}
            <label class="cursor-pointer font-semibold text-brand-700 underline">
                {{ __('content.gallery.choose') }}
                <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="sr-only" @change="pick($event)">
            </label>
        </p>
        <p class="mt-1 text-xs text-gray-500">{{ __('content.gallery.formats', ['mb' => round($maxKb / 1024)]) }}</p>
        <noscript><button type="submit" class="mt-3 rounded-lg bg-brand-700 px-4 py-2 text-sm text-white">{{ __('content.gallery.upload_button') }}</button></noscript>

        <div x-show="uploading" x-cloak class="mt-4" role="status" aria-live="polite">
            <p class="text-sm text-gray-700" x-text="@js(__('content.gallery.uploading', ['done' => '__D__', 'total' => '__T__'])).replace('__D__', done).replace('__T__', total)"></p>
            <div class="mx-auto mt-2 h-2 max-w-xs overflow-hidden rounded-full bg-gray-200">
                <div class="h-full bg-brand-600 transition-all" :style="`width: ${progress}%`"></div>
            </div>
        </div>
    </form>

    @error('photos')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
    @foreach ($errors->get('photos.*') as $messages)<p class="text-sm text-red-600">{{ $messages[0] }}</p>@endforeach

    <div x-show="errors.length" x-cloak class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700" role="alert">
        <p class="font-medium">{{ __('content.gallery.failed') }}</p>
        <ul class="mt-1 list-inside list-disc"><template x-for="e in errors"><li x-text="e"></li></template></ul>
    </div>
    <p x-show="notice" x-cloak x-text="notice" class="text-sm text-green-700" role="status"></p>

    {{-- Thumbnails --}}
    <p x-show="images.length > 1" class="text-xs text-gray-500">{{ __('content.gallery.drag_hint') }}</p>
    <p x-show="! images.length" class="rounded-xl border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500">{{ __('content.gallery.empty') }}</p>
    <ul class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
        <template x-for="(image, index) in images" :key="image.id">
            <li class="overflow-hidden rounded-xl border border-gray-200 bg-white" draggable="true"
                @dragstart="dragStart(index)" @dragover.prevent @drop.prevent="dropOn(index)">
                <img :src="image.thumb" :alt="image.caption || ''" class="aspect-square w-full object-cover" loading="lazy">
                <div class="space-y-2 p-2">
                    <input type="text" maxlength="255" :value="image.caption" lang="mr"
                        @change="image.caption = $event.target.value; caption(image, $event.target.value)"
                        placeholder="{{ __('content.gallery.caption') }}" aria-label="{{ __('content.gallery.caption') }}"
                        class="block w-full rounded-md border-gray-300 text-xs focus:border-brand-500 focus:ring-brand-500">
                    <div class="flex items-center justify-between">
                        <span class="flex gap-1">
                            <button type="button" class="rounded border border-gray-200 px-2 text-sm disabled:opacity-30" :disabled="index === 0" @click="move(index, index - 1)" aria-label="{{ __('content.gallery.move_left') }}">←</button>
                            <button type="button" class="rounded border border-gray-200 px-2 text-sm disabled:opacity-30" :disabled="index === images.length - 1" @click="move(index, index + 1)" aria-label="{{ __('content.gallery.move_right') }}">→</button>
                        </span>
                        <button type="button" class="rounded border border-red-200 px-2 text-sm text-red-600" @click="remove(index)" aria-label="{{ __('content.delete') }}">✕</button>
                    </div>
                </div>
            </li>
        </template>
    </ul>

    @include('customer.invitations.partials.step-nav')
</div>
