<?php

namespace App\Enums;

enum InvitationStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Unpublished = 'unpublished';
    case Suspended = 'suspended';

    public function label(): string
    {
        return __('enums.invitation_status.'.$this->value);
    }

    /** Tailwind badge colour keyword used by dashboard views. */
    public function color(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Published => 'green',
            self::Unpublished => 'amber',
            self::Suspended => 'red',
        };
    }
}
