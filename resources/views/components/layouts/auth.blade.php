@props(['title' => null, 'subtitle' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-head :title="$title" />
</head>
<body class="min-h-screen bg-cream font-sans text-gray-800 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="{{ route('home') }}" class="mb-2 font-display text-3xl text-brand-800">{{ __('app.brand') }}</a>
        <p class="mb-6 text-sm text-gold-700">{{ __('app.tagline') }}</p>

        <div class="w-full max-w-md rounded-2xl border border-gold-100 bg-white p-6 shadow-sm sm:p-8">
            @if ($title)
                <h1 class="text-xl font-semibold text-gray-900">{{ $title }}</h1>
            @endif
            @if ($subtitle)
                <p class="mt-1 text-sm text-gray-500">{{ $subtitle }}</p>
            @endif
            <div class="mt-6">
                <x-flash />
                {{ $slot }}
            </div>
        </div>

        <x-locale-switcher class="mt-6" />
    </div>
</body>
</html>
