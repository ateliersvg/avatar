<?php

declare(strict_types=1);

namespace Atelier\Avatar\Tests;

use Atelier\Avatar\Avatar;
use Atelier\Avatar\Mark\BauhausMark;
use Atelier\Avatar\Mark\FaceMark;
use Atelier\Avatar\Mark\IdenticonMark;
use Atelier\Avatar\Mark\PixelMark;
use Atelier\Avatar\Mark\PlanetMark;
use Atelier\Avatar\Mark\PlantMark;
use Atelier\Avatar\Mark\PlantPot;
use Atelier\Avatar\Mark\RobotMark;
use Atelier\Avatar\Mark\StarsMark;
use Atelier\Avatar\Mark\StonesMark;
use Atelier\Avatar\Mark\TotemMark;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * What every drawn mark owes the contract, checked over many identities rather than a frozen
 * few: the output stays small, and carries nothing a renderer could interpret differently.
 */
#[CoversClass(BauhausMark::class)]
#[CoversClass(FaceMark::class)]
#[CoversClass(IdenticonMark::class)]
#[CoversClass(TotemMark::class)]
#[CoversClass(PixelMark::class)]
#[CoversClass(RobotMark::class)]
#[CoversClass(PlanetMark::class)]
#[CoversClass(PlantMark::class)]
#[CoversClass(PlantPot::class)]
#[CoversClass(StarsMark::class)]
#[CoversClass(StonesMark::class)]
final class MarksTest extends TestCase
{
    private const MAX_BYTES = 1500;

    public function testTheStarChartConnectsAllStarsWithOneLoop(): void
    {
        $factory = Avatar::factory(['styles' => ['default' => ['mark' => 'stars']]]);
        for ($i = 0; $i < 40; ++$i) {
            $svg = $factory->create('identity-'.$i)->svg();
            preg_match_all('/M(\d+ \d+)L(\d+ \d+)/', $svg, $edges, \PREG_SET_ORDER);
            $neighbours = [];
            foreach ($edges as [, $from, $to]) {
                $neighbours[$from][] = $to;
                $neighbours[$to][] = $from;
            }
            $stars = 6 + Seed::of('identity-'.$i)->stream('mark')->byte(2) % 3;
            self::assertCount($stars, $edges);
            self::assertCount($stars, $neighbours);

            $seen = [];
            $queue = [array_key_first($neighbours)];
            while ([] !== $queue) {
                $node = array_pop($queue);
                if (!isset($seen[$node])) {
                    $seen[$node] = true;
                    array_push($queue, ...$neighbours[$node]);
                }
            }
            self::assertCount($stars, $seen);
        }
    }

    public function testStonesStacksThreeOrFourStonesAboveTheWater(): void
    {
        $factory = Avatar::factory(['styles' => ['default' => ['mark' => 'stones']]]);
        foreach (['Atlas' => 3, 'Lynn' => 4] as $id => $count) {
            $svg = $factory->create($id)->svg();
            preg_match_all('/d="M\d+ \d+C[^"]+Q[^"]+Z"/', $svg, $stones);
            self::assertCount($count, $stones[0]);
            self::assertSame(4, substr_count($svg, '<ellipse cx="50" cy="81"'));
        }
    }

    public function testTheRingCrossesInFrontOfTheGlobeAndBehindIt(): void
    {
        $factory = Avatar::factory(['styles' => ['default' => ['mark' => 'planet']]]);
        foreach (['sun', 'earth', 'andromeda'] as $name) {
            $svg = $factory->create($name)->svg();
            $halves = explode('<circle cx="50" cy="50" r="29" fill="', $svg);
            self::assertCount(2, $halves);
            foreach ($halves as $half) {
                self::assertSame(1, substr_count($half, 'stroke-width="3.5"'));
                self::assertSame('sun' === $name ? 1 : 0, substr_count($half, 'stroke-width="1.4"'));
            }
        }

        $ringed = $factory->create('orbit-12547')->svg();
        self::assertStringContainsString('stroke-dasharray="2 3"', $ringed);
        self::assertSame(2, substr_count($ringed, 'stroke-width="3.5"'));

        $moon = $factory->create('pluto')->svg();
        self::assertStringNotContainsString('stroke-width="3.5"', $moon);
        self::assertStringContainsString('stroke-dasharray="2 3"', $moon);
    }

    public function testRobotAndPlanetShareTheirBodyShadeAndAccent(): void
    {
        $seed = Seed::of('sun');
        $palette = Palette::at(0);
        foreach (Tone::cases() as $tone) {
            foreach ([new RobotMark(), new PlanetMark()] as $mark) {
                $svg = $mark->draw('sun', $seed, $palette, $tone);
                foreach ($palette->layers($tone) as $colour) {
                    self::assertStringContainsString($colour, $svg);
                }
            }
        }
    }

    public function testToneKeepsTheGeometryOfLayeredMarks(): void
    {
        foreach (['robot', 'planet', 'plant', 'stars', 'stones'] as $mark) {
            foreach (['worker-2824', 'robot-118352', 'api-4524', 'pluto', 'sun', 'andromeda'] as $identity) {
                $drawings = [];
                foreach (Tone::cases() as $tone) {
                    $factory = Avatar::factory(['styles' => ['default' => ['mark' => $mark, 'tone' => $tone->value]]]);
                    $svg = $factory->create($identity)->svg();
                    self::assertTrue((new \DOMDocument())->loadXML($svg));
                    $drawings[] = preg_replace('/#[0-9A-F]{6}|c[a-f0-9]{10}/', '', $svg);
                }
                self::assertCount(1, array_unique($drawings));
            }
        }
    }

    public function testAnIdenticonWithNoSelectedCellsKeepsOnlyTheGround(): void
    {
        // All fifteen cell bytes for this identity are even.
        $svg = Avatar::factory()->create('user-95569')->svg();
        self::assertStringContainsString('<rect width="100" height="100"', $svg);
        self::assertStringNotContainsString('width="14"', $svg);
        self::assertSame(1, substr_count($svg, '<rect'));
    }

    /** @return iterable<string, array{string, string, string, int}> */
    public static function faces(): iterable
    {
        yield 'dots and lifted brow' => ['Ada', 'r="4.5"', 'M43,66 H57', 3];
        yield 'arched brows' => ['Lin', 'q6,-5 12,0', 'M38,64 q6,7', 2];
        yield 'rings and open smile' => ['Sam', 'r="5.5"', 'M38,62 h24', 2];
        yield 'closed eyes and cheeks' => ['Max', 'q5.5,-7', 'l3,-4', 4];
        yield 'ovals and curl' => ['Jo', 'rx="3.8"', 'M42,65 q8,8', 2];
        yield 'calm eyes without brows or detail' => ['Zoe', 'q5.5,6', 'M35,63 q15,14', 2];
        yield 'smirk' => ['Ian', 'q5.5,-7', 'M39,67 q10,6', 3];
    }

    #[DataProvider('faces')]
    public function testFaceFeaturesFollowTheSeed(string $name, string $feature, string $detail, int $paths): void
    {
        $factory = Avatar::factory(['styles' => ['profile' => ['mark' => 'face']]]);
        $svg = $factory->create($name)->svg();

        self::assertStringContainsString($feature, $svg);
        self::assertStringContainsString($detail, $svg);
        self::assertSame($paths, substr_count($svg, '<path '));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function marks(): iterable
    {
        foreach (['bauhaus', 'totem', 'pixel', 'robot', 'planet', 'plant', 'stars', 'stones'] as $mark) {
            foreach (Tone::cases() as $tone) {
                yield $mark.'-'.$tone->value => [$mark, $tone->value];
            }
        }
    }

    #[DataProvider('marks')]
    public function testMarkupStaysSmallAndFreeOfRendererDependentFeatures(string $mark, string $tone): void
    {
        $factory = Avatar::factory(['styles' => ['default' => ['mark' => $mark, 'tone' => $tone]]]);

        for ($i = 0; $i < 60; ++$i) {
            $svg = $factory->create('identity-'.$i)->svg();

            self::assertLessThan(self::MAX_BYTES, \strlen($svg), $mark.' #'.$i);
            self::assertDoesNotMatchRegularExpression('/oklch|color-mix|opacity|filter|transform|style=/', $svg, $mark.' #'.$i);
        }
    }

    #[DataProvider('marks')]
    public function testDistinctIdentitiesDrawDistinctFigures(string $mark, string $tone): void
    {
        $factory = Avatar::factory(['styles' => ['default' => ['mark' => $mark, 'tone' => $tone, 'fill' => 'solid']]]);
        $figures = [];

        for ($i = 0; $i < 60; ++$i) {
            $svg = $factory->create('identity-'.$i)->svg();
            $figures[] = (string) preg_replace('/^.*<\/defs>/', '', $svg);
        }

        self::assertGreaterThan(40, \count(array_unique($figures)), $mark);
    }
}
