<?php

declare(strict_types=1);

namespace Atelier\Avatar\Tests;

use Atelier\Avatar\Avatar;
use Atelier\Avatar\Exception\InvalidArgumentException;
use Atelier\Avatar\Mark\IdenticonMark;
use Atelier\Avatar\Mark\MarkRegistry;
use Atelier\Avatar\Mark\PixelMark;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(MarkRegistry::class)]
final class MarkRegistryTest extends TestCase
{
    public function testTheDefaultRegistryHoldsEveryShippedMark(): void
    {
        self::assertSame(
            ['bauhaus', 'face', 'identicon', 'initials', 'pixel', 'planet', 'plant', 'robot', 'stars', 'stones', 'totem'],
            MarkRegistry::default()->names(),
        );
    }

    public function testGetReturnsTheMarkByName(): void
    {
        self::assertInstanceOf(PixelMark::class, MarkRegistry::default()->get('pixel'));
        self::assertTrue(MarkRegistry::default()->has('robot'));
        self::assertFalse(MarkRegistry::default()->has('kit'));
    }

    public function testAnUnknownMarkNamesTheKnownOnes(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Known marks: bauhaus, face');

        MarkRegistry::default()->get('kit');
    }

    public function testRegisteringTheSameNameTwiceFails(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('registered twice');

        new MarkRegistry([new IdenticonMark(), new IdenticonMark()]);
    }

    public function testAFactoryRefusesAMisspeltMarkWhenItIsBuilt(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown mark "pixl" in style "default"');

        Avatar::factory(['styles' => ['default' => ['mark' => 'pixl']]]);
    }

    public function testAFactoryDrawsWithACustomRegistry(): void
    {
        $factory = Avatar::factory(['styles' => ['default' => ['mark' => 'identicon']]], new MarkRegistry([new IdenticonMark()]));

        self::assertStringContainsString('<svg', $factory->create('ada')->svg());
    }
}
