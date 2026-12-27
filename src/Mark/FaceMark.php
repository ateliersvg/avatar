<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;

/**
 * A face, assembled from parts the seed chooses independently.
 *
 * Vaguely a face, deliberately. Two marks above, one below, on the axis a face would use, is
 * enough for the eye to read a character; drawing pupils, a nose and ears would make a cartoon,
 * and a cartoon whose fixed parts are the large ones reads as one picture repeated however much
 * its details move. Every feature here carries weight, so a change to any of them changes what
 * the row looks like rather than only what it contains.
 *
 * Five features, each from its own byte, in declaration order:
 *
 *     eyes      5 variants   byte 0
 *     spacing   3 variants   byte 1
 *     mouth     6 variants   byte 2
 *     brow      4 variants   byte 3
 *     detail    3 variants   byte 4
 *
 * 1080 combinations, times ten hues and three outlines. Adding a sixth feature takes byte 5
 * and leaves every avatar already rendered untouched, which is the property the named streams
 * exist for.
 *
 * Strokes are wide and few on purpose. This mark does not carry 24 pixels the way an identicon
 * does: at that size the parts merge. It earns its place at 40 and above, and
 * {@see IdenticonMark} is the one to use in a dense list.
 */
final readonly class FaceMark implements MarkInterface
{
    private const EYE_Y = 44.0;
    private const MOUTH_Y = 66.0;
    private const BROW_Y = 25.0;
    private const STROKE = 5.0;

    public function name(): string
    {
        return 'face';
    }

    public function draw(string $identifier, Seed $seed, Palette $palette, Tone $tone): string
    {
        $stream = $seed->stream('mark');
        $spacing = [14.0, 17.5, 21.0][$stream->byte(1) % 3];

        $fill = $palette->mark($tone);
        $weight = $tone->weight();
        $parts = [
            $this->eyes($stream->byte(0) % 5, $spacing, $fill, $weight),
            $this->mouth($stream->byte(2) % 6, $weight),
            $this->brow($stream->byte(3) % 4, $spacing, $weight),
            $this->detail($stream->byte(4) % 3, $spacing, $weight),
        ];

        return sprintf(
            '<g fill="none" stroke="%s" stroke-width="%s" stroke-linecap="round" stroke-linejoin="round">%s</g>',
            $fill,
            self::number(self::STROKE * $weight),
            implode('', array_filter($parts)),
        );
    }

    private function eyes(int $variant, float $spacing, string $fill, float $weight): string
    {
        $left = 50 - $spacing;
        $right = 50 + $spacing;
        $y = self::EYE_Y;
        $n = self::number(...);

        return match ($variant) {
            // Dots. Filled, with the colour written out rather than inherited: `currentColor`
            // would take whatever the host page sets, which is one more thing the package does
            // not decide.
            0 => sprintf(
                '<circle cx="%s" cy="%s" r="4.5" fill="%s" stroke="none"/><circle cx="%s" cy="%s" r="4.5" fill="%s" stroke="none"/>',
                $n($left), $n($y), $fill, $n($right), $n($y), $fill,
            ),
            // Tall ovals.
            1 => sprintf(
                '<ellipse cx="%s" cy="%s" rx="3.8" ry="6" fill="%s" stroke="none"/><ellipse cx="%s" cy="%s" rx="3.8" ry="6" fill="%s" stroke="none"/>',
                $n($left), $n($y), $fill, $n($right), $n($y), $fill,
            ),
            // Closed and happy, curving up.
            2 => sprintf(
                '<path d="M%s,%s q5.5,-7 11,0 M%s,%s q5.5,-7 11,0"/>',
                $n($left - 5.5), $n($y + 3), $n($right - 5.5), $n($y + 3),
            ),
            // Closed and calm, curving down.
            3 => sprintf(
                '<path d="M%s,%s q5.5,6 11,0 M%s,%s q5.5,6 11,0"/>',
                $n($left - 5.5), $n($y - 2), $n($right - 5.5), $n($y - 2),
            ),
            // Rings, drawn thinner so the hole survives.
            default => sprintf(
                '<circle cx="%s" cy="%s" r="5.5" stroke-width="%s"/><circle cx="%s" cy="%s" r="5.5" stroke-width="%s"/>',
                $n($left), $n($y), $n(3.5 * $weight), $n($right), $n($y), $n(3.5 * $weight),
            ),
        };
    }

    private function mouth(int $variant, float $weight): string
    {
        $y = self::MOUTH_Y;
        $n = self::number(...);

        return match ($variant) {
            // Small smile.
            0 => sprintf('<path d="M42,%s q8,8 16,0"/>', $n($y - 1)),
            // Wide smile.
            1 => sprintf('<path d="M35,%s q15,14 30,0"/>', $n($y - 3)),
            // Open smile: a half disc, closed along its top.
            2 => sprintf('<path d="M38,%s h24 a12,12 0 0 1 -24,0 z" stroke-width="%s"/>', $n($y - 4), $n(3.5 * $weight)),
            // Smirk, higher on the right.
            3 => sprintf('<path d="M39,%s q10,6 22,-3"/>', $n($y + 1)),
            // Cat: two small arcs side by side.
            4 => sprintf('<path d="M38,%s q6,7 12,0 q6,7 12,0"/>', $n($y - 2)),
            // Short and level.
            default => sprintf('<path d="M43,%s H57"/>', $n($y)),
        };
    }

    private function brow(int $variant, float $spacing, float $weight): string
    {
        $left = 50 - $spacing;
        $right = 50 + $spacing;
        $y = self::BROW_Y;
        $n = self::number(...);
        $w = $n(4 * $weight);

        return match ($variant) {
            0 => '',
            // Soft arches over both eyes.
            1 => sprintf(
                '<path d="M%s,%s q6,-5 12,0 M%s,%s q6,-5 12,0" stroke-width="%s"/>',
                $n($left - 6), $n($y + 2), $n($right - 6), $n($y + 2), $w,
            ),
            // One brow lifted, which reads as curious.
            2 => sprintf(
                '<path d="M%s,%s H%s M%s,%s q6,-6 12,-1" stroke-width="%s"/>',
                $n($left - 6), $n($y + 3), $n($left + 6), $n($right - 6), $n($y + 2), $w,
            ),
            // Short and level.
            default => sprintf(
                '<path d="M%s,%s H%s M%s,%s H%s" stroke-width="%s"/>',
                $n($left - 5), $n($y), $n($left + 5), $n($right - 5), $n($y), $n($right + 5), $w,
            ),
        };
    }

    /**
     * The one asymmetric part, so two faces sharing every other feature still differ.
     */
    private function detail(int $variant, float $spacing, float $weight): string
    {
        $n = self::number(...);
        // Keep the cheeks clear of the widest smile even when the eyes are close together.
        $spacing = max(20.0, $spacing);

        return match ($variant) {
            0 => '',
            // Blush: two short slanted strokes under each eye.
            1 => sprintf(
                '<path d="M%s,%s l3,-4 M%s,%s l3,-4 M%s,%s l3,-4 M%s,%s l3,-4" stroke-width="%s"/>',
                $n(50 - $spacing - 9), $n(self::EYE_Y + 17),
                $n(50 - $spacing - 4), $n(self::EYE_Y + 17),
                $n(50 + $spacing + 2), $n(self::EYE_Y + 17),
                $n(50 + $spacing + 7), $n(self::EYE_Y + 17),
                $n(3 * $weight),
            ),
            // A curl on top of the head.
            default => sprintf('<path d="M50,%s q-1,-5 4,-7" stroke-width="%s"/>', $n(self::BROW_Y - 8), $n(3.5 * $weight)),
        };
    }

    private static function number(float $value): string
    {
        return rtrim(rtrim(sprintf('%.1F', $value), '0'), '.');
    }
}
