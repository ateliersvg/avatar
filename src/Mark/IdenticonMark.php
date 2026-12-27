<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;

/**
 * A five by five grid, mirrored about its vertical axis.
 *
 * Mirroring is what makes the result read as a figure rather than as noise, and it halves the
 * bytes needed: fifteen cells decide twenty-five. Each cell takes one byte of the `mark`
 * stream, in a fixed order, so adding a future parameter at the end of that stream leaves
 * every existing identicon untouched.
 *
 * The cells are square, sharp and touching. Rounding the corners and spacing the cells, which
 * the first version did, breaks the blocks apart and turns a figure into a scatter of dots.
 * Adjacent cells are meant to read as one shape.
 *
 * GitHub pads its grid by a twelfth, which works because its avatars are square. A circle
 * cuts the corners: with that padding a corner cell sits 56.6 units from the centre for a
 * radius of 50, so it gets sliced and the figure reads as a cropped flag. The grid is inset
 * to 15 instead, putting the far corner at 49.5, just inside. One geometry for every outline
 * is worth more than matching GitHub on the square ones.
 */
final readonly class IdenticonMark implements MarkInterface
{
    private const GRID = 5;
    private const COLUMNS = 3;
    private const CELL = 14.0;
    private const ORIGIN = 15.0;

    public function name(): string
    {
        return 'identicon';
    }

    public function draw(string $identifier, Seed $seed, Palette $palette, Tone $tone): string
    {
        $stream = $seed->stream('mark');
        $fill = $palette->mark($tone);
        $cells = [];

        for ($column = 0; $column < self::COLUMNS; ++$column) {
            for ($row = 0; $row < self::GRID; ++$row) {
                if (0 === $stream->byte($column * self::GRID + $row) % 2) {
                    continue;
                }

                // La colonne centrale est son propre miroir : l'emettre deux fois doublerait
                // le balisage pour un resultat identique.
                $mirror = self::GRID - 1 - $column;
                $columns = $column === $mirror ? [$column] : [$column, $mirror];

                foreach ($columns as $mirrored) {
                    $cells[] = sprintf(
                        '<rect x="%s" y="%s" width="14" height="14"/>',
                        self::number(self::ORIGIN + $mirrored * self::CELL),
                        self::number(self::ORIGIN + $row * self::CELL),
                    );
                }
            }
        }

        if ([] === $cells) {
            return '';
        }

        return sprintf('<g fill="%s">%s</g>', $fill, implode('', $cells));
    }

    /**
     * Trims the trailing zero of an integral value, so "13" rather than "13.0".
     */
    private static function number(float $value): string
    {
        return rtrim(rtrim(sprintf('%.1F', $value), '0'), '.');
    }
}
