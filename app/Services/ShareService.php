<?php

namespace App\Services;

use App\Models\Invitation;

/**
 * Builds share texts/links. The default WhatsApp message wording lives in
 * lang/mr/share.php; customers may replace it with their own text. The
 * invitation URL is always appended so it can never be lost.
 */
class ShareService
{
    public function whatsappMessage(Invitation $invitation): string
    {
        $body = trim((string) $invitation->share_message_mr) !== ''
            ? trim($invitation->share_message_mr)
            : __('share.default_message', [
                'bride' => $invitation->brideDisplayName(),
                'groom' => $invitation->groomDisplayName(),
            ], 'mr');

        return $body."\n\n".__('share.link_label', [], 'mr')."\n".$invitation->publicUrl();
    }

    /** wa.me link; the text is percent-encoded (UTF-8) so Marathi and emoji survive. */
    public function whatsappUrl(Invitation $invitation): string
    {
        return 'https://wa.me/?text='.rawurlencode($this->whatsappMessage($invitation));
    }
}
