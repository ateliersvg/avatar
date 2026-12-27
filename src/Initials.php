<?php

declare(strict_types=1);

namespace Atelier\Avatar;

/**
 * The letters drawn by the `initials` mark, taken from word starts.
 *
 * Extraction runs on the identity string as given, never on the folded form {@see Seed}
 * hashes. The fold serves the digest; the display keeps its own script. Merging the two
 * would print "EN" for a French name and nothing at all for a Russian one, since the fold
 * table only knows Latin.
 *
 * A word start is any letter not preceded by a letter or a digit, so "ada.lovelace@example.org"
 * yields "AL" and "jean-luc" yields "JL". At most two letters are kept.
 *
 * Uppercasing covers ASCII and the Latin ranges through {@see self::UPPER}. Other scripts are
 * returned as they appear in the input: a lowercase Cyrillic name keeps lowercase initials.
 * Reaching for `mb_strtoupper` would fix that while making the output depend on which
 * extensions the host has, which is the determinism this package exists to avoid.
 */
final readonly class Initials
{
    private const LIMIT = 2;

    /** @var array<string, string> */
    private const UPPER = [
        'à' => 'À', 'á' => 'Á', 'â' => 'Â', 'ã' => 'Ã', 'ä' => 'Ä', 'å' => 'Å', 'ā' => 'Ā',
        'ă' => 'Ă', 'ą' => 'Ą', 'æ' => 'Æ', 'ç' => 'Ç', 'ć' => 'Ć', 'ĉ' => 'Ĉ', 'ċ' => 'Ċ',
        'č' => 'Č', 'ď' => 'Ď', 'đ' => 'Đ', 'è' => 'È', 'é' => 'É', 'ê' => 'Ê', 'ë' => 'Ë',
        'ē' => 'Ē', 'ĕ' => 'Ĕ', 'ė' => 'Ė', 'ę' => 'Ę', 'ě' => 'Ě', 'ĝ' => 'Ĝ', 'ğ' => 'Ğ',
        'ġ' => 'Ġ', 'ģ' => 'Ģ', 'ĥ' => 'Ĥ', 'ħ' => 'Ħ', 'ì' => 'Ì', 'í' => 'Í', 'î' => 'Î',
        'ï' => 'Ï', 'ĩ' => 'Ĩ', 'ī' => 'Ī', 'ĭ' => 'Ĭ', 'į' => 'Į', 'ı' => 'I', 'ĵ' => 'Ĵ',
        'ķ' => 'Ķ', 'ĺ' => 'Ĺ', 'ļ' => 'Ļ', 'ľ' => 'Ľ', 'ł' => 'Ł', 'ñ' => 'Ñ', 'ń' => 'Ń',
        'ņ' => 'Ņ', 'ň' => 'Ň', 'ò' => 'Ò', 'ó' => 'Ó', 'ô' => 'Ô', 'õ' => 'Õ', 'ö' => 'Ö',
        'ø' => 'Ø', 'ō' => 'Ō', 'ŏ' => 'Ŏ', 'ő' => 'Ő', 'œ' => 'Œ', 'ŕ' => 'Ŕ', 'ŗ' => 'Ŗ',
        'ř' => 'Ř', 'ś' => 'Ś', 'ŝ' => 'Ŝ', 'ş' => 'Ş', 'š' => 'Š', 'ţ' => 'Ţ', 'ť' => 'Ť',
        'ŧ' => 'Ŧ', 'ù' => 'Ù', 'ú' => 'Ú', 'û' => 'Û', 'ü' => 'Ü', 'ũ' => 'Ũ', 'ū' => 'Ū',
        'ŭ' => 'Ŭ', 'ů' => 'Ů', 'ű' => 'Ű', 'ų' => 'Ų', 'ŵ' => 'Ŵ', 'ý' => 'Ý', 'ŷ' => 'Ŷ',
        'ÿ' => 'Ÿ', 'ź' => 'Ź', 'ż' => 'Ż', 'ž' => 'Ž', 'þ' => 'Þ', 'ð' => 'Ð',
    ];

    private function __construct(
        private string $letters,
    ) {
    }

    public static function from(string $identifier): self
    {
        if (0 === preg_match_all('/(?<![\p{L}\p{N}])\p{L}/u', $identifier, $matches)) {
            return new self('');
        }

        $letters = implode('', \array_slice($matches[0], 0, self::LIMIT));

        return new self(strtoupper(strtr($letters, self::UPPER)));
    }

    /**
     * Up to two letters, or an empty string when the identifier holds none.
     */
    public function letters(): string
    {
        return $this->letters;
    }

    public function isEmpty(): bool
    {
        return '' === $this->letters;
    }

    /**
     * How many letters were kept, zero to two.
     */
    public function count(): int
    {
        return (int) preg_match_all('/\p{L}/u', $this->letters);
    }
}
