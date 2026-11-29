<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Payments\PaymentGateway;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Business settings editable by admins. Secrets (payment keys, DB, mail) are
 * deliberately NOT editable here: they live only in .env.
 */
class SettingController extends Controller
{
    public const KEYS = ['support.phone', 'support.email', 'support.whatsapp', 'site.announcement'];

    public function edit(PaymentGateway $gateway): View
    {
        return view('admin.settings.edit', [
            'values' => collect(self::KEYS)->mapWithKeys(fn ($k) => [$k => Setting::get($k, config('nimantran.'.$k))]),
            'gatewayName' => $gateway->name(),
            'gatewayConfigured' => $gateway->isConfigured(),
            'webhookUrl' => route('webhooks.payment', $gateway->name()),
        ]);
    }

    public function update(Request $request, ActivityLogger $activity): RedirectResponse
    {
        $data = $request->validate([
            'support_phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'support_email' => ['nullable', 'email', 'max:191'],
            'support_whatsapp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+]+$/'],
            'site_announcement' => ['nullable', 'string', 'max:300'],
        ]);

        foreach (self::KEYS as $key) {
            Setting::put($key, $data[str_replace('.', '_', $key)] ?? null, 'string', explode('.', $key)[0]);
        }
        $activity->log('admin.settings_updated', null, ['keys' => self::KEYS]);

        return back()->with('success', __('admin.common.saved'));
    }
}
