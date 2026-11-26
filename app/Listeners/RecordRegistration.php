<?php

namespace App\Listeners;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Registered;

class RecordRegistration
{
    public function __construct(private ActivityLogger $logger) {}

    public function handle(Registered $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->logger->log('auth.registered', $event->user, ['email' => $event->user->email], $event->user);
    }
}
