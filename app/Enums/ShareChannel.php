<?php

namespace App\Enums;

enum ShareChannel: string
{
    case Whatsapp = 'whatsapp';
    case Copy = 'copy';
    case Qr = 'qr';
    case Facebook = 'facebook';
    case Other = 'other';
}
