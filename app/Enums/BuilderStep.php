<?php

namespace App\Enums;

/**
 * Steps of the invitation builder, in order.
 * `isAvailable()` is false for steps whose module is not implemented yet;
 * the UI shows them as "coming soon" instead of rendering fake forms.
 */
enum BuilderStep: string
{
    case Template = 'template';
    case Couple = 'couple';
    case Details = 'details';
    case Events = 'events';
    case Venue = 'venue';
    case Family = 'family';
    case Gallery = 'gallery';
    case Media = 'media';
    case Design = 'design';
    case Publish = 'publish';

    public function number(): int
    {
        return array_search($this, self::cases(), true) + 1;
    }

    public static function total(): int
    {
        return count(self::cases());
    }

    public function label(): string
    {
        return __('builder.steps.'.$this->value);
    }

    public function isAvailable(): bool
    {
        return in_array($this, [self::Template, self::Couple, self::Details, self::Design, self::Publish], true);
    }

    public function next(): ?self
    {
        return self::cases()[$this->number()] ?? null;
    }

    public function previous(): ?self
    {
        return $this->number() > 1 ? self::cases()[$this->number() - 2] : null;
    }

    /** Next step the customer can actually use (skips unavailable steps). */
    public function nextAvailable(): ?self
    {
        $step = $this->next();
        while ($step && ! $step->isAvailable()) {
            $step = $step->next();
        }

        return $step;
    }
}
