@props(['title' => null])
@php($announcement = \App\Models\Setting::get('site.announcement'))
@php($navLinks = ['pages.templates' => 'templates', 'pages.pricing' => 'pricing', 'pages.faq' => 'faq', 'pages.contact' => 'contact'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-head :title="$title" />
    <meta name="description" content="{{ __('site.footer_tagline') }}">
</head>
<body class="flex min-h-screen flex-col bg-cream font-sans text-gray-800 antialiased">
    @if ($announcement)
        {{-- Admin-managed notice (Admin → Settings). Dismissal is remembered per text. --}}
        <div x-data="{ key: 'ann-' + @js(md5($announcement)), shown: true }"
            x-init="try { shown = localStorage.getItem(key) !== '1' } catch (e) {}"
            x-show="shown" class="bg-brand-800 px-4 py-2 text-center text-sm text-white" role="status">
            {{ $announcement }}
            <button type="button" class="ml-3 underline" @click="shown = false; try { localStorage.setItem(key, '1') } catch (e) {}">{{ __('site.announcement_close') }}</button>
        </div>
    @endif

    <header x-data="{ open: false }" class="sticky top-0 z-30 border-b border-gold-100 bg-cream/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="{{ route('home') }}" class="font-display text-xl text-brand-800 sm:text-2xl">{{ __('app.brand') }}</a>

            <nav class="hidden items-center gap-5 text-sm lg:flex">
                @foreach ($navLinks as $route => $label)
                    <a href="{{ route($route) }}" @class(['hover:text-brand-700', 'font-semibold text-brand-700' => request()->routeIs($route)])>{{ __('site.nav.'.$label) }}</a>
                @endforeach
                <x-locale-switcher />
                @if (auth()->check() && (auth()->user()->isAdmin() || \App\Support\Features::selfService()))
                    <x-button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard')">{{ __('app.nav.dashboard') }}</x-button>
                @elseif (\App\Support\Features::selfService())
                    <a href="{{ route('login') }}" class="font-medium hover:text-brand-700">{{ __('app.nav.login') }}</a>
                    <x-button :href="route('register')">{{ __('app.nav.register') }}</x-button>
                @else
                    <x-button :href="\App\Support\Features::orderUrl()" target="_blank" rel="noopener">{{ __('order.cta') }}</x-button>
                @endif
            </nav>

            <button type="button" class="rounded-md p-2 lg:hidden" @click="open = !open" :aria-expanded="open" aria-controls="public-mobile-nav">
                <span class="sr-only">{{ __('app.nav.menu') }}</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
        <nav id="public-mobile-nav" x-show="open" x-cloak class="space-y-3 border-t border-gold-100 px-4 py-4 text-sm lg:hidden">
            @foreach ($navLinks as $route => $label)
                <a href="{{ route($route) }}" class="block">{{ __('site.nav.'.$label) }}</a>
            @endforeach
            @if (auth()->check() && (auth()->user()->isAdmin() || \App\Support\Features::selfService()))
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="block font-semibold text-brand-700">{{ __('app.nav.dashboard') }}</a>
            @elseif (\App\Support\Features::selfService())
                <a href="{{ route('login') }}" class="block">{{ __('app.nav.login') }}</a>
                <a href="{{ route('register') }}" class="block font-semibold text-brand-700">{{ __('app.nav.register') }}</a>
            @else
                <a href="{{ \App\Support\Features::orderUrl() }}" target="_blank" rel="noopener" class="block font-semibold text-brand-700">{{ __('order.cta') }}</a>
            @endif
            <x-locale-switcher />
        </nav>
    </header>

    <main class="flex-1">{{ $slot }}</main>

    <footer class="mt-16 border-t border-gold-100 bg-white/60">
        <div class="mx-auto grid max-w-6xl gap-6 px-4 py-10 text-sm sm:grid-cols-3">
            <div>
                <p class="font-display text-lg text-brand-800">{{ __('app.brand') }}</p>
                <p class="mt-1 text-gray-500">{{ __('site.footer_tagline') }}</p>
            </div>
            <ul class="space-y-1.5">
                @foreach (['pages.about' => 'about', 'pages.templates' => 'templates', 'pages.pricing' => 'pricing', 'pages.faq' => 'faq'] as $route => $label)
                    <li><a href="{{ route($route) }}" class="text-gray-600 hover:text-brand-700">{{ __('site.nav.'.$label) }}</a></li>
                @endforeach
            </ul>
            <ul class="space-y-1.5">
                @foreach (['pages.contact' => 'contact', 'pages.privacy' => 'privacy', 'pages.terms' => 'terms', 'pages.refund' => 'refund'] as $route => $label)
                    <li><a href="{{ route($route) }}" class="text-gray-600 hover:text-brand-700">{{ __('site.nav.'.$label) }}</a></li>
                @endforeach
            </ul>
        </div>
        <p class="border-t border-gold-100 py-4 text-center text-xs text-gray-500">{{ __('app.common.copyright', ['year' => now()->year, 'brand' => __('app.brand')]) }}</p>
    </footer>
</body>
</html>
