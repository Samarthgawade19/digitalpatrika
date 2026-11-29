<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Business-mode switches (config/nimantran.php → features), read at runtime so
 * they can be changed in .env without code changes.
 */
final class Features
{
    public static function selfService(): bool
    {
        return (bool) config('nimantran.features.self_service');
    }

    public static function onlinePayments(): bool
    {
        return (bool) config('nimantran.features.online_payments');
    }

    public static function planLimits(): bool
    {
        return (bool) config('nimantran.features.plan_limits');
    }

    public static function expiryReminders(): bool
    {
        return (bool) config('nimantran.features.expiry_reminders');
    }

    /** WhatsApp number customers order on (Admin → Settings), digits only. */
    public static function orderWhatsapp(): ?string
    {
        $number = preg_replace('/\D/', '', (string) Setting::get('support.whatsapp', config('nimantran.support.whatsapp')));

        return $number !== '' ? $number : null;
    }

    /** wa.me link with a prefilled Marathi order message, or the contact page if no number is set. */
    public static function orderUrl(?string $template = null, ?string $plan = null): string
    {
        $number = self::orderWhatsapp();
        if (! $number) {
            return route('pages.contact');
        }

        $text = match (true) {
            $template !== null => __('order.message_template', ['template' => $template], 'mr'),
            $plan !== null => __('order.message_plan', ['plan' => $plan], 'mr'),
            default => __('order.message_general', [], 'mr'),
        };

        return 'https://wa.me/'.$number.'?text='.rawurlencode($text);
    }
}
