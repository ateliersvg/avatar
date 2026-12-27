<?php

declare(strict_types=1);

namespace Atelier\Avatar;

use Atelier\Avatar\Exception\InvalidArgumentException;

/**
 * A named byte sequence derived from a seed.
 *
 * Each stream derives from the digest and its own name, so two streams never overlap and
 * none runs out of bytes. Appending a byte at the end of a stream leaves every earlier byte
 * untouched, which is what lets a mark gain a parameter without altering existing avatars.
 */
final readonly class SeedStream
{
    private const BLOCK_SIZE = 32;

    public function __construct(
        private string $digest,
        private string $name,
    ) {
    }

    /**
     * Returns the byte at the given index, between 0 and 255.
     */
    public function byte(int $index): int
    {
        if ($index < 0) {
            throw new InvalidArgumentException(sprintf('Stream index must be zero or greater, %d given.', $index));
        }

        $block = intdiv($index, self::BLOCK_SIZE);
        $bytes = hash('sha256', $this->digest.':'.$this->name.':'.$block, true);

        return \ord($bytes[$index % self::BLOCK_SIZE]);
    }
}
