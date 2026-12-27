<?php

declare(strict_types=1);

namespace Atelier\Avatar\Tests;

use Atelier\Avatar\Avatar;
use Atelier\Avatar\AvatarFactory;
use Atelier\Avatar\Configuration;
use Atelier\Avatar\Exception\InvalidArgumentException;
use Atelier\Avatar\Mark\MarkRegistry;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(AvatarFactory::class)]
#[CoversClass(Avatar::class)]
final class AvatarFactoryTest extends TestCase
{
    public function testANoneFillPaintsNoGround(): void
    {
        $svg = (new AvatarFactory(['styles' => ['default' => ['mark' => 'identicon', 'fill' => 'none']]]))->create('ada@example.com')->svg();

        self::assertStringNotContainsString('<rect width="100" height="100"', $svg);
        self::assertStringNotContainsString('linearGradient', $svg);
        self::assertStringContainsString('<g fill=', $svg, 'la marque reste dessinee');
    }

    public function testTheSameIdentityRendersIdenticalMarkup(): void
    {
        self::assertSame(
            (new AvatarFactory())->create('ada@example.com')->svg(),
            (new AvatarFactory())->create('ada@example.com')->svg(),
        );
    }

    public function testDistinctIdentitiesRenderDistinctMarkup(): void
    {
        $factory = new AvatarFactory();

        self::assertNotSame(
            $factory->create('ada@example.com')->svg(),
            $factory->create('autre@example.com')->svg(),
        );
    }

    public function testFactoryIsAStrictAliasOfTheConstructor(): void
    {
        self::assertSame(
            Avatar::factory()->create('ada@example.com')->svg(),
            (new AvatarFactory())->create('ada@example.com')->svg(),
        );
    }

    public function testConfigurationObjectAndArrayAgree(): void
    {
        $array = ['styles' => ['default' => ['mark' => 'initials', 'shape' => 'squircle']]];

        self::assertSame(
            (new AvatarFactory($array))->create('Ada Lovelace')->svg(),
            (new AvatarFactory(Configuration::fromArray($array)))->create('Ada Lovelace')->svg(),
        );
    }

    #[DataProvider('anyIdentifier')]
    public function testAnyIdentifierIsAccepted(string $identifier): void
    {
        $svg = (new AvatarFactory())->create($identifier)->svg();

        self::assertStringStartsWith('<svg ', $svg);
        self::assertStringEndsWith('</svg>', $svg);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function anyIdentifier(): iterable
    {
        yield 'chaine vide' => [''];
        yield 'espaces' => ['   '];
        yield 'emoji' => ['🎉'];
        yield 'adresse' => ['ada@example.com'];
        yield 'uuid' => ['3f2504e0-4f89-11d3-9a0c-0305e82c3301'];
        yield 'tres longue' => [str_repeat('a', 5000)];
        yield 'deux points seul' => [':'];
        yield 'octets bruts' => ["\x00\x01\xff"];
    }

    public function testIdentifiersAreNeverInterpretedAsErrors(): void
    {
        // Rien de ce qui vient des donnees ne doit lever. Seule la configuration le peut.
        $factory = new AvatarFactory();

        foreach (['', 'inconnu:ada', '::::', '   '] as $identifier) {
            self::assertNotSame('', $factory->create($identifier)->svg());
        }
    }

    public function testPrefixSelectsAStyle(): void
    {
        $factory = new AvatarFactory([
            'default' => 'plain',
            'styles' => [
                'plain' => ['mark' => 'identicon', 'shape' => 'circle'],
                'team' => ['mark' => 'initials', 'shape' => 'squircle'],
            ],
        ]);

        self::assertStringContainsString('<text', $factory->create('team:Ada Lovelace')->svg());
        self::assertStringNotContainsString('<text', $factory->create('Ada Lovelace')->svg());
    }

    public function testUnknownPrefixIsTreatedAsPartOfTheIdentity(): void
    {
        $factory = new AvatarFactory();

        self::assertSame(
            $factory->create('inconnu:ada')->svg(),
            $factory->create('inconnu:ada')->svg(),
        );
        self::assertNotSame(
            $factory->create('inconnu:ada')->svg(),
            $factory->create('ada')->svg(),
        );
    }

    public function testSizeOverridesTheConfiguredOne(): void
    {
        $factory = new AvatarFactory(['size' => 64, 'styles' => ['default' => []]]);

        self::assertStringContainsString('width="24" height="24"', $factory->create('ada', 24)->svg());
        self::assertStringContainsString('width="64" height="64"', $factory->create('ada')->svg());
    }

    public function testSizeDoesNotChangeTheDrawing(): void
    {
        $factory = new AvatarFactory();
        $strip = static fn (string $svg): string => (string) preg_replace('/width="\d+" height="\d+"/', '', $svg);

        self::assertSame(
            $strip($factory->create('ada', 24)->svg()),
            $strip($factory->create('ada', 96)->svg()),
        );
    }

    public function testNonPositiveSizeIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new AvatarFactory())->create('ada', 0);
    }

    public function testInternalIdentifiersDoNotCollideBetweenAvatars(): void
    {
        // Le defaut que des compteurs sequentiels produisent : deux avatars inlines dans la
        // meme page, le second referencant le degrade du premier.
        $factory = new AvatarFactory(['styles' => ['default' => ['fill' => 'gradient']]]);
        $page = $factory->create('ada@example.com')->svg().$factory->create('autre@example.com')->svg();

        preg_match_all('/id="([^"]+)"/', $page, $matches);

        self::assertCount(4, $matches[1], 'deux clips et deux degrades');
        self::assertSame($matches[1], array_unique($matches[1]));
    }

    public function testTheSameIdentityRenderedTwoWaysDoesNotShareIdentifiers(): void
    {
        // Le cas que la premiere version manquait : meme identite, meme nom de style, deux
        // configurations. L'empreinte doit couvrir ce que le bloc <defs> contient, pas
        // seulement l'identite, sinon le second avatar hérite du degrade du premier.
        $vibrant = new AvatarFactory(['styles' => ['default' => ['mark' => 'identicon', 'tone' => 'vibrant', 'fill' => 'gradient']]]);
        $negative = new AvatarFactory(['styles' => ['default' => ['mark' => 'identicon', 'tone' => 'negative', 'fill' => 'gradient']]]);

        $page = $vibrant->create('ada@example.com')->svg().$negative->create('ada@example.com')->svg();

        preg_match_all('/id="([^"]+)"/', $page, $matches);

        self::assertCount(4, $matches[1]);
        self::assertSame($matches[1], array_unique($matches[1]), 'les identifiants se recouvrent');
    }

    public function testSolidGroundEmitsNoGradient(): void
    {
        $solid = (new AvatarFactory())->create('ada@example.com')->svg();
        $gradient = (new AvatarFactory(['styles' => ['default' => ['fill' => 'gradient']]]))->create('ada@example.com')->svg();

        self::assertStringNotContainsString('linearGradient', $solid);
        self::assertStringContainsString('linearGradient', $gradient);
        self::assertLessThan(\strlen($gradient), \strlen($solid), 'un fond plat doit peser moins');
    }

    public function testSolidIsTheDefaultFill(): void
    {
        self::assertStringNotContainsString(
            'linearGradient',
            (new AvatarFactory(['styles' => ['default' => []]]))->create('ada@example.com')->svg(),
        );
    }

    public function testFillChangeAloneChangesTheIdentifiers(): void
    {
        $solid = new AvatarFactory(['styles' => ['default' => ['fill' => 'solid']]]);
        $gradient = new AvatarFactory(['styles' => ['default' => ['fill' => 'gradient']]]);

        preg_match_all('/id="c([^"]+)"/', $solid->create('ada')->svg().$gradient->create('ada')->svg(), $matches);

        self::assertCount(2, $matches[1]);
        self::assertSame($matches[1], array_unique($matches[1]));
    }

    public function testIdenticonCellsAreSquareAndTouching(): void
    {
        // Des coins arrondis et un espacement cassent les blocs et transforment une figure
        // en semis de points. Des cellules adjacentes doivent lire comme une seule forme.
        $svg = (new AvatarFactory())->create('ada@example.com')->svg();

        self::assertStringContainsString('width="14" height="14"', $svg);
        self::assertStringNotContainsString('rx="3"', $svg);
    }

    public function testShapeChangeAloneChangesTheIdentifiers(): void
    {
        $circle = new AvatarFactory(['styles' => ['default' => ['shape' => 'circle']]]);
        $rounded = new AvatarFactory(['styles' => ['default' => ['shape' => 'rounded']]]);

        preg_match_all('/id="([^"]+)"/', $circle->create('ada')->svg().$rounded->create('ada')->svg(), $matches);

        self::assertSame($matches[1], array_unique($matches[1]));
    }

    public function testIdenticalDefinitionsMayShareAnIdentifier(): void
    {
        // L'empreinte est un hachage du contenu nomme. Deux blocs identiques sont
        // interchangeables, donc partager l'identifiant est correct et non une collision.
        $first = (new AvatarFactory())->create('ada@example.com')->svg();
        $second = (new AvatarFactory())->create('ada@example.com')->svg();

        self::assertSame($first, $second);
    }

    public function testInternalIdentifiersAreStableForTheSameIdentity(): void
    {
        $extract = static function (string $svg): array {
            preg_match_all('/id="([^"]+)"/', $svg, $matches);

            return $matches[1];
        };

        self::assertSame(
            $extract((new AvatarFactory())->create('ada@example.com')->svg()),
            $extract((new AvatarFactory())->create('ada@example.com')->svg()),
        );
    }

    public function testNoOklchFunctionReachesTheOutput(): void
    {
        // La conversion appartient a PHP. Laisser oklch() dans le SVG la rendrait au moteur.
        $factory = new AvatarFactory();

        for ($i = 0; $i < 64; ++$i) {
            self::assertStringNotContainsString('oklch', $factory->create('identite'.$i)->svg());
        }
    }

    public function testEveryColourEmittedIsSixDigitHexadecimal(): void
    {
        $factory = new AvatarFactory(['styles' => ['default' => ['mark' => 'initials']]]);

        for ($i = 0; $i < 64; ++$i) {
            preg_match_all('/(?:fill|stop-color)="([^"]+)"/', $factory->create('identite'.$i)->svg(), $matches);

            foreach ($matches[1] as $colour) {
                if (str_starts_with($colour, 'url(')) {
                    continue;
                }
                self::assertMatchesRegularExpression('/^#[0-9A-F]{6}$/', $colour);
            }
        }
    }

    public function testIdentifiersStayOutOfDefaultLabels(): void
    {
        foreach (MarkRegistry::default()->names() as $mark) {
            $factory = Avatar::factory(['styles' => ['team' => ['mark' => $mark]]]);
            $avatar = $factory->create("team:ada@example.org\x01");
            $svg = $avatar->svg();

            self::assertStringNotContainsString('ada@example.org', $svg);
            self::assertStringContainsString('aria-hidden="true"', $svg);
            self::assertStringNotContainsString('aria-label', $svg);
            self::assertTrue((new \DOMDocument())->loadXML($svg));
            self::assertSame($svg, base64_decode(explode(',', $avatar->dataUri(), 2)[1], true));
        }
    }

    public function testLabelIsIndependentOfTheDrawing(): void
    {
        $factory = Avatar::factory();
        $decorative = $factory->create('ada@example.org')->svg();
        $named = $factory->create('ada@example.org', label: 'Ada')->svg();

        self::assertSame(str_replace('aria-hidden="true"', 'role="img" aria-label="Ada"', $decorative), $named);
        self::assertSame($decorative, $factory->create('ada@example.org', label: '  ')->svg());
    }

    public function testInvalidXmlCharactersAndBrokenUtf8InLabelsAreReplaced(): void
    {
        $svg = Avatar::factory()->create('user-42', label: "Zoë\x01 & \xff")->svg();
        $document = new \DOMDocument();
        self::assertTrue($document->loadXML($svg));
        self::assertSame("Zoë\u{FFFD} & \u{FFFD}", $document->documentElement->getAttribute('aria-label'));
    }

    public function testDecimalSeparatorIsIndependentOfTheHostLocale(): void
    {
        $factory = Avatar::factory(['styles' => [
            'profile' => ['mark' => 'face', 'shape' => 'squircle'],
            'team' => ['mark' => 'initials'],
            'list' => ['mark' => 'identicon'],
        ]]);
        $previous = setlocale(\LC_NUMERIC, '0');
        try {
            setlocale(\LC_NUMERIC, 'C');
            $render = static fn (): string => $factory->create('profile:Ada')->svg()
                .$factory->create('team:Zoë')->svg()
                .$factory->create('list:Ada')->svg();
            $expected = $render();
            setlocale(\LC_NUMERIC, 'fr_FR.UTF-8', 'de_DE.UTF-8', 'French_France.1252');
            self::assertSame($expected, $render());
            self::assertStringContainsString('M100.00 50.00', $expected);
        } finally {
            setlocale(\LC_NUMERIC, $previous);
        }
    }

    public function testLabelIsEscaped(): void
    {
        $svg = (new AvatarFactory())->create('user-42', label: '<script>&"')->svg();

        self::assertStringNotContainsString('<script>', $svg);
        self::assertStringContainsString('&lt;script&gt;', $svg);
    }

    public function testDataUriDecodesBackToTheSvg(): void
    {
        $avatar = (new AvatarFactory())->create('ada@example.com');

        self::assertSame($avatar->svg(), base64_decode(substr($avatar->dataUri(), \strlen('data:image/svg+xml;base64,')), true));
    }

    public function testCastingYieldsTheSvg(): void
    {
        $avatar = (new AvatarFactory())->create('ada@example.com');

        self::assertSame($avatar->svg(), (string) $avatar);
    }

    public function testUnknownMarkIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown mark "kit"');

        (new AvatarFactory(['styles' => ['default' => ['mark' => 'kit']]]))->create('ada');
    }
}
