<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Draw;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;

final readonly class PlantMark implements MarkInterface
{
    public function name(): string
    {
        return 'plant';
    }

    public function draw(string $identifier, Seed $seed, Palette $palette, Tone $tone): string
    {
        $draw = new Draw($seed->stream('mark'));
        $species = $draw->below(9);
        $pot = new PlantPot($draw, $palette, $tone);
        $plant = match ($species) {
            0 => self::column($draw, $pot->leaf, $pot->shade, $pot->light, $pot->flower),
            1 => self::pear($draw, $pot->leaf, $pot->shade, $pot->light, $pot->flower),
            2 => self::rosette($draw, $pot->leaf, $pot->shade, $pot->light),
            3 => self::swords($draw, $pot->leaf, $pot->shade, $pot->light),
            4 => self::barrel($draw, $pot->leaf, $pot->shade, $pot->light, $pot->flower),
            5 => self::mound($draw, $pot->leaf, $pot->shade, $pot->light),
            6 => self::pilea($draw, $pot->leaf, $pot->shade, $pot->light),
            7 => self::calathea($draw, $pot->leaf, $pot->shade, $pot->light),
            default => self::monstera($draw, $pot->leaf, $pot->shade, $pot->light),
        };
        $trailing = 5 === $species ? self::strands($draw, $pot->leaf, $pot->shade, $pot->light) : '';

        return $pot->back.$plant.$pot->front.$trailing;
    }

    private static function flower(int $x, int $y, string $colour): string
    {
        return sprintf('<path stroke="%s" stroke-width="6" stroke-linecap="round" d="M%d %dh0m3 3h0m-3 3h0m-3-3h0"/><circle cx="%d" cy="%d" r="2" fill="#FFF2B0"/>', $colour, $x, $y - 3, $x, $y);
    }

    private static function column(Draw $draw, string $leaf, string $shade, string $light, string $flower): string
    {
        $arm = 31 + $draw->below(9);
        $left = 22 + $draw->below(6);
        $right = 74 + $draw->below(5);
        $out = '<g fill="none" stroke-width="10" stroke-linecap="round">'
            .'<path stroke="'.$leaf.'" d="M48 48H'.($left + 8).'q-8 0-8-8V'.$arm.'"/>'
            .'<path stroke="'.$shade.'" d="M53 41H'.($right - 8).'q8 0 8-8V'.(23 + $draw->below(7)).'"/></g>';
        $out .= '<path fill="'.$leaf.'" d="M40 60V28a10 10 0 0 1 20 0V60Z"/>'
            .'<path fill="'.$shade.'" d="M50 18a10 10 0 0 1 10 10V60H50Z"/>'
            .'<path stroke="'.$light.'" d="M45 27v31M'.$left.' '.$arm.'v6" stroke-width="2" stroke-linecap="round"/>'
            .'<path stroke="'.$leaf.'" d="M54 27v31M'.$right.' 28v6" stroke-width="2" stroke-linecap="round"/>'
            .'<path stroke="#FFEDB0" stroke-width="1.5" d="M37 30l4 2m18 0 4-2M37 39l4 2m18 0 4-2M37 49l4 2m18 0 4-2"/>';

        return $out.self::flower(47 + $draw->below(7), 17, $flower);
    }

    private static function pear(Draw $draw, string $leaf, string $shade, string $light, string $flower): string
    {
        $out = '<path fill="'.$shade.'" d="M38 60C34 31 61 27 62 60Z"/>';
        $out .= '<path fill="'.$leaf.'" d="M42 54C22 55 15 26 29 27Q44 27 42 54M55 55C54 37 75 24 78 35Q82 51 55 55"/>';
        $out .= '<path fill="'.$light.'" d="M49 45C33 38 35 15 46 15S60 35 49 45"/>';
        $out .= '<path fill="'.$shade.'" d="M55 42Q53 23 65 21C79 18 71 41 55 42"/>';
        $out .= '<path stroke="#FFF3BC" stroke-linecap="round" stroke-width="2.3" d="M28 34h0m6 3h0m-3 5h0M44 23h0m6 4h0m-5 5h0M62 29h0m4 3h0M71 38h0m-5 5h0M47 48h0m6 4h0"/>';

        return $out.self::flower($draw->below(2) ? 43 : 47, 15, $flower)
            .($draw->below(2) ? self::flower(68, 23, $flower) : self::flower(26, 28, $flower));
    }

    private static function rosette(Draw $draw, string $leaf, string $shade, string $light): string
    {
        // Draw the back row first. Each petal has a light and a shaded half.
        $out = '';
        $rows = [
            [[50, 15], [25, 23], [75, 23], [12, 39], [88, 39]],
            [[39, 25], [61, 25], [22, 46], [78, 46], [50, 35]],
        ];
        foreach ($rows as $i => $tips) {
            $left = '';
            $right = '';
            foreach ($tips as [$x, $y]) {
                $y += $draw->below(6);
                $mx = intdiv($x + 50, 2);
                $my = intdiv($y + 60, 2);
                $dx = intdiv(60 - $y, 2);
                $dy = intdiv($x - 50, 2);
                $left .= sprintf('M50 60Q%d %d %d %dZ', $mx - $dx, $my - $dy, $x, $y);
                $right .= sprintf('M50 60Q%d %d %d %dZ', $mx + $dx, $my + $dy, $x, $y);
            }
            $out .= sprintf('<path fill="%s" d="%s"/><path fill="%s" d="%s"/>', $i ? $light : $leaf, $left, $i ? $leaf : $shade, $right);
        }

        return $out;
    }

    private static function swords(Draw $draw, string $leaf, string $shade, string $light): string
    {
        $out = '';
        foreach ([[37, 25, 26], [63, 75, 23], [44, 37, 16], [56, 64, 15], [50, 49, 9]] as $i => [$x, $tip, $y]) {
            $y += $draw->below(8);
            $tip += $draw->below(5) - 2;
            $out .= sprintf('<path fill="%s" d="M%d 60Q%d 34 %d %dQ%d 34 %d 60Z"/>', $i < 2 ? $shade : $leaf, $x - 5, $x - 9, $tip, $y, $x + 9, $x + 5);
            $out .= sprintf('<path fill="%s" d="M%d 60Q%d 34 %d %dL%d 60Z"/>', $i < 2 ? $leaf : $light, $x - 5, $x - 9, $tip, $y, $x);
        }

        return $out;
    }

    private static function barrel(Draw $draw, string $leaf, string $shade, string $light, string $flower): string
    {
        $out = '<path fill="'.$leaf.'" d="M33 59C13 39 27 21 50 21S87 39 67 59Z"/>'
            .'<path fill="'.$shade.'" d="M50 21C73 21 87 39 67 59H50Z"/>'
            .'<g stroke-width="2.5" fill="none" stroke-linecap="round"><path stroke="'.$light.'" d="M40 26Q25 37 40 58M47 24Q40 38 47 58"/>'
            .'<path stroke="'.$leaf.'" d="M60 26Q75 37 60 58M53 24Q60 38 53 58"/></g>'
            .'<path stroke="#FFE5AA" stroke-width="2" d="M21 39l4 2m-2 8h4M79 39l-4 2m2 8h-4"/>';
        $count = $draw->below(3) + 1;
        $petals = '';
        $centres = '';
        for ($i = 0; $i < $count; ++$i) {
            $x = 50 + 11 * $i - intdiv(($count - 1) * 11, 2);
            $y = 20 + intdiv(abs($x - 50), 3);
            $petals .= sprintf('M%d %dh0m3 3h0m-3 3h0m-3-3h0', $x, $y - 3);
            $centres .= sprintf('M%d %dh0', $x, $y);
        }

        return $out.'<g stroke-linecap="round"><path stroke="'.$flower.'" stroke-width="6" d="'.$petals.'"/>'
            .'<path stroke="#FFF2B0" stroke-width="4" d="'.$centres.'"/></g>';
    }

    private static function mound(Draw $draw, string $leaf, string $shade, string $light): string
    {
        $tips = '';
        foreach ([[31, 44], [45, 37], [61, 40], [71, 46]] as [$x, $y]) {
            $tips .= sprintf('M%d %dh0', $x, $y - $draw->below(5));
        }

        return '<g stroke-linecap="round"><path stroke="'.$shade.'" stroke-width="18" d="M37 50h26"/>'
            .'<path stroke="'.$leaf.'" stroke-width="16" d="'.$tips.'"/>'
            .'<path stroke="'.$light.'" stroke-width="11" d="M24 49h0M41 49h0M57 50h0M76 49h0"/></g>';
    }

    private static function strands(Draw $draw, string $leaf, string $shade, string $light): string
    {
        // Round line caps turn each zero-length segment into a pearl.
        $pearls = ['', '', ''];
        foreach ([24, 39, 62, 75] as $i => $x) {
            $length = 3 + $draw->below(3);
            $sway = $i < 2 ? -1 : 1;
            for ($j = 0; $j < $length; ++$j) {
                $pearls[($j + $i) % 3] .= sprintf('M%d %dh0', $x + min($j, 2) * $sway, 51 + $j * 7);
            }
        }

        $out = '<g stroke-width="8" stroke-linecap="round">';
        foreach ([$leaf, $light, $shade] as $i => $colour) {
            $out .= '<path stroke="'.$colour.'" d="'.$pearls[$i].'"/>';
        }

        return $out.'</g>';
    }

    private static function pilea(Draw $draw, string $leaf, string $shade, string $light): string
    {
        $stems = '';
        $centres = '';
        $out = '';
        foreach ([[50, 19, 11], [30, 26, 10], [70, 25, 9], [22, 43, 9], [76, 43, 11], [42, 39, 12], [59, 48, 9]] as $i => [$x, $y, $r]) {
            $x += $draw->below(7) - 3;
            $y += $draw->below(5) - 2;
            $stems .= sprintf('M50 60Q50 %d %d %d', $y + 3, $x, $y);
            $colour = [$leaf, $light, $shade, $leaf, $light, $leaf, $shade][$i];
            $out .= sprintf('<circle cx="%d" cy="%d" r="%d" fill="%s"/>', $x, $y, $r, $colour);
            $centres .= sprintf('M%d %dh0', $x, $y + 1);
        }

        return '<path d="'.$stems.'" fill="none" stroke="'.$leaf.'" stroke-width="2.5"/>'.$out
            .'<path stroke="#E8EDB3" stroke-width="4" stroke-linecap="round" d="'.$centres.'"/>';
    }

    private static function monstera(Draw $draw, string $leaf, string $shade, string $light): string
    {
        $x = 46 + $draw->below(10);
        $y = 23 + $draw->below(6);
        $out = sprintf('<path d="M50 60Q49 35 26 33M51 60Q57 36 71 38M50 60L%d %d" fill="none" stroke="%s" stroke-width="2.5"/>', $x, $y, $leaf);
        $veins = '';
        foreach ([[$x, $y, $leaf, $shade], [25, 39, $light, $leaf], [72, 41, $leaf, $shade]] as [$cx, $cy, $a, $b]) {
            $out .= sprintf('<path fill="%s" d="M%d %dc-12-9-20 1-15 9l8 3-7 1q2 6 10 5l-4-6 7 6q14-3 15-11l-9 4 9-8c0-7-8-12-14-3Z"/>', $a, $cx, $cy - 9);
            $out .= sprintf('<path fill="%s" d="M%d %dq6-9 14-1l-9 8 9-4q-1 8-15 11Z"/>', $b, $cx, $cy - 9);
            $veins .= sprintf('M%d %dl-1 14', $cx, $cy - 7);
        }

        return $out.'<path stroke="#E3EEAC" stroke-width="1.5" d="'.$veins.'"/>';
    }

    private static function calathea(Draw $draw, string $leaf, string $shade, string $light): string
    {
        $out = '<path stroke="'.$leaf.'" stroke-width="2.5" d="M50 60L29 37M50 60L70 36M50 60V21"/>';
        $veins = '';
        foreach ([[49, 10, 52, 48], [16, 23, 45, 50], [83, 21, 54, 51], [21, 46, 48, 59], [77, 42, 51, 59]] as $i => [$x, $y, $u, $v]) {
            $y += $draw->below(6);
            $mx = intdiv($u + $x, 2);
            $my = intdiv($v + $y, 2);
            $dx = intdiv(($v - $y) * 3, 5);
            $dy = intdiv(($x - $u) * 3, 5);
            $out .= sprintf('<path fill="%s" d="M%d %dQ%d %d %d %dQ%d %d %d %d"/>', $i % 2 ? $light : $leaf, $x, $y, $mx - $dx, $my - $dy, $u, $v, $mx + $dx, $my + $dy, $x, $y);
            $out .= sprintf('<path fill="%s" d="M%d %dQ%d %d %d %dZ"/>', $i % 2 ? $leaf : $shade, $x, $y, $mx + $dx, $my + $dy, $u, $v);
            $veins .= sprintf('M%d %dL%d %d', $mx, $my, $u, $v);
        }

        return $out.'<path stroke="#E3EEAC" stroke-width="1.5" d="'.$veins.'"/>';
    }
}
