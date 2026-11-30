<x-layouts.auth :title="__('app.auth.login_title')" :subtitle="__('app.auth.login_subtitle')">
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <x-input name="email" type="text" :label="__('app.auth.login_id')" required autofocus autocomplete="username" autocapitalize="none" spellcheck="false" />
        <x-input name="password" type="password" :label="__('app.auth.password')" required autocomplete="current-password" />

        <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-brand-700 focus:ring-brand-500">
                {{ __('app.auth.remember') }}
            </label>
            <a href="{{ route('password.request') }}" class="text-brand-700 hover:underline">{{ __('app.auth.forgot') }}</a>
        </div>

        <x-button class="w-full">{{ __('app.auth.login_button') }}</x-button>
    </form>

    @if (\App\Support\Features::selfService())
        <p class="mt-6 text-center text-sm text-gray-600">
            {{ __('app.auth.no_account') }}
            <a href="{{ route('register') }}" class="font-semibold text-brand-700 hover:underline">{{ __('app.nav.register') }}</a>
        </p>
    @endif
</x-layouts.auth>
