<?php

declare(strict_types=1);

namespace Atelier\Avatar\Tests;

use Atelier\Avatar\Initials;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Initials::class)]
final class InitialsTest extends TestCase
{
    #[DataProvider('identifiers')]
    public function testLettersAreTakenFromWordStarts(string $identifier, string $expected): void
    {
        self::assertSame($expected, Initials::from($identifier)->letters());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function identifiers(): iterable
    {
        yield 'deux mots' => ['Ada Lovelace', 'AL'];
        yield 'un seul mot' => ['Ada', 'A'];
        yield 'adresse pointee' => ['ada.lovelace@example.org', 'AL'];
        yield 'adresse simple' => ['ada@example.com', 'AE'];
        yield 'trait d union' => ['jean-luc picard', 'JL'];
        yield 'trois mots, deux retenus' => ['Jean Baptiste Poquelin', 'JB'];
        yield 'espaces multiples' => ['  ada   lovelace  ', 'AL'];
    }

    #[DataProvider('scripts')]
    public function testLettersKeepTheirOwnScript(string $identifier, string $expected): void
    {
        self::assertSame($expected, Initials::from($identifier)->letters());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function scripts(): iterable
    {
        yield 'latin accentue majuscule' => ['ÉCOLE Normale', 'ÉN'];
        yield 'latin accentue minuscule' => ['école normale', 'ÉN'];
        yield 'latin etendu' => ['Ørsted Hansen', 'ØH'];
        yield 'cyrillique' => ['Иван Петров', 'ИП'];
        yield 'ideogrammes' => ['田中 太郎', '田太'];
        yield 'grec' => ['Γιώργος Παπαδόπουλος', 'ΓΠ'];
    }

    #[DataProvider('letterless')]
    public function testIdentifiersWithoutLettersYieldNothing(string $identifier): void
    {
        self::assertSame('', Initials::from($identifier)->letters());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function letterless(): iterable
    {
        yield 'chaine vide' => [''];
        yield 'espaces seuls' => ['   '];
        yield 'ponctuation seule' => ['--- ...'];
        yield 'emoji seul' => ['🎉🎉'];
        yield 'chiffres seuls' => ['42 1337'];
    }

    public function testLettersComeFromTheOriginalStringNotTheFoldedOne(): void
    {
        // Le repli sert au digest. Les initiales gardent l'ecriture d'origine.
        self::assertSame('ÉN', Initials::from('école normale')->letters());
        self::assertSame('ecole normale', \Atelier\Avatar\Seed::of('école normale')->normalized());
    }

    public function testCountMeasuresLettersInsteadOfBytes(): void
    {
        foreach (['---' => 0, 'Émile' => 1, '李 雷' => 2, 'Ada Lovelace Byron' => 2] as $name => $count) {
            $initials = Initials::from($name);

            self::assertSame($count, $initials->count());
            self::assertSame(0 === $count, $initials->isEmpty());
        }
    }

    public function testResultIsStableForTheSameInput(): void
    {
        self::assertSame(
            Initials::from('Zoé Martin')->letters(),
            Initials::from('Zoé Martin')->letters(),
        );
    }
}
