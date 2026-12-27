<?php

declare(strict_types=1);

namespace Atelier\Avatar\Tests;

use Atelier\Avatar\Exception\InvalidArgumentException;
use Atelier\Avatar\Seed;
use Atelier\Avatar\SeedStream;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SeedStream::class)]
final class SeedStreamTest extends TestCase
{
    public function testBytesAreDeterministic(): void
    {
        $expected = [];
        for ($i = 0; $i < 8; ++$i) {
            $expected[] = Seed::of('ada@example.com')->stream('ground')->byte($i);
        }

        $actual = [];
        for ($i = 0; $i < 8; ++$i) {
            $actual[] = Seed::of('ada@example.com')->stream('ground')->byte($i);
        }

        self::assertSame($expected, $actual);
    }

    public function testAppendingAtTheEndLeavesEarlierBytesUntouched(): void
    {
        // La propriete qui autorise une marque a gagner un parametre sans changer les
        // avatars deja rendus : l'octet n ne depend que de n, jamais du nombre d'octets lus.
        $stream = Seed::of('ada@example.com')->stream('mark');

        $short = [$stream->byte(0), $stream->byte(1)];
        $long = [$stream->byte(0), $stream->byte(1), $stream->byte(2), $stream->byte(3)];

        self::assertSame($short, \array_slice($long, 0, 2));
    }

    public function testBlockBoundaryIsContinuous(): void
    {
        $stream = Seed::of('ada@example.com')->stream('mark');

        // 32 octets par bloc : 31 et 32 tombent de part et d'autre de la frontiere.
        self::assertIsInt($stream->byte(31));
        self::assertIsInt($stream->byte(32));
        self::assertSame($stream->byte(32), Seed::of('ada@example.com')->stream('mark')->byte(32));
    }

    public function testDistinctSeedsGiveDistinctStreams(): void
    {
        self::assertNotSame(
            Seed::of('ada@example.com')->stream('color')->byte(0),
            Seed::of('autre@example.com')->stream('color')->byte(0),
        );
    }

    public function testNegativeIndexIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Stream index must be zero or greater, -3 given.');

        Seed::of('ada')->stream('color')->byte(-3);
    }
}
