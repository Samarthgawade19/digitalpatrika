{{-- Minimal, dependency-free error page (no database, no Vite): must render even when things are broken. --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('code') · {{ __('app.brand') }}</title>
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px;
            background: #fbf7f0; color: #3b2a22; text-align: center; line-height: 1.7;
            font-family: 'Mukta', 'Noto Sans Devanagari', 'Nirmala UI', 'Mangal', system-ui, sans-serif; }
        .box { max-width: 460px; }
        .code { font-size: 64px; font-weight: 700; color: #d4a12f; margin: 0; line-height: 1; }
        h1 { color: #8c2530; font-size: 24px; margin: 16px 0 8px; font-weight: 600; }
        p { color: #7a6257; margin: 0 0 20px; }
        a { display: inline-block; padding: 10px 20px; border-radius: 8px; background: #8c2530; color: #fff; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="box">
        <p class="code">@yield('code')</p>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <a href="{{ url('/') }}">{{ __('errors.home') }}</a>
    </div>
</body>
</html>
