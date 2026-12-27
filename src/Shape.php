<?php

declare(strict_types=1);

namespace Atelier\Avatar;

/**
 * The outline the ground is cut to, drawn in the 100 by 100 user space.
 *
 * Pure geometry, no dependency. `Blob`, which derives its outline from the seed, waits on
 * `atelier/field` and is out of the first release.
 *
 * The three read as three at a glance, which is the only reason to offer more than one. The
 * squircle sits between the circle and the rounded square, so the rounded square has to stay
 * visibly square: at a radius of 26 it was indistinguishable from the squircle at avatar
 * sizes, which made the choice invisible and therefore pointless.
 */
enum Shape: string
{
    case Circle = 'circle';
    case Squircle = 'squircle';
    case Rounded = 'rounded';

    /**
     * The element used inside a `<clipPath>`.
     */
    public function element(): string
    {
        return match ($this) {
            self::Circle => '<circle cx="50" cy="50" r="50"/>',
            self::Rounded => '<rect width="100" height="100" rx="18"/>',
            self::Squircle => sprintf('<path d="%s"/>', self::superellipse()),
        };
    }

    /**
     * A superellipse of exponent 4, sampled at 72 points.
     *
     * Sampling rather than fitting Bezier arcs keeps the path honest at any size and costs a
     * few hundred bytes, which the optimizer collapses.
     */
    private static function superellipse(): string
    {
        $points = [];
        for ($i = 0; $i < 72; ++$i) {
            $t = 2 * M_PI * $i / 72;
            $cos = cos($t);
            $sin = sin($t);
            $points[] = sprintf(
                '%s%.2F %.2F',
                0 === $i ? 'M' : 'L',
                50 + 50 * ($cos < 0 ? -1 : 1) * abs($cos) ** 0.5,
                50 + 50 * ($sin < 0 ? -1 : 1) * abs($sin) ** 0.5,
            );
        }

        return implode(' ', $points).' Z';
    }
}
