@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-head :title="$title" />
    <meta name="robots" content="noindex, nofollow">
</head>
<body class="min-h-screen bg-gray-100 font-sans text-gray-800 antialiased" x-data="{ sidebar: false }">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside id="admin-sidebar" :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 w-60 transform overflow-y-auto bg-brand-900 text-brand-50 transition lg:static lg:translate-x-0">
            <div class="px-5 py-5">
                <a href="{{ route('admin.dashboard') }}" class="font-display text-lg text-gold-300">{{ __('app.brand') }}</a>
                <p class="text-xs text-brand-200">{{ __('app.nav.admin') }}</p>
            </div>
            <nav class="space-y-0.5 px-3 pb-6 text-sm">
                @foreach ([
                    ['admin.dashboard', 'admin.dashboard', 'dashboard'],
                    ['admin.users.index', 'admin.users.*', 'users'],
                    ['admin.invitations.index', 'admin.invitations.*', 'invitations'],
                    ...(\App\Support\Features::onlinePayments() ? [
                        ['admin.orders.index', 'admin.orders.*', 'orders'],
                        ['admin.payments.index', 'admin.payments.*', 'payments'],
                    ] : []),
                    ['admin.plans.index', 'admin.plans.*', 'plans'],
                    ...(\App\Support\Features::onlinePayments() ? [['admin.coupons.index', 'admin.coupons.*', 'coupons']] : []),
                    ['admin.templates.index', 'admin.templates.*', 'templates'],
                    ['admin.music.index', 'admin.music.*', 'media'],
                    ['admin.reports.index', 'admin.reports.*', 'reports'],
                    ['admin.activity.index', 'admin.activity.*', 'activity'],
                    ['admin.settings.edit', 'admin.settings.*', 'settings'],
                ] as [$route, $pattern, $label])
                    <a href="{{ route($route) }}" @class([
                        'block rounded-md px-3 py-2',
                        'bg-brand-700 text-white' => request()->routeIs($pattern),
                        'hover:bg-brand-800' => ! request()->routeIs($pattern),
                    ])>{{ __('admin.nav.'.$label) }}</a>
                @endforeach
                <a href="{{ route('home') }}" class="mt-4 block rounded-md px-3 py-2 text-brand-200 hover:bg-brand-800">↗ {{ __('admin.nav.site') }}</a>
            </nav>
        </aside>
        <div x-show="sidebar" x-cloak @click="sidebar = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between border-b border-gray-200 bg-white px-4 py-3">
                <button type="button" class="rounded-md p-2 lg:hidden" @click="sidebar = true" aria-controls="admin-sidebar">
                    <span class="sr-only">{{ __('app.nav.menu') }}</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-lg font-semibold">{{ $title }}</h1>
                <div class="flex items-center gap-3">
                    <x-locale-switcher class="hidden sm:inline-flex" />
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-gray-500 hover:text-brand-700">{{ __('app.nav.logout') }}</button>
                    </form>
                </div>
            </header>
            <main class="flex-1 p-4 sm:p-6">
                <x-flash />
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
