<?php

declare(strict_types=1);

namespace Atelier\Avatar\Mark;

use Atelier\Avatar\Palette;
use Atelier\Avatar\Seed;
use Atelier\Avatar\Tone;

/**
 * Draws the figure that sits on the ground, in the 100 by 100 user space.
 *
 * A mark returns markup, never a whole document: the ground, the clip and the identifiers
 * belong to the avatar that composes them.
 */
interface MarkInterface
{
    public function name(): string;

    /**
     * @param string $identifier the identity string as given, before folding, since a mark
     *                           that draws letters must keep their own script
     */
    public function draw(string $identifier, Seed $seed, Palette $palette, Tone $tone): string;
}
