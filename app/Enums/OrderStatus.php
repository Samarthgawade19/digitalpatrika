<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';

    public function label(): string
    {
        return __('enums.order_status.'.$this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::Paid => 'green',
            self::Pending => 'amber',
            self::Failed, self::Cancelled => 'red',
            self::Refunded => 'blue',
        };
    }

    /** Allowed state machine transitions. */
    public function canTransitionTo(self $next): bool
    {
        return in_array($next, match ($this) {
            self::Pending => [self::Paid, self::Failed, self::Cancelled],
            self::Failed => [self::Paid, self::Cancelled],
            self::Paid => [self::Refunded],
            self::Cancelled, self::Refunded => [],
        }, true);
    }
}
