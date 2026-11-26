<x-layouts.auth :title="__('app.auth.forgot_title')" :subtitle="__('app.auth.forgot_subtitle')">
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <x-input name="email" type="email" :label="__('app.auth.email')" required autofocus autocomplete="username" />
        <x-button class="w-full">{{ __('app.auth.send_link') }}</x-button>
    </form>

    <p class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" class="text-brand-700 hover:underline">{{ __('app.auth.back_to_login') }}</a>
    </p>
</x-layouts.auth>
