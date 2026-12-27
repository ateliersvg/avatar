<?php

declare(strict_types=1);

namespace Atelier\Avatar\Tests;

use Atelier\Avatar\Avatar;
use Atelier\Avatar\AvatarBuilder;
use Atelier\Avatar\Configuration;
use Atelier\Avatar\Exception\InvalidArgumentException;
use Atelier\Avatar\Fill;
use Atelier\Avatar\Mark\MarkRegistry;
use Atelier\Avatar\Shape;
use Atelier\Avatar\Tone;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Avatar::class)]
#[CoversClass(AvatarBuilder::class)]
#[CoversClass(Configuration::class)]
final class AvatarBuilderTest extends TestCase
{
    /** @return iterable<string, array{string}> */
    public static function marks(): iterable
    {
        foreach (MarkRegistry::default()->names() as $mark) {
            yield $mark => [$mark];
        }
    }

    #[DataProvider('marks')]
    public function testEveryMarkMatchesTheFactoryAcrossAllStyles(string $mark): void
    {
        $base = Avatar::{$mark}();
        self::assertInstanceOf(AvatarBuilder::class, $base);
        $defaults = Avatar::factory(['styles' => ['default' => ['mark' => $mark]]]);
        self::assertSame($defaults->create('Ada Lovelace')->svg(), $base->identity('Ada Lovelace')->svg());

        foreach (Shape::cases() as $shape) {
            foreach (Tone::cases() as $tone) {
                foreach (Fill::cases() as $fill) {
                    $factory = Avatar::factory(['styles' => ['default' => [
                        'mark' => $mark,
                        'shape' => $shape->value,
                        'tone' => $tone->value,
                        'fill' => $fill->value,
                    ]]]);
                    $builder = $base
                        ->shape($shape)
                        ->tone($tone)
                        ->fill($fill)
                        ->size(144);

                    self::assertSame(
                        $factory->create('Ada Lovelace', 144, 'Ada')->svg(),
                        $builder->create('Ada Lovelace', label: 'Ada')->svg(),
                        $shape->value.' '.$tone->value.' '.$fill->value,
                    );
                }
            }
        }
    }

    public function testShortcutsSetTheCorrespondingOptions(): void
    {
        $robot = Avatar::robot();
        $variants = [
            [$robot->circle(), Shape::Circle, Tone::Pastel, Fill::Solid],
            [$robot->squircle()->bright()->gradient(), Shape::Squircle, Tone::Bright, Fill::Gradient],
            [$robot->rounded()->vibrant()->transparent(), Shape::Rounded, Tone::Vibrant, Fill::None],
            [$robot->negative(), Shape::Circle, Tone::Negative, Fill::Solid],
            [$robot->rounded()->circle()->bright()->pastel()->gradient()->solid(), Shape::Circle, Tone::Pastel, Fill::Solid],
        ];
        foreach ($variants as [$variant, $shape, $tone, $fill]) {
            $expected = $robot
                ->shape($shape)
                ->tone($tone)
                ->fill($fill)
                ->create('worker-2824');

            self::assertSame($expected->svg(), $variant->identity('worker-2824')->svg());
        }
    }

    public function testReusableBuilderKeepsItsSettingsAcrossRendersAndBranches(): void
    {
        $totems = Avatar::totem()
            ->squircle()
            ->size(144);
        $ada = $totems->create('Ada');
        $small = $totems->bright()->size(32);
        $grace = $small->create('Grace', size: 48, label: 'Grace Hopper');

        self::assertStringContainsString('width="144"', $ada->svg());
        self::assertStringContainsString('width="48"', $grace->svg());
        self::assertStringContainsString('aria-label="Grace Hopper"', $grace->svg());
        self::assertStringContainsString('width="32"', $small->create('Grace')->svg());
        self::assertNotSame($ada->svg(), $totems->create('Grace')->svg());
        self::assertSame($ada->svg(), $totems->identity('Ada')->svg());
        self::assertNotSame($ada->svg(), $small->create('Ada', 144)->svg());
    }

    public function testIdentityIsLiteralEvenWhenItContainsAStylePrefix(): void
    {
        $builder = Avatar::initials();
        $factory = Avatar::factory(['styles' => ['team' => ['mark' => 'initials']]]);

        foreach (['', 'default:Ada', 'team:Ada', 'a:b:c', 'Zoé Martin'] as $identity) {
            self::assertSame($factory->create('team:'.$identity)->svg(), $builder->identity($identity)->svg());
        }
    }

    public function testSizeAndLabelCanBeChangedAfterRenderingWithoutChangingTheOriginal(): void
    {
        $avatar = Avatar::robot()
            ->circle()
            ->bright()
            ->identity('worker-2824');
        $labelled = $avatar
            ->label('Worker "A" & B')
            ->size(96);

        $expected = Avatar::robot()->bright()->create('worker-2824', 96, 'Worker "A" & B');
        self::assertSame($expected->svg(), (string) $labelled);
        self::assertSame($expected->dataUri(), $labelled->dataUri());
        self::assertStringContainsString('aria-hidden="true"', $avatar->svg());
        self::assertStringContainsString('width="64"', $avatar->svg());
        self::assertSame($avatar->svg(), $labelled->size(64)->label('')->svg());
    }

    public function testBuilderRejectsInvalidSizeImmediately(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Avatar::face()->size(0);
    }

    public function testRenderedAvatarRejectsInvalidSize(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Avatar::face()->identity('Ada')->size(-1);
    }
}
