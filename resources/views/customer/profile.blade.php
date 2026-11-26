<x-layouts.app :title="__('app.profile.title')">
    <h1 class="mb-6 text-2xl font-semibold text-gray-900">{{ __('app.profile.title') }}</h1>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="font-semibold">{{ __('app.profile.info') }}</h2>
            <p class="mb-4 text-sm text-gray-500">{{ __('app.profile.info_hint') }}</p>
            <form method="POST" action="{{ route('user-profile-information.update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <x-input name="name" bag="updateProfileInformation" :label="__('app.auth.name')" :value="$user->name" required maxlength="100" />
                <x-input name="email" type="email" bag="updateProfileInformation" :label="__('app.auth.email')" :value="$user->email" required />
                <x-input name="phone" type="tel" bag="updateProfileInformation" :label="__('app.auth.phone')" :value="$user->phone" inputmode="tel" maxlength="15" />
                <x-button>{{ __('app.profile.save') }}</x-button>
            </form>
        </section>

        <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="font-semibold">{{ __('app.profile.password') }}</h2>
            <p class="mb-4 text-sm text-gray-500">{{ __('app.profile.password_hint') }}</p>
            <form method="POST" action="{{ route('user-password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <x-input name="current_password" type="password" bag="updatePassword" :label="__('app.profile.current_password')" required autocomplete="current-password" />
                <x-input name="password" id="new_password" type="password" bag="updatePassword" :label="__('app.profile.new_password')" required autocomplete="new-password" />
                <x-input name="password_confirmation" id="new_password_confirmation" type="password" bag="updatePassword" :label="__('app.auth.password_confirmation')" required autocomplete="new-password" />
                <x-button>{{ __('app.profile.save') }}</x-button>
            </form>
        </section>
    </div>
</x-layouts.app>
