<?php

declare(strict_types=1);

namespace Atelier\Avatar\Tests;

use Atelier\Avatar\Seed;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Seed::class)]
final class SeedTest extends TestCase
{
    public function testDigestMatchesTheDocumentedContract(): void
    {
        $expected = hash('sha256', 'atelier/avatar:v1:zoe martin');

        self::assertSame($expected, Seed::of(' Zoe MARTIN ')->digest());
    }

    public function testComposedAndDecomposedAccentsGiveTheSameDigest(): void
    {
        $composed = "ZO\u{00C9} MARTIN";       // E accent aigu precompose
        $decomposed = "ZOE\u{0301} MARTIN";    // E suivi du diacritique combinant

        self::assertNotSame($composed, $decomposed, 'les deux entrees doivent differer en octets');
        self::assertSame(Seed::of($composed)->digest(), Seed::of($decomposed)->digest());
    }

    public function testAccentedAndUnaccentedFoldTogether(): void
    {
        self::assertSame(Seed::of('Hélène')->digest(), Seed::of('helene')->digest());
    }

    #[DataProvider('equivalentIdentifiers')]
    public function testNormalizationIsStableAcrossSpellings(string $a, string $b): void
    {
        self::assertSame(Seed::of($a)->digest(), Seed::of($b)->digest());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function equivalentIdentifiers(): iterable
    {
        yield 'casse' => ['ADA', 'ada'];
        yield 'espaces' => ['  ada  ', 'ada'];
        yield 'cedille' => ['François', 'francois'];
        yield 'tilde' => ['Muñoz', 'munoz'];
        yield 'barre oblique' => ['Ørsted', 'orsted'];
        yield 'ligature' => ['Æther', 'aether'];
        yield 'eszett' => ['Straße', 'strasse'];
    }

    public function testDistinctIdentifiersGiveDistinctDigests(): void
    {
        self::assertNotSame(Seed::of('ada')->digest(), Seed::of('adam')->digest());
    }

    public function testCyrillicAndGreekAreCaseFolded(): void
    {
        self::assertSame('иван', Seed::of('Иван')->normalized());
        self::assertSame('петров', Seed::of('ПЕТРОВ')->normalized());
        self::assertSame(Seed::of('Иван')->digest(), Seed::of('иван')->digest());
        self::assertSame(Seed::of('ΓΙΩΡΓΟΣ')->digest(), Seed::of('γιωργοσ')->digest());
    }

    public function testFinalSigmaFoldsOntoSigma(): void
    {
        self::assertSame(Seed::of('γιωργος')->digest(), Seed::of('γιωργοσ')->digest());
    }

    public function testUncasedScriptsPassThroughUnchanged(): void
    {
        self::assertSame('田中', Seed::of('田中')->normalized());
        self::assertSame('العربية', Seed::of('العربية')->normalized());
    }

    public function testEmptyIdentifierIsAccepted(): void
    {
        self::assertSame(hash('sha256', 'atelier/avatar:v1:'), Seed::of('')->digest());
    }

    public function testStreamBytesAreStableForTheSameIdentifier(): void
    {
        $first = Seed::of('ada@example.com')->stream('color');
        $second = Seed::of('ada@example.com')->stream('color');

        self::assertSame($first->byte(0), $second->byte(0));
        self::assertSame($first->byte(7), $second->byte(7));
    }

    public function testStreamsWithDifferentNamesDiverge(): void
    {
        $seed = Seed::of('ada@example.com');

        $color = [];
        $ground = [];
        for ($i = 0; $i < 16; ++$i) {
            $color[] = $seed->stream('color')->byte($i);
            $ground[] = $seed->stream('ground')->byte($i);
        }

        self::assertNotSame($color, $ground);
    }

    public function testStreamBytesStayInRange(): void
    {
        $stream = Seed::of('ada@example.com')->stream('mark');

        for ($i = 0; $i < 64; ++$i) {
            $byte = $stream->byte($i);
            self::assertGreaterThanOrEqual(0, $byte);
            self::assertLessThanOrEqual(255, $byte);
        }
    }

    public function testStreamExtendsBeyondTheDigestLength(): void
    {
        $stream = Seed::of('ada@example.com')->stream('mark');

        // 32 octets par bloc : l'index 40 oblige a deriver un second bloc.
        self::assertSame($stream->byte(40), Seed::of('ada@example.com')->stream('mark')->byte(40));
    }

    public function testNegativeStreamIndexIsRejected(): void
    {
        $this->expectException(\Atelier\Avatar\Exception\InvalidArgumentException::class);

        Seed::of('ada')->stream('color')->byte(-1);
    }

    public function testEmptyStreamNameIsRejected(): void
    {
        $this->expectException(\Atelier\Avatar\Exception\InvalidArgumentException::class);

        Seed::of('ada')->stream('');
    }
}
