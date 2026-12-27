<?php

declare(strict_types=1);

namespace Atelier\Avatar\Tests;

use Atelier\Avatar\Avatar;
use Atelier\Avatar\AvatarFactory;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The seed contract, held as files rather than as a promise.
 *
 * Property tests check that rendering is stable within one run. They cannot notice that the
 * fold table gained an entry, that a stream was renamed, or that a hue anchor moved: each of
 * those is self-consistent and changes every avatar already rendered. Only a frozen expectation
 * catches it.
 *
 * When one of these fails, the question is never "how do I update the file". It is whether the
 * change is worth a new contract version, since every avatar in every consumer's database is
 * about to look different.
 *
 * Run `php tools/regenerate-golden.php` deliberately, after answering that.
 */
#[CoversClass(Avatar::class)]
#[CoversClass(AvatarFactory::class)]
#[CoversClass(Seed::class)]
#[CoversClass(Palette::class)]
#[CoversClass(\Atelier\Avatar\Mark\BauhausMark::class)]
#[CoversClass(\Atelier\Avatar\Mark\RobotMark::class)]
#[CoversClass(\Atelier\Avatar\Mark\FaceMark::class)]
#[CoversClass(\Atelier\Avatar\Mark\IdenticonMark::class)]
#[CoversClass(\Atelier\Avatar\Mark\InitialsMark::class)]
#[CoversClass(\Atelier\Avatar\Mark\PixelMark::class)]
#[CoversClass(\Atelier\Avatar\Mark\PlanetMark::class)]
#[CoversClass(\Atelier\Avatar\Mark\StarsMark::class)]
#[CoversClass(\Atelier\Avatar\Mark\TotemMark::class)]
#[CoversClass(\Atelier\Avatar\Mark\StonesMark::class)]
#[CoversClass(\Atelier\Avatar\Mark\PlantMark::class)]
#[CoversClass(\Atelier\Avatar\Mark\PlantPot::class)]
#[CoversClass(\Atelier\Avatar\Draw::class)]
final class ContractTest extends TestCase
{
    private const GOLDEN = __DIR__.'/golden';

    /**
     * Identities chosen for what each one exercises, not for variety.
     *
     * @return iterable<string, array{string, array<string, mixed>}>
     */
    public static function identities(): iterable
    {
        $identicon = ['styles' => ['default' => ['mark' => 'identicon', 'shape' => 'circle']]];
        $initials = ['styles' => ['default' => ['mark' => 'initials', 'shape' => 'squircle']]];

        yield 'identicon-ascii' => ['ada@analytical.engine', $identicon];
        yield 'identicon-rounded-gradient' => ['grace@navy.mil', ['styles' => ['default' => ['mark' => 'identicon', 'shape' => 'rounded', 'fill' => 'gradient']]]];
        yield 'identicon-negative' => ['alan@bletchley.uk', ['styles' => ['default' => ['mark' => 'identicon', 'shape' => 'circle', 'tone' => 'negative']]]];
        yield 'initials-latin' => ['Ada Lovelace', $initials];
        yield 'initials-accented' => ['Zoé Martin', $initials];
        yield 'initials-cyrillic' => ['Иван Петров', $initials];
        yield 'initials-cjk' => ['田中 太郎', $initials];
        yield 'initials-greek' => ['Γιώργος Παπαδόπουλος', $initials];
        yield 'initials-vibrant' => ['Grace Hopper', ['styles' => ['default' => ['mark' => 'initials', 'shape' => 'circle', 'tone' => 'vibrant']]]];
        yield 'face-pastel' => ['katherine@nasa.gov', ['styles' => ['default' => ['mark' => 'face', 'shape' => 'squircle']]]];
        yield 'face-bright' => ['annie@example.org', ['styles' => ['default' => ['mark' => 'face', 'shape' => 'squircle', 'tone' => 'bright']]]];
        yield 'face-negative' => ['nour@example.org', ['styles' => ['default' => ['mark' => 'face', 'shape' => 'circle', 'tone' => 'negative']]]];
        yield 'bauhaus-pastel' => ['ada@analytical.engine', ['styles' => ['default' => ['mark' => 'bauhaus', 'shape' => 'circle']]]];
        yield 'bauhaus-vibrant' => ['grace@navy.mil', ['styles' => ['default' => ['mark' => 'bauhaus', 'shape' => 'squircle', 'tone' => 'vibrant']]]];
        yield 'totem-pastel' => ['alan@bletchley.uk', ['styles' => ['default' => ['mark' => 'totem', 'shape' => 'circle']]]];
        yield 'totem-negative' => ['katherine@nasa.gov', ['styles' => ['default' => ['mark' => 'totem', 'shape' => 'rounded', 'tone' => 'negative']]]];
        yield 'pixel-pastel' => ['nour@example.org', ['styles' => ['default' => ['mark' => 'pixel', 'shape' => 'circle']]]];
        yield 'pixel-bright-gradient' => ['ci-runner', ['styles' => ['default' => ['mark' => 'pixel', 'shape' => 'squircle', 'tone' => 'bright', 'fill' => 'gradient']]]];
        yield 'robot-pastel' => ['api-key-42', ['styles' => ['default' => ['mark' => 'robot', 'shape' => 'circle']]]];
        yield 'robot-negative' => ['robot-80670', ['styles' => ['default' => ['mark' => 'robot', 'shape' => 'circle', 'tone' => 'negative']]]];
        yield 'robot-transparent' => ['scheduler', ['styles' => ['default' => ['mark' => 'robot', 'shape' => 'circle', 'tone' => 'negative', 'fill' => 'none']]]];
        yield 'robot-vibrant' => ['worker-2824', ['styles' => ['default' => ['mark' => 'robot', 'tone' => 'vibrant']]]];
        yield 'robot-bright' => ['api-4524', ['styles' => ['default' => ['mark' => 'robot', 'tone' => 'bright']]]];
        yield 'planet-pastel' => ['pluto', ['styles' => ['default' => ['mark' => 'planet']]]];
        yield 'planet-negative' => ['sun', ['styles' => ['default' => ['mark' => 'planet', 'tone' => 'negative']]]];
        yield 'planet-bright' => ['andromeda', ['styles' => ['default' => ['mark' => 'planet', 'tone' => 'bright']]]];
        yield 'planet-vibrant' => ['atlas', ['styles' => ['default' => ['mark' => 'planet', 'tone' => 'vibrant']]]];
        yield 'plant-saguaro' => ['June', ['styles' => ['default' => ['mark' => 'plant', 'tone' => 'negative']]]];
        yield 'plant-prickly-pear' => ['Jean', ['styles' => ['default' => ['mark' => 'plant', 'tone' => 'bright']]]];
        yield 'plant-echeveria' => ['Atlas', ['styles' => ['default' => ['mark' => 'plant', 'tone' => 'pastel']]]];
        yield 'plant-snake-plant' => ['Grace', ['styles' => ['default' => ['mark' => 'plant', 'tone' => 'vibrant']]]];
        yield 'plant-barrel' => ['Lynn', ['styles' => ['default' => ['mark' => 'plant', 'tone' => 'negative']]]];
        yield 'plant-pearls' => ['Ada', ['styles' => ['default' => ['mark' => 'plant', 'tone' => 'vibrant']]]];
        yield 'plant-pilea' => ['Jules', ['styles' => ['default' => ['mark' => 'plant', 'tone' => 'pastel']]]];
        yield 'plant-calathea' => ['Alex', ['styles' => ['default' => ['mark' => 'plant', 'tone' => 'bright']]]];
        yield 'plant-monstera' => ['Mia', ['styles' => ['default' => ['mark' => 'plant', 'tone' => 'pastel']]]];
        yield 'stars-negative' => ['Atlas', ['styles' => ['default' => ['mark' => 'stars', 'tone' => 'negative']]]];
        yield 'stars-pastel' => ['Jean', ['styles' => ['default' => ['mark' => 'stars', 'tone' => 'pastel']]]];
        yield 'stars-vibrant' => ['Lynn', ['styles' => ['default' => ['mark' => 'stars', 'tone' => 'vibrant']]]];
        yield 'stars-bright' => ['June', ['styles' => ['default' => ['mark' => 'stars', 'tone' => 'bright']]]];
        yield 'stones-negative' => ['Atlas', ['styles' => ['default' => ['mark' => 'stones', 'tone' => 'negative']]]];
        yield 'stones-pastel' => ['Jean', ['styles' => ['default' => ['mark' => 'stones', 'tone' => 'pastel']]]];
        yield 'stones-vibrant' => ['Lynn', ['styles' => ['default' => ['mark' => 'stones', 'tone' => 'vibrant']]]];
        yield 'stones-bright' => ['June', ['styles' => ['default' => ['mark' => 'stones', 'tone' => 'bright']]]];
        yield 'letterless' => ['🎉', $initials];
        yield 'empty' => ['', $initials];
    }

    /**
     * @param array<string, mixed> $config
     */
    #[DataProvider('identities')]
    public function testMarkupMatchesTheFrozenContract(string $identity, array $config): void
    {
        $file = self::GOLDEN.'/'.$this->currentKey().'.svg';

        self::assertFileExists($file, sprintf('No frozen avatar for "%s". Generate it deliberately, not to make this pass.', $identity));
        self::assertSame(
            file_get_contents($file),
            Avatar::factory($config)->create($identity, 96)->svg(),
            sprintf('The avatar for "%s" changed. Decide whether that is a new contract version before touching %s.', $identity, basename($file)),
        );
    }

    public function testDigestsMatchTheFrozenContract(): void
    {
        $expected = require self::GOLDEN.'/digests.php';
        $actual = [];

        foreach (self::identities() as $key => [$identity]) {
            $actual[$key] = Seed::of($identity)->digest();
        }

        self::assertSame($expected, $actual, 'A digest changed: the prefix, the version or the normalization moved.');
    }

    /**
     * The fold table, covered whole rather than entry by entry.
     *
     * A set of sample identities cannot reach two hundred table entries, and adding one
     * identity per entry would be a test nobody reads. A probe carrying every character the
     * table touches, normalized and frozen, catches a single removed or altered row with one
     * assertion. Removing `'É' => 'E'` passed every other test in this file.
     */
    public function testTheFoldTableIsFrozen(): void
    {
        $expected = require self::GOLDEN.'/tables.php';

        self::assertSame(
            $expected['fold'],
            hash('sha256', Seed::of(self::foldProbe())->normalized()),
            'The fold table or a normalization pass changed. Every accented identity is affected.',
        );
    }

    /**
     * The colour table, covered the same way and for the same reason.
     *
     * The frozen avatars only exercise the hue anchors their identities happen to land on.
     * Eleven identities cannot cover ten anchors and every colour of each.
     */
    public function testTheColourTableIsFrozen(): void
    {
        $expected = require self::GOLDEN.'/tables.php';

        self::assertSame(
            $expected['palette'],
            hash('sha256', json_encode(Palette::all(), \JSON_THROW_ON_ERROR)),
            'The colour table changed. Every avatar is affected, not only the ones frozen here.',
        );
    }

    /**
     * Every character the fold table can touch, plus the combining accents it runs after.
     */
    public static function foldProbe(): string
    {
        $probe = '';
        for ($code = 0x00C0; $code <= 0x017F; ++$code) {
            $probe .= mb_chr_portable($code);
        }
        for ($code = 0x0300; $code <= 0x030F; ++$code) {
            $probe .= 'e'.mb_chr_portable($code);
        }
        for ($code = 0x0391; $code <= 0x03A9; ++$code) {
            $probe .= mb_chr_portable($code);
        }
        for ($code = 0x0400; $code <= 0x042F; ++$code) {
            $probe .= mb_chr_portable($code);
        }

        return $probe;
    }

    public function testEveryFrozenFileIsClaimed(): void
    {
        $claimed = array_map(static fn (string $key): string => $key.'.svg', array_keys(iterator_to_array(self::identities())));
        $present = array_map('basename', glob(self::GOLDEN.'/*.svg') ?: []);

        sort($claimed);
        sort($present);

        self::assertSame($claimed, $present, 'A frozen file has no identity, or an identity has no frozen file.');
    }

    private function currentKey(): string
    {
        // PHPUnit names a data-driven test "method with data set "key"".
        preg_match('/"([^"]+)"/', $this->nameWithDataSet(), $match);

        return $match[1] ?? throw new \RuntimeException('Cannot read the data set name.');
    }
}
