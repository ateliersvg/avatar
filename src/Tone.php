<?php

declare(strict_types=1);

namespace Atelier\Avatar;

/**
 * A tone pairs a background with the colors used to draw the mark.
 * The same pair is used on every surface, regardless of the page theme.
 */
enum Tone: string
{
    case Pastel = 'pastel';
    case Vibrant = 'vibrant';
    case Negative = 'negative';
    case Bright = 'bright';

    /**
     * White strokes need slightly less ink to keep the counters of small faces open.
     */
    public function weight(): float
    {
        return self::Bright === $this ? 0.94 : 1.0;
    }
}
