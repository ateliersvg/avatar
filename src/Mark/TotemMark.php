<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Draw;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;

/**
 * Four stacked bands, each symmetric about the vertical axis: a bar, a disc, a triangle, a
 * chevron or a pair of dots.
 *
 * A totem avoids the face on purpose. A procedural human face lands in the uncanny valley as
 * soon as it tries to be more than a hint, and `face` already spends that budget; stacked
 * symmetric bands read as a mask or a shield and carry no such risk.
 *
 * Each band draws two bytes, in this order: the shape, the colour. Bands are 18 units high
 * from y 14, so the whole figure stays inside the circle outline.
 */
final readonly class TotemMark implements MarkInterface
{
    private const TOP = 14;
    private const BAND = 18;
    private const BANDS = 4;

    public function name(): string
    {
        return 'totem';
    }

    public function draw(string $identifier, Seed $seed, Palette $palette, Tone $tone): string
    {
        $draw = new Draw($seed->stream('mark'));
        $colours = [$palette->mark($tone), $palette->accent($tone)];
        $out = '';

        for ($band = 0; $band < self::BANDS; ++$band) {
            $shape = $draw->below(5);
            $colour = $colours[$draw->below(2)];
            $y = self::TOP + $band * self::BAND;

            $out .= match ($shape) {
                0 => sprintf('<rect x="22" y="%d" width="56" height="12" fill="%s"/>', $y + 3, $colour),
                1 => sprintf('<circle cx="50" cy="%d" r="8" fill="%s"/>', $y + 9, $colour),
                2 => sprintf('<path d="M34 %dL50 %dL66 %dz" fill="%s"/>', $y + 16, $y + 2, $y + 16, $colour),
                3 => sprintf('<path d="M28 %dH38L50 %dL62 %dH72L50 %dz" fill="%s"/>', $y + 2, $y + 10, $y + 2, $y + 16, $colour),
                default => sprintf('<g fill="%s"><circle cx="34" cy="%d" r="6"/><circle cx="66" cy="%d" r="6"/></g>', $colour, $y + 9, $y + 9),
            };
        }

        return $out;
    }
}
