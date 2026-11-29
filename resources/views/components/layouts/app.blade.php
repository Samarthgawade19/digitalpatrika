@props(['title' => null])
@php($user = auth()->user())
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-head :title="$title" />
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-800 antialiased">
    <header x-data="{ open: false }" class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="font-display text-xl text-brand-800">{{ __('app.brand') }}</a>
                <nav class="hidden gap-5 text-sm md:flex">
                    <a href="{{ route('dashboard') }}" @class(['font-semibold text-brand-700' => request()->routeIs('dashboard'), 'hover:text-brand-700'])>{{ __('app.nav.dashboard') }}</a>
                    <a href="{{ route('invitations.index') }}" @class(['font-semibold text-brand-700' => request()->routeIs('invitations.*'), 'hover:text-brand-700'])>{{ __('app.nav.my_invitations') }}</a>
                    @if (\App\Support\Features::onlinePayments())
                        <a href="{{ route('orders.index') }}" @class(['font-semibold text-brand-700' => request()->routeIs('orders.*'), 'hover:text-brand-700'])>{{ __('billing.my_orders') }}</a>
                    @endif
                    <a href="{{ route('profile.edit') }}" @class(['font-semibold text-brand-700' => request()->routeIs('profile.*'), 'hover:text-brand-700'])>{{ __('app.nav.profile') }}</a>
                    @if ($user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-700">{{ __('app.nav.admin') }}</a>
                    @endif
                </nav>
            </div>
            <div class="hidden items-center gap-4 md:flex">
                <x-locale-switcher />
                <span class="text-sm text-gray-600">{{ $user->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-gray-500 hover:text-brand-700">{{ __('app.nav.logout') }}</button>
                </form>
            </div>
            <button type="button" class="rounded-md p-2 md:hidden" @click="open = !open" :aria-expanded="open" aria-controls="app-mobile-nav">
                <span class="sr-only">{{ __('app.nav.menu') }}</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
        <nav id="app-mobile-nav" x-show="open" x-cloak class="space-y-3 border-t border-gray-100 px-4 py-4 text-sm md:hidden">
            <a href="{{ route('dashboard') }}" class="block">{{ __('app.nav.dashboard') }}</a>
            <a href="{{ route('invitations.index') }}" class="block">{{ __('app.nav.my_invitations') }}</a>
            @if (\App\Support\Features::onlinePayments())
                <a href="{{ route('orders.index') }}" class="block">{{ __('billing.my_orders') }}</a>
            @endif
            <a href="{{ route('profile.edit') }}" class="block">{{ __('app.nav.profile') }}</a>
            @if ($user->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block">{{ __('app.nav.admin') }}</a>
            @endif
            <x-locale-switcher />
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-gray-500">{{ __('app.nav.logout') }}</button>
            </form>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-6 sm:py-8">
        <x-flash />
        {{ $slot }}
    </main>
</body>
</html>
