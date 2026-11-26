<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ __('invitation.unavailable') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tiro+Devanagari+Marathi&family=Mukta:wght@400&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; background: #fbf7f0; color: #3b2a22; font-family: 'Mukta', sans-serif; text-align: center; line-height: 1.7; }
        .box { max-width: 460px; }
        .om { font-family: 'Tiro Devanagari Marathi', serif; color: #d4a12f; font-size: 40px; margin: 0; }
        h1 { font-family: 'Tiro Devanagari Marathi', serif; font-weight: 400; color: #8c2530; font-size: 26px; margin: 12px 0; }
        p { color: #7a6257; }
        a { color: #8c2530; }
    </style>
</head>
<body>
    <div class="box">
        <p class="om" aria-hidden="true">॥ श्री ॥</p>
        <h1>{{ __('invitation.unavailable') }}</h1>
        <p>{{ __('invitation.unavailable_hint') }}</p>
        <p><a href="{{ route('home') }}">{{ __('app.brand') }}</a></p>
    </div>
</body>
</html>
