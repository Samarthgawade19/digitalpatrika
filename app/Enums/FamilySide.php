<?php

namespace App\Enums;

enum FamilySide: string
{
    case Bride = 'bride';
    case Groom = 'groom';

    public function label(): string
    {
        return __('enums.family_side.'.$this->value);
    }
}
