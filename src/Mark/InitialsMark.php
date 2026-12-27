<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Initials;
use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;

/**
 * Up to two letters, centred.
 *
 * The baseline is placed on `y` from a fixed cap-height ratio rather than left to
 * `dominant-baseline`, whose support is uneven and notably poor in resvg. Delegating the
 * centring shifts the letters without any font having gone missing, which is the kind of
 * defect that only shows up once the avatar leaves the browser.
 *
 * The font family is a stack of system faces. It is the one place in the package where the
 * rendered result depends on the host, which is what the `outline` mode will remove by
 * emitting paths through `atelier/text`. Until then the trade is stated rather than hidden.
 */
final readonly class InitialsMark implements MarkInterface
{
    private const FAMILY = 'system-ui,-apple-system,Segoe UI,Roboto,sans-serif';

    /** Cap height as a fraction of font size, averaged over the stack. */
    private const CAP_RATIO = 0.72;

    public function name(): string
    {
        return 'initials';
    }

    public function draw(string $identifier, Seed $seed, Palette $palette, Tone $tone): string
    {
        $initials = Initials::from($identifier);

        if ($initials->isEmpty()) {
            return '';
        }

        $letters = $initials->letters();
        $size = 1 === $initials->count() ? 46.0 : 38.0;

        return sprintf(
            '<text x="50" y="%.1F" fill="%s" font-family="%s" font-size="%.0F" font-weight="500" letter-spacing="1" text-anchor="middle">%s</text>',
            50 + $size * self::CAP_RATIO / 2,
            $palette->mark($tone),
            self::FAMILY,
            $size,
            htmlspecialchars($letters, \ENT_XML1 | \ENT_QUOTES, 'UTF-8'),
        );
    }
}
