---
metaTitle: 'SVG Pixel avatar in PHP'
title: Pixel
description: A PHP pixel avatar generator, an eight by eight SVG sprite mirrored about its vertical axis, in a dominant colour and an accent.
order: 60
---

# Pixel

Pixel generates a pixel-art SVG avatar in PHP: a two-tone sprite on a mirrored eight-by-eight grid.

<figure>
<img src="../images/pixel-trio.svg" width="480" alt="Three pixel avatars for Ada, Grace and Lin">
</figure>

## Example

```php
use Atelier\Avatar\Avatar;

$avatars = Avatar::pixel()
    ->squircle()
    ->size(144);

foreach (['ada@example.org', 'grace@example.org', 'lin@example.org'] as $identity) {
    echo $avatars
        ->create($identity)
        ->svg();
}
```

## Variants

### Identities

<figure>
<img src="../images/pixel.svg" width="480" alt="Eighteen pixel avatars in three rows of six">
<figcaption>Each row uses a different tone, from pastel to vibrant to bright.</figcaption>
</figure>

### Tones

Each row keeps the same identity. Changing `tone` changes the colors of the drawing and its background together.

<figure>
<img src="../images/pixel-tones.svg" width="408" alt="Three pixel avatars, each shown in pastel, vibrant, negative and bright">
</figure>

### Fills

The `bright` pair compares `solid` and `gradient`. The `pastel` pair shows how `none` removes the background.

<figure class="avatar-fills">
<img src="../images/pixel-fills.svg" width="510" alt="The same pixel sprite on a solid color, a gradient, a pale tint and the page itself">
</figure>

## How the seed decides it

Four columns by eight rows draw 32 bytes, one per cell, row by row. Each byte is taken among
eight values: empty three times, the mark colour four times, the accent once. Runs of one colour on
a row merge into a single rectangle, and each colour is one path, so the markup stays at a few
hundred bytes instead of one node per cell.

The grid is 64 units wide from x 18, which keeps its corners inside a circular outline.

## When to choose it

A good mark for communities and games, where a list should look playful. Its cells are 8 units,
about 2 pixels at 24 pixels, so prefer 32 pixels or more.
