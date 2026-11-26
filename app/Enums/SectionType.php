<?php

namespace App\Enums;

/**
 * Modular sections an invitation page is composed of.
 * Order of cases = default display order.
 */
enum SectionType: string
{
    case Hero = 'hero';
    case Couple = 'couple';
    case Introduction = 'introduction';
    case WeddingDate = 'wedding_date';
    case Countdown = 'countdown';
    case Events = 'events';
    case Venue = 'venue';
    case Map = 'map';
    case Family = 'family';
    case Gallery = 'gallery';
    case Video = 'video';
    case Music = 'music';
    case Message = 'message';
    case Rsvp = 'rsvp';
    case Footer = 'footer';

    public function label(): string
    {
        return __('enums.section_type.'.$this->value);
    }
}
