{{--
    Base invitation template.
    Used when a template has no dedicated view yet. Phase 3 adds the real
    Marathi templates (paramparik / adhunik / rajeshahi) which follow the same
    contract: they receive prepared data from InvitationRenderer and never query
    the database.
--}}
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $meta['title'] }}</title>
    <meta name="description" content="{{ $meta['description'] }}">
    @if ($preview)
        <meta name="robots" content="noindex, nofollow">
    @else
        <link rel="canonical" href="{{ $meta['canonical'] }}">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $meta['title'] }}">
    <meta property="og:description" content="{{ $meta['description'] }}">
    <meta property="og:url" content="{{ $meta['canonical'] }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tiro+Devanagari+Marathi&family=Mukta:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: {{ preg_match('/^#[0-9a-fA-F]{3,8}$/', $theme['primary'] ?? '') ? $theme['primary'] : '#8c2530' }};
            --accent: {{ preg_match('/^#[0-9a-fA-F]{3,8}$/', $theme['accent'] ?? '') ? $theme['accent'] : '#d4a12f' }};
            --bg: #fbf7f0;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: #3b2a22; font-family: 'Mukta', 'Noto Sans Devanagari', sans-serif; line-height: 1.75; }
        .display { font-family: 'Tiro Devanagari Marathi', 'Noto Serif Devanagari', serif; }
        .wrap { max-width: 640px; margin: 0 auto; padding: 0 20px; }
        .banner { position: sticky; top: 0; z-index: 10; background: #1f2937; color: #fff; font-size: 14px; text-align: center; padding: 8px 12px; }
        .banner a { color: #fde68a; }
        .hero { min-height: 88vh; display: flex; flex-direction: column; justify-content: center; text-align: center; padding: 48px 20px; background: radial-gradient(circle at top, #fff 0%, var(--bg) 70%); }
        .headline { color: var(--accent); font-size: 22px; }
        .names { color: var(--primary); font-size: clamp(40px, 11vw, 72px); line-height: 1.25; margin: 12px 0; }
        .names .heart { color: #d1344b; font-size: .6em; vertical-align: middle; }
        .tagline { font-size: 18px; color: #6b4b3e; }
        .date { margin-top: 24px; font-size: 18px; color: var(--primary); }
        .divider { width: 80px; height: 2px; background: var(--accent); margin: 24px auto; border: 0; }
        section { padding: 40px 0; text-align: center; }
        h2 { color: var(--primary); font-size: 28px; margin: 0 0 16px; font-weight: 400; }
        .message { white-space: pre-line; font-size: 18px; }
        .card { background: #fff; border: 1px solid #f1e4c9; border-radius: 16px; padding: 20px; margin: 12px 0; }
        .card h3 { margin: 0 0 6px; color: var(--primary); font-size: 22px; font-weight: 400; }
        .muted { color: #7a6257; font-size: 15px; }
        .btn { display: inline-block; margin-top: 10px; padding: 10px 18px; border-radius: 999px; background: var(--primary); color: #fff; text-decoration: none; font-weight: 600; }
        footer { padding: 32px 20px 48px; text-align: center; font-size: 14px; color: #7a6257; }
    </style>
</head>
<body>
    @if ($preview)
        <div class="banner">{{ __('builder.preview_banner') }} · <a href="{{ route('invitations.builder', [$invitation, \App\Enums\BuilderStep::Publish]) }}">{{ __('builder.back_to_builder') }}</a></div>
    @endif

    <header class="hero">
        <p class="headline display">{{ $invitation->headline_mr ?: __('invitation.default_headline') }}</p>
        <h1 class="names display">
            {{ $bride }} <span class="heart" aria-hidden="true">❤</span> {{ $groom }}
        </h1>
        <p class="tagline display">{{ $invitation->tagline_mr ?: __('invitation.default_tagline') }}</p>
        @if ($weddingDate)
            <p class="date">{{ $weddingDate }}@if ($weddingTime) · {{ $weddingTime }}@endif</p>
        @endif
    </header>

    <main class="wrap">
        @if ($invitation->shloka_mr)
            <section><p class="message display">{{ $invitation->shloka_mr }}</p></section>
            <hr class="divider">
        @endif

        <section>
            <p class="message">{{ $invitation->message_mr ?: __('invitation.default_message') }}</p>
        </section>

        @if ($invitation->events->isNotEmpty())
            <hr class="divider">
            <section>
                <h2 class="display">{{ __('invitation.events') }}</h2>
                @foreach ($invitation->events as $event)
                    <div class="card">
                        <h3 class="display">{{ $event->title_mr }}</h3>
                        <p class="muted">
                            {{ $event->date_text_mr ?: \App\Support\MarathiDate::date($event->event_date, true) }}
                            @if ($event->start_time) · {{ \App\Support\MarathiDate::time(\Illuminate\Support\Carbon::parse($event->start_time), true) }}@endif
                        </p>
                        @if ($event->venue_name)<p>{{ $event->venue_name }}</p>@endif
                    </div>
                @endforeach
            </section>
        @endif

        @if ($invitation->venue)
            <hr class="divider">
            <section>
                <h2 class="display">{{ __('invitation.venue') }}</h2>
                <p><strong>{{ $invitation->venue->name_mr ?: $invitation->venue->name }}</strong></p>
                <p class="muted">{{ $invitation->venue->address_mr ?: $invitation->venue->address }}</p>
            </section>
        @endif

        @if ($invitation->closing_names_mr)
            <hr class="divider">
            <section>
                <p class="muted">{{ __('invitation.with_love') }}</p>
                <p class="display" style="font-size:20px;color:var(--primary)">{{ $invitation->closing_names_mr }}</p>
            </section>
        @endif
    </main>

    <footer>{{ __('invitation.made_with') }}</footer>
</body>
</html>
