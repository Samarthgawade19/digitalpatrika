<x-layouts.admin :title="__('admin.settings.title')">
    <div class="grid max-w-4xl gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            @csrf
            @method('PUT')
            <h2 class="font-semibold">{{ __('admin.settings.support') }}</h2>
            <x-input name="support_phone" type="tel" :label="__('admin.settings.support_phone')" :value="$values['support.phone']" maxlength="20" />
            <x-input name="support_email" type="email" :label="__('admin.settings.support_email')" :value="$values['support.email']" maxlength="191" />
            <x-input name="support_whatsapp" :label="__('admin.settings.support_whatsapp')" :value="$values['support.whatsapp']" maxlength="20" placeholder="919876543210" />
            <x-textarea name="site_announcement" :label="__('admin.settings.announcement')" :value="$values['site.announcement']" rows="2" maxlength="300" lang="mr" />
            <x-button>{{ __('admin.common.save') }}</x-button>
        </form>

        <section class="space-y-3 rounded-xl border border-gray-200 bg-white p-5 text-sm shadow-sm">
            <h2 class="font-semibold">{{ __('admin.settings.mode') }}</h2>
            <p class="font-medium">{{ \App\Support\Features::selfService() ? __('admin.settings.mode_self_service') : __('admin.settings.mode_managed') }}</p>
            <ul class="space-y-1">
                @foreach (['SELF_SERVICE' => \App\Support\Features::selfService(), 'ONLINE_PAYMENTS' => \App\Support\Features::onlinePayments(), 'PLAN_LIMITS' => \App\Support\Features::planLimits(), 'EXPIRY_REMINDERS' => \App\Support\Features::expiryReminders()] as $flag => $on)
                    <li class="flex items-center justify-between gap-2"><code class="text-xs">{{ $flag }}</code><x-badge :color="$on ? 'green' : 'gray'">{{ $on ? __('admin.common.yes') : __('admin.common.no') }}</x-badge></li>
                @endforeach
            </ul>
            <p class="text-xs text-gray-500">{{ __('admin.settings.mode_hint') }}</p>
        </section>

        <section class="space-y-3 rounded-xl border border-gray-200 bg-white p-5 text-sm shadow-sm">
            <h2 class="font-semibold">{{ __('admin.settings.payments') }}</h2>
            <p><span class="text-gray-500">{{ __('admin.settings.gateway') }}:</span> <span class="font-medium capitalize">{{ $gatewayName }}</span>
                <x-badge :color="$gatewayConfigured ? 'green' : 'red'">{{ $gatewayConfigured ? __('admin.settings.gateway_ok') : __('admin.settings.gateway_missing') }}</x-badge></p>
            <p><span class="text-gray-500">{{ __('admin.settings.webhook_url') }}:</span><br><code class="break-all rounded bg-gray-100 px-1.5 py-0.5 text-xs">{{ $webhookUrl }}</code></p>
            <p class="text-xs text-gray-500">🔒 {{ __('admin.settings.secrets_note') }}</p>
        </section>
    </div>
</x-layouts.admin>
