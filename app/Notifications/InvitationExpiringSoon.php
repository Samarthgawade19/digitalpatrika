<?php

namespace App\Notifications;

use App\Models\Invitation;
use App\Support\MarathiDate;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Reminder to renew/upgrade before the public invitation stops working.
 * Sent synchronously: it already runs inside the scheduled command, so it
 * must not depend on a queue worker being configured.
 */
class InvitationExpiringSoon extends Notification
{
    public function __construct(public Invitation $invitation) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $locale = $notifiable->locale ?? 'mr';
        $names = $this->invitation->brideDisplayName().' ❤ '.$this->invitation->groomDisplayName();

        return (new MailMessage)
            ->subject(__('notifications.expiring.subject', ['names' => $names], $locale))
            ->greeting(__('notifications.expiring.greeting', ['name' => $notifiable->name], $locale))
            ->line(__('notifications.expiring.line', [
                'names' => $names,
                'date' => MarathiDate::date($this->invitation->expires_at),
            ], $locale))
            ->action(__('notifications.expiring.action', [], $locale), route('invitations.upgrade', $this->invitation))
            ->line(__('notifications.expiring.footer', [], $locale));
    }
}
