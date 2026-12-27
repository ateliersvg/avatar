<?php

declare(strict_types=1);

namespace Atelier\Avatar;

use Atelier\Avatar\Exception\InvalidArgumentException;

/**
 * The frozen colour table: ten hue anchors, each with its grounds and marks.
 *
 * The values were computed once in OKLCH and committed as sRGB hexadecimal. Chroma is taken
 * as a fraction of what each hue can hold at its lightness, found by bisecting the sRGB
 * boundary, which is why the vividness of a magenta and of a cyan blue differ: that gap is a
 * property of sRGB, not a setting.
 *
 * Committing the result rather than computing it at render time buys three things. The output
 * never depends on a colour library being installed. No `oklch()` function reaches the SVG,
 * so no renderer gets to decide the final colour. And the table is versioned with the seed
 * contract, since changing a value changes existing avatars.
 *
 * The ten hues are the ten shipped Atelier package accents, so an avatar's vibrant ground is
 * literally a colour from the family rather than one invented beside it. The rest of each row
 * is derived from that accent in OKLCH: the pale and dark grounds share its hue, and each mark
 * descends only as far as the contrast floor requires.
 *
 * Ten rather than every accent. `animate` sits 11 degrees from `layout` and `optimize` 14 from
 * `map`, and at avatar sizes a gap that small reads as the same orange or the same teal, which
 * looks like a defect rather than a coincidence. Dropping the two that no shipped package uses
 * leaves 18 degrees as the closest pair.
 *
 * Anchors rather than a continuous hue, for the same reason: the point is not that every
 * identity gets a unique colour, which nobody perceives, but that two rows of a list look
 * different, which everyone does.
 *
 * A tone moves the ground and the mark together, never one alone. A pale mark on a vibrant
 * ground is pale on pale, around 2.2:1, which is why the table carries three grounds and three
 * marks rather than three grounds and one.
 *
 * Measured floors across the table: 3.06:1 on the pastel ground, 3.06:1 on the vibrant one,
 * 13.39:1 on the negative one, 3.06:1 for white on the bright one, against the 3:1 WCAG AA
 * asks of large text. The margin is not
 * decoration: solving to exactly 3.0 leaves nothing for a second implementation of the same
 * formula, and the test in this package computes its own luminance rather than trusting the
 * generator's.
 * {@see Tests\PaletteTest} holds it as a property rather than a comment.
 */
final readonly class Palette
{
    public const ANCHORS = 10;

    /**
     * The mark of the `bright` tone, and the reason that tone has its own grounds.
     *
     * White on an accent taken at its own lightness gives 1.70:1 at worst, because amber and
     * cyan sit at L 0.78 and nothing drawn on them can do better. The `bright` grounds are
     * therefore the same hues walked down until white clears the floor, which keeps them
     * saturated and makes the tone possible at all.
     */
    private const WHITE = '#FFFFFF';

    /**
     * Hue anchor, then four ground pairs (vibrant, negative, pastel, bright), then the mark
     * each one carries: a near black ink, a pale ink, and a saturated one. `bright` carries
     * pure white, which needs no column.
     *
     * @var list<array{key-of<self::LAYERS>, string, string, string, string, string, string, string, string, string, string, string}>
     */
    private const TABLE = [
        [10, '#E8657F', '#D9381B', '#3B171D', '#260E0A', '#F7E9EA', '#F4DDD8', '#FB4E79', '#E23314', '#451F26', '#F6EBED', '#F02967'],
        [31, '#F4715C', '#C4671E', '#3B1813', '#20120A', '#F7E9E7', '#F4DED1', '#FB6049', '#C46516', '#47221B', '#F6ECEA', '#F1361F'],
        [65, '#F4A34B', '#BE9526', '#2F2113', '#1A150A', '#F7EADF', '#F4E1B7', '#D0801A', '#9A7815', '#3A2A1C', '#F6EDE4', '#B4701E'],
        [138, '#5CB832', '#239A68', '#192913', '#0B1A12', '#DAF7D0', '#B3F4D0', '#49A61A', '#178B5C', '#22331C', '#E0F6D9', '#44931D'],
        [178, '#45B6A0', '#24969C', '#152824', '#0B1919', '#CFF7ED', '#B0F1F4', '#1EA48E', '#17868B', '#1E322E', '#D9F6EE', '#21907D'],
        [233, '#48C5FF', '#529DF7', '#152730', '#0A1726', '#E2EFF7', '#D8E4F4', '#1D9CD1', '#1477DF', '#1E313B', '#E6F0F6', '#2189B6'],
        [262, '#5A8DEE', '#6E52F4', '#112344', '#141032', '#E8EDF7', '#E0E1F4', '#528BFA', '#7055F8', '#132341', '#EBEFF6', '#3B79F5'],
        [284, '#7E73EE', '#9322DE', '#211B4A', '#1C0E2A', '#EBECF7', '#E8DEF4', '#7E6FF9', '#981BE7', '#14112F', '#EDEEF6', '#7B6BF6'],
        [302, '#A86CF0', '#B622C3', '#2B1942', '#210D23', '#EFEAF7', '#F2D9F4', '#AA66FA', '#BB1BCA', '#29193D', '#F0EDF6', '#A355F6'],
        [347, '#CF4D9B', '#BF1E54', '#38162A', '#260C12', '#F7E8EF', '#F4DCDF', '#E41EA2', '#C71755', '#230D1A', '#F6EBF0', '#E728A6'],
    ];

    private const LAYERS = [
        10 => ['#FFBC73', '#E44F58', '#76E8DA'],
        31 => ['#85E7F7', '#4463DB', '#FFD479'],
        65 => ['#FFAFDA', '#A357DA', '#A8F5ED'],
        138 => ['#FFD58B', '#F27580', '#ADDDFF'],
        178 => ['#FFD58B', '#F27580', '#F6AEDE'],
        233 => ['#FFAFDA', '#A357DA', '#FFE16A'],
        262 => ['#60EBD1', '#3378C6', '#FFD479'],
        284 => ['#85E7F7', '#4463DB', '#FFAFDA'],
        302 => ['#FFAFDA', '#A357DA', '#B4F59E'],
        347 => ['#60EBD1', '#3378C6', '#FFD58B'],
    ];

    /**
     * @param key-of<self::LAYERS> $hue
     */
    private function __construct(
        public int $hue,
        public string $from,
        public string $to,
        public string $darkFrom,
        public string $darkTo,
        public string $softFrom,
        public string $softTo,
        public string $brightFrom,
        public string $brightTo,
        public string $ink,
        public string $light,
        public string $strong,
    ) {
    }

    /** @internal */
    public static function mix(string $base, string $tint, int $percent): string
    {
        $colour = '#';
        foreach ([1, 3, 5] as $offset) {
            $a = (int) hexdec(substr($base, $offset, 2));
            $b = (int) hexdec(substr($tint, $offset, 2));
            $colour .= sprintf('%02X', intdiv($a * (100 - $percent) + $b * $percent, 100));
        }

        return $colour;
    }

    public static function at(int $anchor): self
    {
        if ($anchor < 0 || $anchor >= self::ANCHORS) {
            throw new InvalidArgumentException(sprintf('Palette anchor must be between 0 and %d, %d given.', self::ANCHORS - 1, $anchor));
        }

        return new self(...self::TABLE[$anchor]);
    }

    /**
     * The colour the mark is drawn in, opposite the ground.
     */
    public function mark(Tone $tone): string
    {
        return match ($tone) {
            Tone::Pastel => $this->strong,
            Tone::Vibrant => $this->ink,
            Tone::Negative => $this->light,
            Tone::Bright => self::WHITE,
        };
    }

    /**
     * The second colour of a two-colour mark, drawn beside {@see mark()} on the same ground.
     *
     * Taken from the columns the table already carries, so it adds no value to freeze. Contrast
     * against the ground, worst case across the ten hues: 10.5:1 pastel, 3.9:1 negative, 3.0:1
     * bright. `vibrant` has nothing darker than its mark to offer, so it takes white at 2.0:1:
     * enough for a detail, not for a figure.
     */
    public function accent(Tone $tone): string
    {
        return match ($tone) {
            Tone::Pastel, Tone::Bright => $this->ink,
            Tone::Vibrant => self::WHITE,
            Tone::Negative => $this->strong,
        };
    }

    /**
     * Robot and planet share three base colours. Planet mixes them for its lighting.
     * The screen signal and the rings stay legible on dark glass and on the sky.
     *
     * @internal
     *
     * @return array{string, string, string}
     */
    public function layers(Tone $tone): array
    {
        [$body, $shade, $accent] = self::LAYERS[$this->hue];

        return match ($tone) {
            Tone::Pastel => [$this->from, $this->to, $accent],
            Tone::Vibrant => [$this->softFrom, $this->strong, $accent],
            Tone::Negative, Tone::Bright => [$body, $shade, $accent],
        };
    }

    /**
     * The two gradient stops of the ground, which follow the tone.
     *
     * @return array{string, string}
     */
    public function ground(Tone $tone): array
    {
        return match ($tone) {
            Tone::Pastel => [$this->softFrom, $this->softTo],
            Tone::Vibrant => [$this->from, $this->to],
            Tone::Negative => [$this->darkFrom, $this->darkTo],
            Tone::Bright => [$this->brightFrom, $this->brightTo],
        };
    }

    /**
     * @return list<array{int, string, string, string, string, string, string, string, string, string, string, string}>
     */
    public static function all(): array
    {
        return self::TABLE;
    }
}
