{{-- Printable QR card. Marathi text is rendered by the browser (correct Devanagari shaping), not baked into the PNG. --}}
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ __('share.qr_title') }} — {{ $invitation->brideDisplayName() }} ❤ {{ $invitation->groomDisplayName() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Laila:wght@600;700&family=Mukta:wght@400;600&display=swap">
    <style>
        @page { size: A5 portrait; margin: 12mm; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Mukta', sans-serif; color: #3a2a24; background: #f3f0ea; }
        .card {
            width: 100%; max-width: 420px; margin: 24px auto; padding: 32px 28px; text-align: center; background: #fffdf8;
            border: 2px solid #d4a12f; outline: 1px solid #d4a12f; outline-offset: -10px; border-radius: 6px;
        }
        .shri { color: #b78322; font-family: 'Laila', serif; margin: 0; }
        .heading { font-family: 'Laila', serif; color: #8c1d2f; font-size: 30px; margin: 6px 0 2px; }
        .names { font-family: 'Laila', serif; font-size: 24px; margin: 0 0 18px; }
        .qr { width: 240px; height: 240px; margin: 0 auto; display: block; }
        .scan { margin: 14px 0 4px; font-weight: 600; }
        .url { font-size: 13px; color: #7a6257; word-break: break-all; margin: 0; }
        .actions { text-align: center; margin: 16px; }
        .actions button { font: 600 15px 'Mukta', sans-serif; padding: 10px 22px; border: 0; border-radius: 8px; background: #8c1d2f; color: #fff; cursor: pointer; }
        @media print { body { background: #fff; } .actions { display: none; } .card { margin: 0 auto; } }
    </style>
</head>
<body>
    <div class="card">
        <p class="shri">{{ __('invitation.shri') }}</p>
        <h1 class="heading">{{ $invitation->headline_mr ?: __('invitation.default_headline') }}</h1>
        <p class="names">{{ $invitation->brideDisplayName() }} ❤ {{ $invitation->groomDisplayName() }}</p>
        <img class="qr" src="{{ $qr }}" alt="QR: {{ $invitation->publicUrl() }}">
        <p class="scan">{{ __('share.qr_card_scan') }}</p>
        <p class="url">{{ $invitation->publicUrl() }}</p>
    </div>
    {{-- No inline onclick: the Content-Security-Policy forbids inline scripts. --}}
    <div class="actions"><button type="button" data-print>🖨 {{ __('share.qr_print') }}</button></div>
    @vite('resources/js/print.js')
</body>
</html>
