---
metaTitle: 'SVG Initials avatar in PHP'
title: Initials
description: SVG initials avatars in PHP, up to two letters from the start of each word, kept in the script they were written in.
order: 50
---

# Initials

Turn a name into an SVG avatar in PHP. Ada Lovelace becomes AL.

<figure>
<img src="../images/initials-trio.svg" width="480" alt="The initials AL, AT and JC">
</figure>

## Example

```php
use Atelier\Avatar\Avatar;

$avatars = Avatar::initials()
    ->squircle()
    ->size(144);

foreach (['Ada Lovelace', 'Alan Turing', 'Joan Clarke'] as $identity) {
    echo $avatars
        ->create($identity)
        ->svg();
}
```

## Variants

### Identities

<figure>
<img src="../images/initials.svg" width="480" alt="Eighteen initials avatars in three rows of six">
<figcaption>Each row uses a different tone, from pastel to vibrant to bright.</figcaption>
</figure>

### Tones

Each row keeps the same identity. Changing `tone` changes the colors of the drawing and its background together.

<figure>
<img src="../images/initials-tones.svg" width="408" alt="Three initials avatars, each shown in pastel, vibrant, negative and bright">
</figure>

### Fills

The `bright` pair compares `solid` and `gradient`. The `pastel` pair shows how `none` removes the background.

<figure class="avatar-fills">
<img src="../images/initials-fills.svg" width="510" alt="The initials AT on a solid color, a gradient, a pale tint and the page itself">
</figure>

## How the seed decides it

The letters come from the identity as it was given, not from the folded form used for the
digest. The fold serves the hash; the display keeps its own script, which is why `Иван Петров`
shows `ИП` and `田中 太郎` shows `田太`.

An identity with no letter at all, an emoji for instance, draws no text and shows the ground
alone. The mark reads no byte of the `mark` stream: the hue and the outline still come from the
seed, the letters from the string.

## When to choose it

This is the one mark whose result depends on the host: it emits a `<text>` element with a stack
of system fonts, so the letterforms are the renderer's. The geometry and the colours stay frozen.
Where the markup is rasterized on a machine with unknown fonts, prefer another mark.
