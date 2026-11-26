@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-head :title="$title" />
</head>
<body class="min-h-screen bg-cream font-sans text-gray-800 antialiased">
    <header x-data="{ open: false }" class="sticky top-0 z-30 border-b border-gold-100 bg-cream/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="{{ route('home') }}" class="font-display text-xl text-brand-800 sm:text-2xl">{{ __('app.brand') }}</a>

            <nav class="hidden items-center gap-6 text-sm md:flex">
                <a href="{{ route('home') }}" class="hover:text-brand-700">{{ __('app.nav.home') }}</a>
                <a href="{{ route('home') }}#plans" class="hover:text-brand-700">{{ __('app.nav.pricing') }}</a>
                <x-locale-switcher />
                @auth
                    <x-button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard')">{{ __('app.nav.dashboard') }}</x-button>
                @else
                    <a href="{{ route('login') }}" class="font-medium hover:text-brand-700">{{ __('app.nav.login') }}</a>
                    <x-button :href="route('register')">{{ __('app.nav.register') }}</x-button>
                @endauth
            </nav>

            <button type="button" class="rounded-md p-2 md:hidden" @click="open = !open" :aria-expanded="open" aria-controls="public-mobile-nav">
                <span class="sr-only">{{ __('app.nav.menu') }}</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
        <nav id="public-mobile-nav" x-show="open" x-cloak class="space-y-3 border-t border-gold-100 px-4 py-4 text-sm md:hidden">
            <a href="{{ route('home') }}" class="block">{{ __('app.nav.home') }}</a>
            <a href="{{ route('home') }}#plans" class="block">{{ __('app.nav.pricing') }}</a>
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="block font-semibold text-brand-700">{{ __('app.nav.dashboard') }}</a>
            @else
                <a href="{{ route('login') }}" class="block">{{ __('app.nav.login') }}</a>
                <a href="{{ route('register') }}" class="block font-semibold text-brand-700">{{ __('app.nav.register') }}</a>
            @endauth
            <x-locale-switcher />
        </nav>
    </header>

    <main>{{ $slot }}</main>

    <footer class="mt-16 border-t border-gold-100 py-8 text-center text-sm text-gray-500">
        {{ __('app.common.copyright', ['year' => now()->year, 'brand' => __('app.brand')]) }}
    </footer>
</body>
</html>
