@php($autosaveMessages = ['saving' => __('builder.saving'), 'saved' => __('builder.autosaved'), 'failed' => __('builder.save_failed'), 'network' => __('builder.network_error'), 'unsaved' => __('builder.unsaved_warning')])
@php($unlockPlan = fn (string $column) => \App\Models\Plan::active()->where($column, true)->orderBy('price')->first()?->displayName())
@php($library = $tracks->whereNull('user_id'))
@php($mine = $tracks->where('user_id', $invitation->user_id))

<div class="space-y-10">
    {{-- ================= Music ================= --}}
    <section>
        <h2 class="font-display text-lg text-brand-800">🎵 {{ __('content.media.music_title') }}</h2>
        <p class="mb-4 text-sm text-gray-500">{{ __('content.media.music_intro') }}</p>

        @if (! $features['music'])
            <p class="rounded-lg bg-gold-50 p-3 text-sm text-gold-700">🔒 <a href="{{ route('invitations.upgrade', $invitation) }}" class="underline">{{ __('content.media.locked', ['plan' => $unlockPlan('allows_music')]) }}</a></p>
        @else
            <form method="POST" action="{{ route('invitations.music.select', $invitation) }}" x-data="autosaveForm(@js($autosaveMessages))" class="space-y-3">
                @csrf
                @method('PUT')
                <div class="divide-y divide-gray-100 rounded-xl border border-gray-200">
                    <label class="flex items-center gap-3 p-3">
                        <input type="radio" name="music_track_id" value="" class="text-brand-700 focus:ring-brand-500" @checked(! $invitation->music_track_id)>
                        <span class="text-sm">{{ __('content.media.no_music') }}</span>
                    </label>
                    @foreach ([__('content.media.library') => $library, __('content.media.my_tracks') => $mine] as $groupLabel => $group)
                        @if ($group->isNotEmpty())
                            <p class="bg-gray-50 px-3 py-1.5 text-xs font-semibold text-gray-500">{{ $groupLabel }}</p>
                            @foreach ($group as $track)
                                <div class="flex flex-wrap items-center gap-3 p-3">
                                    <label class="flex min-w-0 flex-1 items-center gap-3">
                                        <input type="radio" name="music_track_id" value="{{ $track->id }}" class="text-brand-700 focus:ring-brand-500" @checked($invitation->music_track_id === $track->id)>
                                        <span class="truncate text-sm font-medium">{{ $track->title_mr ?: $track->title }}</span>
                                    </label>
                                    <audio controls preload="none" src="{{ $track->mediaFile?->url() }}" class="h-8 w-full max-w-xs"></audio>
                                </div>
                            @endforeach
                        @endif
                    @endforeach
                    @if ($library->isEmpty())
                        <p class="p-3 text-xs text-gray-500">{{ __('content.media.no_library') }}</p>
                    @endif
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="hidden" name="music_autoplay" value="0">
                    <input type="checkbox" name="music_autoplay" value="1" class="rounded border-gray-300 text-brand-700 focus:ring-brand-500" @checked($invitation->music_autoplay)>
                    {{ __('content.media.autoplay') }}
                </label>
                <p class="text-sm" role="status" aria-live="polite" :class="{ 'text-green-700': state === 'saved', 'text-red-600': state === 'error', 'text-gray-500': state === 'saving' }" x-text="message"></p>
                @error('music_track_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </form>

            {{-- My uploaded tracks can be deleted --}}
            @if ($mine->isNotEmpty())
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach ($mine as $track)
                        <form method="POST" action="{{ route('invitations.music.delete', [$invitation, $track]) }}" x-data @submit="if (! confirm(@js(__('content.delete_confirm')))) $event.preventDefault()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-full border border-red-200 px-3 py-1 text-xs text-red-600 hover:bg-red-50">✕ {{ $track->title }}</button>
                        </form>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('invitations.music.upload', $invitation) }}" enctype="multipart/form-data"
                class="mt-4 flex flex-col gap-3 rounded-xl border border-dashed border-brand-200 p-4 sm:flex-row sm:items-end" x-data="{ busy: false }" @submit="busy = true">
                @csrf
                <div class="flex-1">
                    <label for="music" class="mb-1 block text-sm font-medium text-gray-700">{{ __('content.media.upload_music') }}</label>
                    <input id="music" type="file" name="music" accept="audio/mpeg,.mp3" required class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-brand-800">
                    <p class="mt-1 text-xs text-gray-500">{{ __('content.media.music_formats', ['mb' => round(config('nimantran.uploads.max_audio_kb') / 1024)]) }}</a></p>
                    @error('music')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex-1">
                    <x-input name="title" :label="__('content.media.music_title_field')" maxlength="150" />
                </div>
                <x-button x-bind:disabled="busy"><span x-show="! busy">{{ __('content.gallery.upload_button') }}</span><span x-show="busy" x-cloak>{{ __('content.media.uploading') }}</span></x-button>
            </form>
        @endif
    </section>

    {{-- ================= Video link ================= --}}
    <section class="border-t border-gray-100 pt-8">
        <h2 class="font-display text-lg text-brand-800">🎬 {{ __('content.media.video_title') }}</h2>
        <p class="mb-4 text-sm text-gray-500">{{ __('content.media.video_intro') }}</p>

        @if (! $features['video'])
            <p class="rounded-lg bg-gold-50 p-3 text-sm text-gold-700">🔒 <a href="{{ route('invitations.upgrade', $invitation) }}" class="underline">{{ __('content.media.locked', ['plan' => $unlockPlan('allows_video')]) }}</a></p>
        @else
            @php($embed = \App\Support\VideoEmbed::embedUrl($invitation->video_provider, $invitation->video_id))
            @php($currentUrl = match ($invitation->video_provider) {
                'youtube' => 'https://youtu.be/'.$invitation->video_id,
                'vimeo' => 'https://vimeo.com/'.$invitation->video_id,
                default => null,
            })
            <form method="POST" action="{{ route('invitations.video.update', $invitation) }}"
                x-data="{ ...autosaveForm(@js($autosaveMessages)), embed: @js($embed) }" @autosaved="embed = $event.detail.embed" class="space-y-3">
                @csrf
                @method('PUT')
                <x-input name="video_url" type="url" :label="__('content.media.video_url')" :value="$currentUrl" :placeholder="__('content.media.video_placeholder')" maxlength="500" inputmode="url" />
                <p class="text-sm" role="status" aria-live="polite" :class="{ 'text-green-700': state === 'saved', 'text-red-600': state === 'error', 'text-gray-500': state === 'saving' }" x-text="message"></p>
                <div x-show="embed" x-cloak class="aspect-video overflow-hidden rounded-xl border border-gray-200">
                    <template x-if="embed"><iframe :src="embed" class="h-full w-full border-0" loading="lazy" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen title="{{ __('content.media.video_title') }}"></iframe></template>
                </div>
            </form>
        @endif
    </section>

    {{-- ================= Hero background video ================= --}}
    <section class="border-t border-gray-100 pt-8">
        <h2 class="font-display text-lg text-brand-800">🎞️ {{ __('content.media.hero_video_title') }}</h2>
        <p class="mb-4 text-sm text-gray-500">{{ __('content.media.hero_video_intro') }}</p>

        @if (! $features['background_video'])
            <p class="rounded-lg bg-gold-50 p-3 text-sm text-gold-700">🔒 <a href="{{ route('invitations.upgrade', $invitation) }}" class="underline">{{ __('content.media.locked', ['plan' => $unlockPlan('allows_background_video')]) }}</a></p>
        @else
            @if ($invitation->heroBackground?->isVideo())
                <p class="mb-2 text-sm font-medium text-gray-700">{{ __('content.media.hero_video_current') }}</p>
                <video src="{{ $invitation->heroBackground->url() }}" class="mb-4 w-full max-w-md rounded-xl" muted loop playsinline controls preload="metadata"></video>
            @endif
            <form method="POST" action="{{ route('invitations.hero-video.upload', $invitation) }}" enctype="multipart/form-data"
                class="flex flex-col gap-3 rounded-xl border border-dashed border-brand-200 p-4 sm:flex-row sm:items-end" x-data="{ busy: false }" @submit="busy = true">
                @csrf
                <div class="flex-1">
                    <input type="file" name="video" accept="video/mp4,video/webm" required aria-label="{{ __('content.media.hero_video_upload') }}"
                        class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-brand-800">
                    <p class="mt-1 text-xs text-gray-500">{{ __('content.media.hero_video_formats', ['mb' => round(config('nimantran.uploads.max_video_kb') / 1024)]) }}</a></p>
                    @error('video')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <x-button x-bind:disabled="busy"><span x-show="! busy">{{ __('content.media.hero_video_upload') }}</span><span x-show="busy" x-cloak>{{ __('content.media.uploading') }}</span></x-button>
            </form>
        @endif
    </section>

    @include('customer.invitations.partials.step-nav')
</div>
