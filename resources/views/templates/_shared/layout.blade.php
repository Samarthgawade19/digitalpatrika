{{--
    Shared shell for every invitation template.
    Templates @extends this view and fill @section('content').
    Loads only: template fonts + template CSS + the tiny invitation.js (no dashboard bundle).
--}}
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <script>document.documentElement.classList.add('js')</script>
    <title>{{ $meta['title'] }}</title>
    <meta name="description" content="{{ $meta['description'] }}">
    @if ($preview || ! $meta['indexable'])
        {{-- Privacy-first: not in search results unless the couple opted in. --}}
        <meta name="robots" content="noindex, nofollow">
    @endif
    @unless ($preview)
        <link rel="canonical" href="{{ $meta['canonical'] }}">
    @endunless
    <meta property="og:type" content="website">
    <meta property="og:locale" content="mr_IN">
    <meta property="og:site_name" content="{{ __('app.brand') }}">
    <meta property="og:title" content="{{ $meta['title'] }}">
    <meta property="og:description" content="{{ $meta['description'] }}">
    <meta property="og:url" content="{{ $meta['canonical'] }}">
    @if ($meta['image'])
        <meta property="og:image" content="{{ $meta['image']['url'] }}">
        <meta property="og:image:alt" content="{{ $meta['image']['alt'] }}">
        @if ($meta['image']['width'])<meta property="og:image:width" content="{{ $meta['image']['width'] }}">@endif
        @if ($meta['image']['height'])<meta property="og:image:height" content="{{ $meta['image']['height'] }}">@endif
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ $meta['image']['url'] }}">
    @endif
    <meta name="twitter:title" content="{{ $meta['title'] }}">
    <meta name="twitter:description" content="{{ $meta['description'] }}">
    @if ($meta['jsonLd'])
        <script type="application/ld+json">{!! $meta['jsonLd'] !!}</script>
    @endif
    @if (! empty($cssVars['--primary']))
        <meta name="theme-color" content="{{ $cssVars['--primary'] }}">
    @endif

    @unless (\App\Support\Fonts::isLocal($manifest['fonts']))
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @endunless
    <link rel="stylesheet" href="{{ \App\Support\Fonts::url($manifest['fonts']) }}">

    @if ($heroMedia?->isImage())
        <link rel="preload" as="image" href="{{ $heroMedia->url('lg') }}">
    @endif

    @vite(array_values(array_filter([$manifest['css'], 'resources/js/invitation.js'])))

    <style>:root{@foreach ($cssVars as $name => $value){{ $name }}:{{ $value }};@endforeach}</style>
</head>
<body class="inv @yield('body_class')">
    @include('templates._shared.parts.opener')
    @if ($preview)
        <div class="inv-preview-banner" role="note">
            {{ __('builder.preview_banner') }} ·
            <a href="{{ route('invitations.builder', [$invitation, \App\Enums\BuilderStep::Design]) }}">{{ __('builder.back_to_builder') }}</a>
        </div>
    @endif

    @yield('content')

    {{-- Background music: never relies on autoplay; starts on first interaction if allowed. --}}
    @if ($musicUrl && $hasSection(\App\Enums\SectionType::Music))
        <audio id="inv-music" src="{{ $musicUrl }}" preload="none" loop data-autoplay="{{ $invitation->music_autoplay ? '1' : '0' }}"></audio>
        <button type="button" class="inv-music-btn" id="inv-music-toggle" aria-pressed="false"
            data-label-play="{{ __('invitation.music.play') }}" data-label-pause="{{ __('invitation.music.pause') }}"
            aria-label="{{ __('invitation.music.play') }}">
            <svg class="icon-play" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M8 5v14l11-7z"/></svg>
            <svg class="icon-pause" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 5h4v14H7zm6 0h4v14h-4z"/></svg>
        </button>
    @endif

    @if ($orderUrl ?? null)
        <div class="inv-order-bar" role="complementary">
            <span>{{ __('order.demo_bar') }}</span>
            <a href="{{ $orderUrl }}" target="_blank" rel="noopener">{{ __('order.cta') }}</a>
        </div>
    @endif

    {{-- Akshata: guests shower rice and petals on the couple (invitation.js draws the particles). --}}
    <button type="button" class="inv-akshata-btn is-compact" data-akshata aria-label="{{ __('invitation.akshata.button') }}">
        <svg viewBox="0 0 48 48" aria-hidden="true">
            <path d="M6 24h36a18 14 0 0 1-36 0z" fill="currentColor" opacity=".9"/>
            <path d="M10 24c2-5 8-8 14-8s12 3 14 8" fill="none" stroke="currentColor" stroke-width="2"/>
            @foreach ([[17, 18], [22, 15], [27, 16], [32, 19], [20, 21], [26, 20], [14, 21], [30, 22]] as [$x, $y])
                <ellipse cx="{{ $x }}" cy="{{ $y }}" rx="2.2" ry="1.2" fill="#fff4d6" transform="rotate({{ ($x * 7) % 60 - 30 }} {{ $x }} {{ $y }})"/>
            @endforeach
        </svg>
        <span class="inv-akshata-label">{{ __('invitation.akshata.button') }}</span>
    </button>
    <p class="inv-akshata-toast" data-akshata-toast role="status" hidden>{{ __('invitation.akshata.thanks') }}</p>

    @if ($gallery->isNotEmpty())
        <dialog class="inv-lightbox" id="inv-lightbox" aria-label="{{ __('invitation.headings.gallery') }}">
            <img src="" alt="" id="inv-lightbox-img">
            <button type="button" class="inv-lightbox-close" data-lightbox-close aria-label="{{ __('invitation.close') }}">×</button>
            <button type="button" class="inv-lightbox-prev" data-lightbox-prev aria-label="{{ __('invitation.previous') }}">‹</button>
            <button type="button" class="inv-lightbox-next" data-lightbox-next aria-label="{{ __('invitation.next') }}">›</button>
        </dialog>
    @endif
</body>
</html>
