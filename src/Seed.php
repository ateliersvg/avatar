<?php

declare(strict_types=1);

namespace Atelier\Avatar;

use Atelier\Avatar\Exception\InvalidArgumentException;

/**
 * The deterministic root of an avatar: an identity string reduced to a digest.
 *
 * Normalization runs in three passes, in this order:
 *
 *   1. combining marks are removed, which collapses the decomposed form of an accent;
 *   2. precomposed Latin letters are folded through {@see self::FOLD};
 *   3. the result is lowercased, which plain `strtolower` can do since only ASCII letters
 *      remain from the Latin range.
 *
 * Folding before lowercasing is what removes the need for `ext-mbstring`. It also merges
 * "Hélène" and "Helene" onto one avatar: good when one person spells their own name both ways,
 * a collision when they are two people. Accepted, since an avatar lives with collisions
 * anyway and inconsistent input is the frequent case.
 *
 * Scripts outside the Latin range pass through untouched. They are deterministic as they
 * stand, lacking the precomposed against decomposed ambiguity of accented Latin. Hangul is
 * the known limit.
 *
 * The version sits inside the hashed string rather than beside it, so moving to `v2`
 * deliberately changes every digest and reads in the code instead of hiding in a constant.
 * The fold table is part of that contract: changing it changes existing avatars.
 */
final readonly class Seed
{
    private const DOMAIN = 'atelier/avatar';
    private const VERSION = 'v1';

    /** @var array<string, string> */
    private const FOLD = [
        'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A', 'Ā' => 'A',
        'Ă' => 'A', 'Ą' => 'A', 'Æ' => 'AE', 'Ç' => 'C', 'Ć' => 'C', 'Ĉ' => 'C', 'Ċ' => 'C',
        'Č' => 'C', 'Ď' => 'D', 'Đ' => 'D', 'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E',
        'Ē' => 'E', 'Ĕ' => 'E', 'Ė' => 'E', 'Ę' => 'E', 'Ě' => 'E', 'Ĝ' => 'G', 'Ğ' => 'G',
        'Ġ' => 'G', 'Ģ' => 'G', 'Ĥ' => 'H', 'Ħ' => 'H', 'Ì' => 'I', 'Í' => 'I', 'Î' => 'I',
        'Ï' => 'I', 'Ĩ' => 'I', 'Ī' => 'I', 'Ĭ' => 'I', 'Į' => 'I', 'İ' => 'I', 'Ĵ' => 'J',
        'Ķ' => 'K', 'Ĺ' => 'L', 'Ļ' => 'L', 'Ľ' => 'L', 'Ł' => 'L', 'Ñ' => 'N', 'Ń' => 'N',
        'Ņ' => 'N', 'Ň' => 'N', 'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O',
        'Ø' => 'O', 'Ō' => 'O', 'Ŏ' => 'O', 'Ő' => 'O', 'Œ' => 'OE', 'Ŕ' => 'R', 'Ŗ' => 'R',
        'Ř' => 'R', 'Ś' => 'S', 'Ŝ' => 'S', 'Ş' => 'S', 'Š' => 'S', 'Ţ' => 'T', 'Ť' => 'T',
        'Ŧ' => 'T', 'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 'Ũ' => 'U', 'Ū' => 'U',
        'Ŭ' => 'U', 'Ů' => 'U', 'Ű' => 'U', 'Ų' => 'U', 'Ŵ' => 'W', 'Ý' => 'Y', 'Ŷ' => 'Y',
        'Ÿ' => 'Y', 'Ź' => 'Z', 'Ż' => 'Z', 'Ž' => 'Z', 'Þ' => 'TH', 'Ð' => 'D',
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'ā' => 'a',
        'ă' => 'a', 'ą' => 'a', 'æ' => 'ae', 'ç' => 'c', 'ć' => 'c', 'ĉ' => 'c', 'ċ' => 'c',
        'č' => 'c', 'ď' => 'd', 'đ' => 'd', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
        'ē' => 'e', 'ĕ' => 'e', 'ė' => 'e', 'ę' => 'e', 'ě' => 'e', 'ĝ' => 'g', 'ğ' => 'g',
        'ġ' => 'g', 'ģ' => 'g', 'ĥ' => 'h', 'ħ' => 'h', 'ì' => 'i', 'í' => 'i', 'î' => 'i',
        'ï' => 'i', 'ĩ' => 'i', 'ī' => 'i', 'ĭ' => 'i', 'į' => 'i', 'ı' => 'i', 'ĵ' => 'j',
        'ķ' => 'k', 'ĺ' => 'l', 'ļ' => 'l', 'ľ' => 'l', 'ł' => 'l', 'ñ' => 'n', 'ń' => 'n',
        'ņ' => 'n', 'ň' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
        'ø' => 'o', 'ō' => 'o', 'ŏ' => 'o', 'ő' => 'o', 'œ' => 'oe', 'ŕ' => 'r', 'ŗ' => 'r',
        'ř' => 'r', 'ś' => 's', 'ŝ' => 's', 'ş' => 's', 'š' => 's', 'ß' => 'ss', 'ţ' => 't',
        'ť' => 't', 'ŧ' => 't', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ũ' => 'u',
        'ū' => 'u', 'ŭ' => 'u', 'ů' => 'u', 'ű' => 'u', 'ų' => 'u', 'ŵ' => 'w', 'ý' => 'y',
        'ÿ' => 'y', 'ŷ' => 'y', 'ź' => 'z', 'ż' => 'z', 'ž' => 'z', 'þ' => 'th', 'ð' => 'd',
    ];

    private function __construct(
        private string $normalized,
        private string $raw,
    ) {
    }

    public static function of(string $identifier): self
    {
        $normalized = self::normalize($identifier);

        return new self(
            $normalized,
            hash('sha256', self::DOMAIN.':'.self::VERSION.':'.$normalized, true),
        );
    }

    /**
     * The identity string after normalization, which is what gets hashed.
     */
    public function normalized(): string
    {
        return $this->normalized;
    }

    /**
     * The digest as lowercase hexadecimal.
     */
    public function digest(): string
    {
        return bin2hex($this->raw);
    }

    public function stream(string $name): SeedStream
    {
        if ('' === $name) {
            throw new InvalidArgumentException('Stream name cannot be empty.');
        }

        return new SeedStream($this->raw, $name);
    }

    private static function normalize(string $identifier): string
    {
        $stripped = preg_replace('/\p{Mn}/u', '', $identifier);

        return self::lowercase(strtr(trim($stripped ?? $identifier), self::FOLD));
    }

    /**
     * Lowercases ASCII, Greek and Cyrillic without `ext-mbstring`.
     *
     * Folding has already turned every Latin letter into ASCII, so `strtolower` covers it.
     * What remains cased are the scripts whose capitals sit in contiguous blocks, which map
     * by offset: Greek U+0391 to U+03A9 and Cyrillic U+0410 to U+042F shift by 32, the
     * Cyrillic supplement U+0400 to U+040F by 80. Final sigma collapses onto sigma so that a
     * word-final spelling hashes like any other.
     *
     * Armenian, Georgian and the rarer cased scripts stay as they are. Naming them is honest;
     * reaching for `mb_strtolower` would make the digest depend on which extensions the host
     * happens to load.
     */
    private static function lowercase(string $value): string
    {
        $mapped = preg_replace_callback(
            '/[\x{0391}-\x{03A9}\x{0400}-\x{042F}]/u',
            static function (array $match): string {
                $char = $match[0];
                $code = ((\ord($char[0]) & 0x1F) << 6) | (\ord($char[1]) & 0x3F);

                $lower = match (true) {
                    $code >= 0x0400 && $code <= 0x040F => $code + 80,
                    default => $code + 32,
                };

                return \chr(0xC0 | ($lower >> 6)).\chr(0x80 | ($lower & 0x3F));
            },
            $value,
        );

        return strtolower(str_replace("\u{03C2}", "\u{03C3}", $mapped ?? $value));
    }
}
