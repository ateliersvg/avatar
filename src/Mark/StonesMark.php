<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Draw;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;

final readonly class StonesMark implements MarkInterface
{
    public function name(): string
    {
        return 'stones';
    }

    public function draw(string $identifier, Seed $seed, Palette $palette, Tone $tone): string
    {
        $rng = new Draw($seed->stream('mark'));
        $bg = $palette->ground($tone)[0];
        $pale = Tone::Pastel === $tone || Tone::Vibrant === $tone;
        $ink = $pale ? $palette->ink : $palette->light;
        [$body, , $accent] = $palette->layers(Tone::Negative);
        $accent = $rng->below(2) ? $accent : $body;
        $slate = Palette::mix('#73838E', $palette->from, 32);
        $dark = Palette::mix($palette->ink, $slate, 56);
        $chalk = $pale ? Palette::mix('#F1E9DD', $slate, 35) : Palette::mix('#FFF2D7', $palette->light, 46);
        $colours = match ($rng->below(4)) {
            0 => [$slate, $chalk, $dark, $accent],
            1 => [$slate, $dark, $accent, $chalk],
            2 => [$dark, $accent, $chalk, $slate],
            default => [$dark, $chalk, $accent, $slate],
        };
        $stones = match ($rng->below(5)) {
            0 => [[34, 11], [25, 9], [19, 8], [11, 7]],
            1 => [[32, 13], [22, 10], [14, 10]],
            2 => [[35, 11], [23, 12], [16, 10]],
            3 => [[30, 12], [25, 7], [16, 10], [10, 6]],
            default => [[35, 13], [27, 10], [17, 10]],
        };
        $vein = $rng->below(2);
        if (3 === \count($stones) && $colours[3] === $accent) {
            $colours[2] = $accent;
        }
        $out = '<g fill="none" stroke="'.Palette::mix($bg, $ink, 24).'" stroke-width=".6">';
        for ($i = 0; $i < 3; ++$i) {
            $out .= sprintf('<ellipse cx="50" cy="81" rx="%d" ry="%d"/>', 33 + 14 * $i, 7 + 6 * $i);
        }
        $out .= '</g><ellipse cx="50" cy="81" rx="29" ry="4" fill="'.Palette::mix($bg, '#060912', 36).'"/>';
        $base = 82;
        foreach ($stones as $i => [$radius, $height]) {
            $x = 50 + (0 === $i ? 0 : $rng->below(13) - 6);
            $y = $base - $height;
            $out .= self::pebble($rng, $x, $y, $radius + $rng->below(5) - 2, $height, $colours[$i], $i === $vein, 0 === $i);
            $base = $y - $height + 1;
        }

        return $out;
    }

    private static function pebble(Draw $rng, int $x, int $y, int $r, int $h, string $stone, bool $vein, bool $base): string
    {
        $left = $x - $r;
        $right = $x + $r;
        $top = $y - $h;
        $foot = $y + $h;
        $tilt = $base ? 0 : $rng->below(5) - 2;
        $ly = $y + $tilt + 1;
        $ry = $y - $tilt;
        $peak = $x + $rng->below(7) - 3;
        $a = $x - intdiv($r * (6 + $rng->below(3)), 10);
        $b = $x + intdiv($r * (6 + $rng->below(3)), 10);
        $upper = sprintf('M%d %dC%d %d %d %d %d %dC%d %d %d %d %d %d',
            $left, $ly, $left, $top + intdiv($h, 3), $a, $top, $peak, $top,
            $b, $top, $right, $top + intdiv($h, 3), $right, $ry);
        $lower = sprintf('C%d %d %d %d %d %dC%d %d %d %d %d %dZ',
            $right, $foot - 2, $b, $foot, $x, $foot,
            $a, $foot, $left, $foot - 2, $left, $ly);
        $shadow = Palette::mix($stone, '#101725', 37);
        $light = Palette::mix($stone, '#FFFBEF', 43);
        $out = sprintf('<path fill="%s" d="%sQ%d %d %d %dZ"/>', $stone, $upper, $x - 5, $foot + intdiv($h, 4) + 1, $left, $ly);
        $out .= sprintf('<path fill="%s" d="M%d %dQ%d %d %d %d%s"/>', $shadow, $left, $ly, $x - 5, $foot + intdiv($h, 4), $right, $ry, $lower);
        if ($vein) {
            $out .= sprintf('<path fill="%s" d="M%d %dC%d %d %d %d %d %dC%d %d %d %d %d %d"/>',
                Palette::mix($stone, '#FFF7DE', 65), $left, $ly, $a, $y - $h, $x, $y + 3, $right, $ry, $x, $y + 6, $a, $y - $h + 5, $left, $ly);
        } else {
            $out .= sprintf('<path fill="%s" d="M%d %dQ%d %d %d %dQ%d %d %d %d"/>', $light, $a + 1, $y - 2, $a + 4, $top + 1, $x + 2, $top + 2, $a + 6, $top + 3, $a + 1, $y - 2);
            if ($base) {
                $out .= sprintf('<path fill="%s" d="M%d %dh2v2h-2zm4-2h1v1h-1zm0 4h2v1h-2z"/>', $shadow, $b - 7, $y);
            }
        }

        return $out;
    }
}
