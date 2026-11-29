<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Created = 'created';
    case Authorized = 'authorized';
    case Captured = 'captured';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function label(): string
    {
        return __('enums.payment_status.'.$this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::Captured => 'green',
            self::Created, self::Authorized => 'amber',
            self::Failed => 'red',
            self::Refunded => 'blue',
        };
    }

    public function isSuccessful(): bool
    {
        return $this === self::Captured;
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, match ($this) {
            self::Created => [self::Authorized, self::Captured, self::Failed],
            self::Authorized => [self::Captured, self::Failed],
            self::Captured => [self::Refunded],
            self::Failed, self::Refunded => [],
        }, true);
    }
}
