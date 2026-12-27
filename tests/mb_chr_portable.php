<?php

declare(strict_types=1);

/**
 * Encodes a code point below U+0800 as UTF-8, without `ext-mbstring`.
 *
 * The package refuses that extension so its output cannot depend on which extensions a host
 * loads. A test helper that reached for `mb_chr` would build its probe with a tool the code
 * under test is not allowed to use.
 */
function mb_chr_portable(int $code): string
{
    if ($code < 0x80) {
        return \chr($code);
    }

    return \chr(0xC0 | ($code >> 6)).\chr(0x80 | ($code & 0x3F));
}
