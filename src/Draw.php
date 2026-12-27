<?php

declare(strict_types=1);

namespace Atelier\Avatar;

use Atelier\Avatar\Exception\InvalidArgumentException;

/**
 * A cursor over the `mark` stream, so a mark reads "the next byte" instead of counting indices.
 *
 * Every draw consumes exactly one byte, in call order. That order is part of a mark's contract:
 * a mark gains a parameter by drawing once more at the end, never by inserting a draw earlier.
 * Only whole bytes are used, so no float and no platform function sits between the digest and
 * the markup.
 */
final class Draw
{
    private int $cursor = 0;

    public function __construct(private readonly SeedStream $stream)
    {
    }

    /**
     * The next byte, between 0 and 255.
     */
    public function byte(): int
    {
        return $this->stream->byte($this->cursor++);
    }

    /**
     * The next byte folded into 0 to $count - 1.
     *
     * @param positive-int $count
     */
    public function below(int $count): int
    {
        if ($count < 1) {
            throw new InvalidArgumentException(sprintf('Draw count must be positive, %d given.', $count));
        }

        return $this->byte() % $count;
    }
}
