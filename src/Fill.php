<?php

declare(strict_types=1);

namespace Atelier\Avatar;

/**
 * How the ground is painted inside its outline.
 *
 * `Solid` is the default. A flat ground keeps the mark the only thing moving, which is what
 * makes an identicon legible at a glance and a list calm to scan. `Gradient` earns its place
 * on a profile header or a large tile, where the extra depth has room to be seen.
 *
 * `None` paints no ground at all: the page shows through and the mark is drawn as the tone
 * says. The package does not pick colours against a background it cannot see, so choosing a
 * tone that reads on the page is the caller's call.
 */
enum Fill: string
{
    case Solid = 'solid';
    case Gradient = 'gradient';
    case None = 'none';
}
