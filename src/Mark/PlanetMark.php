<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Draw;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;

final readonly class PlanetMark implements MarkInterface
{
    public function name(): string
    {
        return 'planet';
    }

    public function draw(string $identifier, Seed $seed, Palette $palette, Tone $tone): string
    {
        $draw = new Draw($seed->stream('mark'));
        $surface = $draw->below(4);
        $rings = $draw->below(3);
        $tilt = $draw->below(2);
        $moons = $draw->below(3);
        $light = $draw->below(2);
        $sky = $draw->below(3);
        $pitch = $draw->below(3);

        [$body, $shade, $accent] = $palette->layers($tone);
        $day = Tone::Negative === $tone ? match ($surface) {
            0 => Palette::mix($palette->brightFrom, $body, 25),
            1 => Palette::mix($palette->from, $palette->to, 30),
            default => Palette::mix($body, $shade, 27),
        } : $body;
        $night = Palette::mix($day, $palette->darkTo, 51);
        $stars = $palette->mark($tone);
        $orbit = 0 !== $moons && (0 === $rings || (1 === $rings && 1 === $sky));
        [$back, $front] = self::rings($rings, $tilt, $pitch, $accent, $body, $shade);

        return '<g fill="none" stroke-linecap="round">'.self::sky($sky, $stars)
            .($orbit ? '<circle cx="50" cy="50" r="39" stroke="'.Palette::mix($palette->ground($tone)[0], $stars, 18).'" stroke-dasharray="2 3"/>' : '')
            .$back
            .'<circle cx="50" cy="50" r="29" fill="'.$day.'"/>'
            .self::shadow($light, $night)
            .self::surface($surface, $light, $day, $night, $shade, $palette->light, $accent)
            .'<circle cx="50" cy="50" r="28" stroke="'.Palette::mix($night, $palette->light, 32).'"/>'
            .$front
            .self::moons($moons, $sky, $body, $accent).'</g>';
    }

    private static function sky(int $sky, string $stars): string
    {
        [$points, $spark] = match ($sky) {
            0 => ['M11 26h0M34 14h0M12 70h0M29 87h0M30 90h0M84 88h0', 'M62 9q0 3 3 3-3 0-3 3 0-3-3-3 3 0 3-3'],
            1 => ['M14 13h0M56 12h0M15 47h0M19 82h0M91 68h0M66 86h0', 'M12 45q0 3 3 3-3 0-3 3 0-3-3-3 3 0 3-3'],
            default => ['M13 57h0M17 59h0M29 78h0M63 91h0M73 87h0M85 58h0', 'M30 82q0 3 3 3-3 0-3 3 0-3-3-3 3 0 3-3'],
        };

        return '<path stroke="'.Palette::mix($stars, '#7F7F7F', 35).'" stroke-width="1.6" d="'.$points.'"/><path fill="'.$stars.'" d="'.$spark.'"/>';
    }

    private static function moons(int $moons, int $sky, string $body, string $accent): string
    {
        if (0 === $moons) {
            return '';
        }

        [$first, $second] = match ($sky) {
            0 => ['cx="70" cy="16"', 'cx="30" cy="84"'],
            1 => ['cx="42" cy="88"', 'cx="85" cy="67"'],
            default => ['cx="30" cy="16"', 'cx="73" cy="82"'],
        };

        return '<circle '.$first.' r="3" fill="'.$accent.'"/>'
            .(2 === $moons ? '<circle '.$second.' r="3" fill="'.$body.'"/>' : '');
    }

    /** @return array{string, string} */
    private static function rings(int $rings, int $tilt, int $pitch, string $accent, string $body, string $shade): array
    {
        if (0 === $rings) {
            return ['', ''];
        }

        // Endpoints are diametrically opposite. The far arc goes under the disk, the near arc over it.
        [$x, $y, $angle, $ix, $iy] = match ($pitch) {
            0 => [39, 23, 31, 34, 20],
            1 => [45, 6, 8, 39, 5],
            default => [42, 16, 21, 37, 14],
        };
        $sign = $tilt ? 1 : -1;
        $outer = 2 === $rings ? Palette::mix($body, $shade, 17) : $accent;
        $arcs = [];
        foreach ([-1, 1] as $side) {
            $d = self::arc($side * $x, $side * $sign * $y, $sign * $angle, 12);
            $arc = '<path stroke="'.$outer.'" stroke-width="3.5" d="'.$d.'"/>';
            if (2 === $rings) {
                $d = self::arc($side * $ix, $side * $sign * $iy, $sign * $angle, 7);
                $arc .= '<path stroke="'.$shade.'" stroke-width="1.4" d="'.$d.'"/>';
            }
            $arcs[] = $arc;
        }

        return [$arcs[0], $arcs[1]];
    }

    private static function arc(int $x, int $y, int $angle, int $height): string
    {
        // A slightly short major radius lets SVG fit the ellipse to both integer endpoints.
        return sprintf('M%d %dA%d %d %d 0 1 %d %d', 50 + $x, 50 + $y, 12 === $height ? 44 : 39, $height, $angle, 50 - $x, 50 - $y);
    }

    private static function shadow(int $light, string $night): string
    {
        // Intersection of the globe with a second disk centred at (62, 56), or its mirror.
        $path = $light ? 'M31 28A29 29 0 0 0 57 78A29 29 0 0 0 31 28' : 'M69 28A29 29 0 0 1 43 78A29 29 0 0 1 69 28';

        return '<path fill="'.$night.'" d="'.$path.'"/>';
    }

    private static function surface(int $surface, int $light, string $day, string $night, string $shade, string $pale, string $accent): string
    {
        $cloud = Palette::mix($day, $pale, 50);
        $mist = Palette::mix($night, $cloud, 25);
        $rock = Palette::mix($night, '#000000', 19);

        return match ($surface) {
            0 => self::bands($light, $cloud, $mist, [
                [27, 33, 46, 32, 71, 30], [23, 40, 39, 39, 75, 36],
                [25, 64, 34, 63, 78, 56], [30, 71, 37, 70, 75, 64],
            ]).self::bands($light, $shade, $rock, [
                [21, 50, 34, 48, 78, 42], [22, 58, 33, 56, 79, 50],
            ]),
            1 => '<g fill="'.$rock.'"><circle cx="'.($light ? 56 : 44).'" cy="43" r="6"/><circle cx="'.($light ? 42 : 58).'" cy="56" r="8"/><circle cx="'.($light ? 39 : 61).'" cy="38" r="3"/></g>'
                .'<circle cx="'.($light ? 61 : 39).'" cy="62" r="4" fill="'.$mist.'"/>',
            2 => self::bands($light, $cloud, $mist, [
                [21, 48, 35, 45, 76, 38], [23, 60, 33, 58, 79, 51],
            ]).self::bands($light, $accent, Palette::mix($night, $accent, 26), [
                [21, 52, 34, 50, 78, 43], [22, 56, 33, 54, 79, 47],
            ]),
            default => '',
        };
    }

    /**
     * Each chord records the left limb, terminator and right limb. Split the stripe at
     * the terminator so the texture stays visible on both sides without transparency.
     *
     * @param list<array{int, int, int, int, int, int}> $chords Top and bottom edges in pairs
     */
    private static function bands(int $light, string $day, string $night, array $chords): string
    {
        $edges = [];
        foreach ($chords as [$left, $y, $cut, $cy, $right, $ry]) {
            if ($light) {
                [$left, $cut, $right] = [100 - $left, 100 - $cut, 100 - $right];
            }
            $edges[] = [$left.' '.$y, $cut.' '.$cy, $right.' '.$ry];
        }

        $arc = 'A29 29 0 0 '.(1 - $light).' ';
        $reverse = 'A29 29 0 0 '.$light.' ';
        $lit = '';
        $shaded = '';
        foreach (array_chunk($edges, 2) as [[$left, $cut, $right], [$leftEnd, $cutEnd, $rightEnd]]) {
            $lit .= 'M'.$left.'L'.$cut.$reverse.$cutEnd.'L'.$leftEnd.$arc.$left;
            $shaded .= 'M'.$cut.'L'.$right.$arc.$rightEnd.'L'.$cutEnd.$arc.$cut;
        }

        return '<path fill="'.$day.'" d="'.$lit.'"/><path fill="'.$night.'" d="'.$shaded.'"/>';
    }
}
