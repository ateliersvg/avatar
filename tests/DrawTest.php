<?php

declare(strict_types=1);

namespace Atelier\Avatar\Tests;

use Atelier\Avatar\Draw;
use Atelier\Avatar\Exception\InvalidArgumentException;
use Atelier\Avatar\Seed;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Draw::class)]
final class DrawTest extends TestCase
{
    public function testEachDrawReadsTheNextByteOfTheStream(): void
    {
        $stream = Seed::of('ada')->stream('mark');
        $draw = new Draw($stream);

        self::assertSame($stream->byte(0), $draw->byte());
        self::assertSame($stream->byte(1), $draw->byte());
        self::assertSame($stream->byte(2) % 5, $draw->below(5));
    }

    public function testBelowStaysInRange(): void
    {
        $draw = new Draw(Seed::of('ada')->stream('mark'));

        for ($i = 0; $i < 40; ++$i) {
            self::assertContains($draw->below(3), [0, 1, 2]);
        }
    }

    public function testBelowRejectsANonPositiveCount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Draw(Seed::of('ada')->stream('mark')))->below(0);
    }
}
