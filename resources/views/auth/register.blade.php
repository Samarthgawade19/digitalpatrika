<x-layouts.auth :title="__('app.auth.register_title')" :subtitle="__('app.auth.register_subtitle')">
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <x-input name="name" :label="__('app.auth.name')" required autofocus autocomplete="name" maxlength="100" />
        <x-input name="email" type="email" :label="__('app.auth.email')" required autocomplete="username" />
        <x-input name="phone" type="tel" :label="__('app.auth.phone')" :hint="__('app.auth.phone_hint')" autocomplete="tel" inputmode="tel" maxlength="15" />
        <x-input name="password" type="password" :label="__('app.auth.password')" required autocomplete="new-password" />
        <x-input name="password_confirmation" type="password" :label="__('app.auth.password_confirmation')" required autocomplete="new-password" />

        <x-button class="w-full">{{ __('app.auth.register_button') }}</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        {{ __('app.auth.have_account') }}
        <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:underline">{{ __('app.nav.login') }}</a>
    </p>
</x-layouts.auth>
