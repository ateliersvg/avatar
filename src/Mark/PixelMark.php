<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Draw;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;

/**
 * An eight by eight sprite, mirrored about its vertical axis, in two colours.
 *
 * It differs from `identicon` on purpose: a finer grid, two colours, and a figure that reads as
 * a creature rather than a block. Runs of one colour on a row merge into a single rectangle in
 * one path per colour, so the markup stays a few hundred bytes instead of one node per cell.
 *
 * Four columns by eight rows draw 32 bytes, one per cell, row by row. A cell is empty on three
 * of eight values, takes the mark colour on four and the accent on one. The grid is 64 units wide from x 18, which keeps its corners inside the circle.
 */
final readonly class PixelMark implements MarkInterface
{
    /** Three of eight empty, four of eight the mark colour, one of eight the accent. */
    private const VALUES = [0, 0, 0, 1, 1, 1, 1, 2];

    private const SIZE = 8;
    private const HALF = 4;
    private const CELL = 8;
    private const ORIGIN = 18;

    public function name(): string
    {
        return 'pixel';
    }

    public function draw(string $identifier, Seed $seed, Palette $palette, Tone $tone): string
    {
        $draw = new Draw($seed->stream('mark'));
        $colours = [1 => $palette->mark($tone), 2 => $palette->accent($tone)];
        $paths = [1 => '', 2 => ''];

        for ($row = 0; $row < self::SIZE; ++$row) {
            $cells = [];
            for ($column = 0; $column < self::HALF; ++$column) {
                $cells[$column] = self::VALUES[$draw->below(8)];
            }
            $line = [...$cells, ...array_reverse($cells)];

            $column = 0;
            while ($column < self::SIZE) {
                $value = $line[$column];
                if (0 === $value) {
                    ++$column;

                    continue;
                }

                $end = $column;
                while ($end + 1 < self::SIZE && $line[$end + 1] === $value) {
                    ++$end;
                }

                $paths[$value] .= sprintf('M%d %dh%dv%dh-%dz', self::ORIGIN + $column * self::CELL, self::ORIGIN + $row * self::CELL, ($end - $column + 1) * self::CELL, self::CELL, ($end - $column + 1) * self::CELL);
                $column = $end + 1;
            }
        }

        $out = '';
        foreach ($paths as $value => $path) {
            if ('' !== $path) {
                $out .= sprintf('<path fill="%s" d="%s"/>', $colours[$value], $path);
            }
        }

        return $out;
    }
}
