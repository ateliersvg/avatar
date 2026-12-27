<?php

declare(strict_types=1);

namespace Atelier\Avatar\Tests;

use Atelier\Avatar\Exception\InvalidArgumentException;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Tone;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Palette::class)]
final class PaletteTest extends TestCase
{
    public function testTableHoldsExactlyTheDeclaredNumberOfAnchors(): void
    {
        self::assertCount(Palette::ANCHORS, Palette::all());
    }

    #[DataProvider('anchors')]
    public function testEveryRoleIsSixDigitHexadecimal(int $anchor): void
    {
        $palette = Palette::at($anchor);

        foreach ([$palette->from, $palette->to, $palette->darkFrom, $palette->darkTo, $palette->ink, $palette->light] as $colour) {
            self::assertMatchesRegularExpression('/^#[0-9A-F]{6}$/', $colour);
        }
    }

    #[DataProvider('anchors')]
    public function testMarkContrastsWithTheGround(int $anchor): void
    {
        // WCAG AA demande 3:1 pour du grand texte, ce que sont des initiales a cette taille.
        // Le seuil vaut sur les deux extremites du degrade, pas seulement sur la premiere.
        $palette = Palette::at($anchor);

        foreach (Tone::cases() as $tone) {
            foreach ($palette->ground($tone) as $ground) {
                self::assertGreaterThanOrEqual(
                    3.0,
                    self::contrast($palette->mark($tone), $ground),
                    sprintf('ancre %d, ton %s, sur %s', $anchor, $tone->value, $ground),
                );
            }
        }
    }

    #[DataProvider('anchors')]
    public function testAccentIsDistinctFromTheMarkAndReadsOnTheGround(int $anchor): void
    {
        // Vibrant n'a rien de plus sombre que sa marque : son accent est du blanc, qui ne
        // vaut que pour un detail, d'ou un seuil plus bas que les trois autres tons.
        $palette = Palette::at($anchor);

        foreach (Tone::cases() as $tone) {
            self::assertNotSame($palette->mark($tone), $palette->accent($tone), $tone->value);

            foreach ($palette->ground($tone) as $ground) {
                self::assertGreaterThanOrEqual(
                    Tone::Vibrant === $tone ? 1.9 : 3.0,
                    self::contrast($palette->accent($tone), $ground),
                    sprintf('ancre %d, ton %s, sur %s', $anchor, $tone->value, $ground),
                );
            }
        }
    }

    #[DataProvider('anchors')]
    public function testLayeredMarksUseDistinctColours(int $anchor): void
    {
        $palette = Palette::at($anchor);
        foreach (Tone::cases() as $tone) {
            $layers = $palette->layers($tone);
            self::assertCount(3, array_unique($layers));
            foreach ($layers as $colour) {
                self::assertMatchesRegularExpression('/^#[0-9A-F]{6}$/', $colour);
            }
        }
    }

    public function testHuesAreOrderedAndFarEnoughApart(): void
    {
        // Le critere n'est pas l'espacement regulier mais la distinction. Un ecart constant
        // imposerait deux ancres dans la bande 60-125 degres, qui ne rend que du bronze et du
        // kaki une fois ramenee au contraste demande.
        $hues = array_column(Palette::all(), 0);

        self::assertSame($hues, array_values(array_unique($hues)));
        $sorted = $hues;
        sort($sorted);
        self::assertSame($sorted, $hues, 'les ancres doivent rester ordonnees');

        foreach ($hues as $i => $hue) {
            $next = $hues[($i + 1) % \count($hues)];
            $gap = (($next - $hue) + 360) % 360;
            self::assertGreaterThanOrEqual(18, $gap, sprintf('ancres trop proches autour de %d degres', $hue));
        }
    }

    public function testHuesStayWithinTheCircle(): void
    {
        foreach (array_column(Palette::all(), 0) as $hue) {
            self::assertGreaterThanOrEqual(0, $hue);
            self::assertLessThan(360, $hue);
        }
    }

    public function testEveryVibrantGroundIsAnAtelierAccent(): void
    {
        // Le lien avec la famille n'est pas une intention, c'est une egalite verifiable :
        // le fond vibrant de chaque ancre est l'accent d'un paquet livre, inchange.
        $accents = ['#E8657F', '#F4715C', '#F4A34B', '#5CB832', '#45B6A0', '#48C5FF', '#5A8DEE', '#7E73EE', '#A86CF0', '#CF4D9B'];

        self::assertSame($accents, array_column(Palette::all(), 1));
    }

    public function testAnchorsAreDistinct(): void
    {
        $grounds = array_map(static fn (int $i): string => Palette::at($i)->from, range(0, Palette::ANCHORS - 1));

        self::assertSame($grounds, array_unique($grounds));
    }

    #[DataProvider('outOfRange')]
    public function testOutOfRangeAnchorIsRejected(int $anchor): void
    {
        $this->expectException(InvalidArgumentException::class);

        Palette::at($anchor);
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function anchors(): iterable
    {
        for ($i = 0; $i < Palette::ANCHORS; ++$i) {
            yield 'ancre '.$i => [$i];
        }
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function outOfRange(): iterable
    {
        yield 'negatif' => [-1];
        yield 'au dela' => [Palette::ANCHORS];
    }

    private static function contrast(string $a, string $b): float
    {
        $first = self::luminance($a);
        $second = self::luminance($b);

        return (max($first, $second) + 0.05) / (min($first, $second) + 0.05);
    }

    private static function luminance(string $hex): float
    {
        $channels = sscanf($hex, '#%2x%2x%2x');
        self::assertIsArray($channels);

        $linear = [];
        foreach ($channels as $channel) {
            self::assertIsInt($channel);
            $value = $channel / 255;
            $linear[] = $value <= 0.03928 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }

        return 0.2126 * $linear[0] + 0.7152 * $linear[1] + 0.0722 * $linear[2];
    }
}
