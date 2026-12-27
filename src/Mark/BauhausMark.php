<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Draw;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;

/**
 * Primitives snapped to a three by three grid: square, disc, quarter disc and right triangle,
 * in two colours.
 *
 * Every coordinate is an integer. The grid is cut at 33, 67 and 100 so the cells tile the
 * square exactly, and a rotation is baked into the corner a shape grows from rather than
 * written as a `transform`, which keeps the markup free of anything a renderer could
 * interpret differently.
 *
 * Each cell draws three bytes, in this order: the shape, the colour, the corner. A cell is
 * empty on two of seven shape values, so the ground shows through and the figure keeps some
 * air.
 */
final readonly class BauhausMark implements MarkInterface
{
    private const EDGES = [0, 33, 67, 100];

    private const SHAPES = ['none', 'none', 'square', 'disc', 'quarter', 'quarter', 'triangle'];

    public function name(): string
    {
        return 'bauhaus';
    }

    public function draw(string $identifier, Seed $seed, Palette $palette, Tone $tone): string
    {
        $draw = new Draw($seed->stream('mark'));
        $paths = [$palette->mark($tone) => '', $palette->accent($tone) => ''];
        $colours = array_keys($paths);
        $discs = [$colours[0] => [], $colours[1] => []];

        for ($row = 0; $row < 3; ++$row) {
            for ($column = 0; $column < 3; ++$column) {
                $shape = self::SHAPES[$draw->below(\count(self::SHAPES))];
                $colour = $colours[$draw->below(2)];
                $corner = $draw->below(4);

                $x = self::EDGES[$column];
                $y = self::EDGES[$row];
                $width = self::EDGES[$column + 1] - $x;
                $height = self::EDGES[$row + 1] - $y;

                if ('disc' === $shape) {
                    $discs[$colour][] = sprintf('<circle cx="%d" cy="%d" r="%d"/>', $x + intdiv($width, 2), $y + intdiv($height, 2), intdiv(min($width, $height), 2));

                    continue;
                }

                $paths[$colour] .= match ($shape) {
                    'square' => sprintf('M%d %dh%dv%dh-%dz', $x, $y, $width, $height, $width),
                    'quarter' => self::quarter($x, $y, $width, $height, $corner),
                    'triangle' => self::triangle($x, $y, $width, $height, $corner),
                    default => '',
                };
            }
        }

        $out = '';
        foreach ($colours as $colour) {
            if ('' !== $paths[$colour]) {
                $out .= sprintf('<path fill="%s" d="%s"/>', $colour, $paths[$colour]);
            }
            if ([] !== $discs[$colour]) {
                $out .= sprintf('<g fill="%s">%s</g>', $colour, implode('', $discs[$colour]));
            }
        }

        return $out;
    }

    /**
     * A quarter ellipse centred on one corner of the cell, spreading across it.
     */
    private static function quarter(int $x, int $y, int $width, int $height, int $corner): string
    {
        [$cx, $cy, $dx, $dy] = self::corner($x, $y, $width, $height, $corner);

        return sprintf('M%d %dL%d %dA%d %d 0 0 %d %d %dz', $cx, $cy, $cx + $dx, $cy, $width, $height, $dx * $dy > 0 ? 1 : 0, $cx, $cy + $dy);
    }

    private static function triangle(int $x, int $y, int $width, int $height, int $corner): string
    {
        [$cx, $cy, $dx, $dy] = self::corner($x, $y, $width, $height, $corner);

        return sprintf('M%d %dL%d %dL%d %dz', $cx, $cy, $cx + $dx, $cy, $cx, $cy + $dy);
    }

    /**
     * The corner point and the signed extent that points into the cell from it.
     *
     * @return array{int, int, int, int}
     */
    private static function corner(int $x, int $y, int $width, int $height, int $corner): array
    {
        return match ($corner) {
            0 => [$x, $y, $width, $height],
            1 => [$x + $width, $y, -$width, $height],
            2 => [$x + $width, $y + $height, -$width, -$height],
            default => [$x, $y + $height, $width, -$height],
        };
    }
}
