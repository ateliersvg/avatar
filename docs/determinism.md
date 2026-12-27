---
title: Determinism
description: Learn how Atelier Avatar normalizes identity strings, derives SVG details from a seed and keeps avatars consistent across renders.
order: 30
---

# Determinism

Within the same rendering contract, the same identity, configuration, size and label produce the
same SVG bytes. Golden fixtures cover markup stability across releases. A change to the
rendering contract requires a new version.

## Normalization

Before hashing, Atelier Avatar removes nonspacing marks, trims surrounding ASCII whitespace,
and folds supported Latin letters. It then lowercases ASCII and common Greek and Cyrillic
capitals. For example, `Hélène` and `helene` produce the same seed.

The initials mark reads the original spelling, so two identities with the same seed can
produce different letters. An explicit [accessible label](getting-started.md#accessibility)
changes only the SVG attributes. It never affects the seed or the drawing.

## The digest

For the identity `' Zoe MARTIN '`, the SHA-256 input is `atelier/avatar:v1:zoe martin`.
The prefix includes the seed version, so changing that version changes the digest.

## Streams

Bytes are drawn from named streams, not from a fixed map of the 32 bytes.

```php
use Atelier\Avatar\Seed;

$seed = Seed::of('user-42');
$seed->stream('color')->byte(0);
$seed->stream('ground')->byte(1);
$seed->stream('mark')->byte(7);
```

Each stream derives its bytes from the digest, its name, and a block number. Index 40 reads
from the second block. Reading a later byte leaves earlier bytes unchanged. Renaming a stream
changes the bytes it produces.

## What would change an avatar

Everything in this list is versioned with the package and covered by tests. Nothing here moves
in a patch release.

- the domain prefix or its version
- the fold table, or any of the three normalization passes
- the name of a stream, or the order bytes are read from one
- the colour table, or the number and position of the ten hue anchors
- the geometry of a mark, an outline, or the grid inset

## Size, styles, and colour

Changing the size changes only the SVG's `width` and `height`. Adding a named style leaves an
existing avatar unchanged when the same style and identity still resolve. For example, adding
a style named `team` can change how an existing identity starting with `team:` resolves.

The palette is computed in OKLCH and stored as sRGB hexadecimal values. Planet, Plant, Stars and Stones mix colours using integer arithmetic.

## Verifying it yourself

```php
use Atelier\Avatar\Avatar;

$avatars = Avatar::identicon();
$first = $avatars
    ->create('user-42')
    ->svg();
$second = $avatars
    ->create('user-42')
    ->svg();

assert($first === $second);
```

To check an upgrade, save representative SVGs and compare the regenerated files byte for byte.
