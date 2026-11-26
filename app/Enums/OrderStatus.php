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
