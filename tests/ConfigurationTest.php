<?php

declare(strict_types=1);

namespace Atelier\Avatar\Tests;

use Atelier\Avatar\Configuration;
use Atelier\Avatar\Exception\InvalidArgumentException;
use Atelier\Avatar\Fill;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Shape;
use Atelier\Avatar\Style;
use Atelier\Avatar\Tone;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Configuration::class)]
#[CoversClass(Style::class)]
#[CoversClass(Shape::class)]
#[CoversClass(Tone::class)]
#[CoversClass(Fill::class)]
final class ConfigurationTest extends TestCase
{
    public function testAnEmptyArrayResolvesToTheNamedDefault(): void
    {
        // Une seule ecriture pour "pas de configuration", sinon les deux peuvent diverger.
        $default = Configuration::default();
        $fromEmpty = Configuration::fromArray([]);

        self::assertSame($default->default, $fromEmpty->default);
        self::assertSame($default->size, $fromEmpty->size);
        self::assertSame(array_keys($default->styles), array_keys($fromEmpty->styles));
    }

    public function testDefaultsArePastelAndSolid(): void
    {
        $style = Configuration::default()->style('default');

        self::assertSame(Tone::Pastel, $style->tone);
        self::assertSame(Fill::Solid, $style->fill);
    }

    public function testTheDefaultStyleDeclaresItsOwnShapeList(): void
    {
        // Si elle lisait le catalogue, agrandir celui-ci changerait les avatars existants.
        self::assertSame([Shape::Circle], Configuration::default()->style('default')->shapes);
    }

    public function testSizeAloneKeepsTheDefaultStyle(): void
    {
        $config = Configuration::fromArray(['size' => 32]);

        self::assertSame(32, $config->size);
        self::assertSame('default', $config->default);
        self::assertEquals(Configuration::default()->styles, $config->styles);
    }

    public function testShapeSelectionRespectsTheOrderOfTheAllowedOutlines(): void
    {
        $style = Style::fromArray('people', ['shape' => ['rounded', 'circle', 'squircle']]);

        self::assertSame(Shape::Rounded, $style->shape(Seed::of('Max')));
        self::assertSame(Shape::Circle, $style->shape(Seed::of('Lin')));
        self::assertSame(Shape::Squircle, $style->shape(Seed::of('Ada')));
        self::assertSame(Shape::Squircle, $style->shape(Seed::of(' ADA ')));
    }

    public function testOutlinesFitTheSameViewBox(): void
    {
        self::assertSame('<circle cx="50" cy="50" r="50"/>', Shape::Circle->element());
        self::assertSame('<rect width="100" height="100" rx="18"/>', Shape::Rounded->element());

        $outline = Shape::Squircle->element();
        self::assertStringStartsWith('<path d="M100.00 50.00 ', $outline);
        self::assertStringEndsWith(' Z"/>', $outline);
        self::assertSame(71, substr_count($outline, 'L'));
        self::assertStringContainsString('L50.00 100.00 ', $outline);
        self::assertStringContainsString('L0.00 50.00 ', $outline);
        self::assertStringContainsString('L50.00 0.00 ', $outline);
    }

    public function testOnlyBrightUsesLighterStrokes(): void
    {
        self::assertSame(0.94, Tone::Bright->weight());
        foreach ([Tone::Pastel, Tone::Negative, Tone::Vibrant] as $tone) {
            self::assertSame(1.0, $tone->weight());
        }
    }

    public function testStylesAreResolved(): void
    {
        $config = Configuration::fromArray([
            'default' => 'people',
            'size' => 96,
            'styles' => [
                'people' => ['mark' => 'identicon', 'shape' => ['circle', 'squircle'], 'tone' => 'negative', 'fill' => 'gradient'],
            ],
        ]);

        self::assertSame('people', $config->default);
        self::assertSame(96, $config->size);
        self::assertSame('identicon', $config->style('people')->mark);
        self::assertSame([Shape::Circle, Shape::Squircle], $config->style('people')->shapes);
        self::assertSame(Tone::Negative, $config->style('people')->tone);
        self::assertSame(Fill::Gradient, $config->style('people')->fill);
    }

    public function testDefaultFallsBackToTheFirstStyle(): void
    {
        $config = Configuration::fromArray(['styles' => ['premier' => [], 'second' => []]]);

        self::assertSame('premier', $config->default);
    }

    public function testHasReportsDefinedStyles(): void
    {
        $config = Configuration::fromArray(['styles' => ['team' => []]]);

        self::assertTrue($config->has('team'));
        self::assertFalse($config->has('absent'));
    }

    #[DataProvider('faultyConfigurations')]
    public function testFaultyConfigurationNamesTheOffendingKey(array $config, string $expected): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageMatches('/'.preg_quote($expected, '/').'/');

        Configuration::fromArray($config);
    }

    /**
     * @return iterable<string, array{array<string, mixed>, string}>
     */
    public static function faultyConfigurations(): iterable
    {
        yield 'cle racine inconnue' => [['stylez' => []], 'stylez'];
        yield 'cle de style inconnue' => [['styles' => ['a' => ['marque' => 'x']]], 'marque'];
        yield 'forme inconnue' => [['styles' => ['a' => ['shape' => 'triangle']]], 'triangle'];
        yield 'tone inconnu' => [['styles' => ['a' => ['tone' => 'sombre']]], 'sombre'];
        yield 'fill inconnu' => [['styles' => ['a' => ['fill' => 'texture']]], 'texture'];
        yield 'defaut absent' => [['default' => 'absent', 'styles' => ['a' => []]], 'absent'];
        yield 'non-string default' => [['default' => 42], 'key "default" must be a string'];
        yield 'empty style name' => [['styles' => ['' => []]], 'non-empty name'];
        yield 'numeric style name' => [['styles' => [[]]], 'non-empty name'];
        yield 'styles vide' => [['styles' => []], 'styles'];
        yield 'style non tableau' => [['styles' => ['a' => 'identicon']], 'a'];
        yield 'taille negative' => [['size' => -1, 'styles' => ['a' => []]], 'size'];
        yield 'taille non entiere' => [['size' => '64', 'styles' => ['a' => []]], 'size'];
        yield 'liste de formes vide' => [['styles' => ['a' => ['shape' => []]]], 'shape'];
        yield 'mark non chaine' => [['styles' => ['a' => ['mark' => 42]]], 'mark'];
    }

    public function testUnknownStyleAtLookupIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown style "absent"');

        Configuration::default()->style('absent');
    }

    public function testErrorMessagesListWhatIsAvailable(): void
    {
        try {
            Configuration::fromArray(['styles' => ['a' => ['shape' => 'triangle']]]);
            self::fail('une forme inconnue doit lever');
        } catch (InvalidArgumentException $e) {
            self::assertStringContainsString('circle', $e->getMessage());
            self::assertStringContainsString('squircle', $e->getMessage());
            self::assertStringContainsString('rounded', $e->getMessage());
        }
    }
}
