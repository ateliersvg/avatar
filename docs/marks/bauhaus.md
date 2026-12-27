---
metaTitle: 'SVG Bauhaus avatar in PHP'
title: Bauhaus
description: Bauhaus-style SVG avatars from PHP, squares, discs, quarter discs and right triangles snapped to a three by three grid, in two colours.
order: 10
---

# Bauhaus

Bauhaus generates a geometric SVG avatar in PHP. It arranges squares, discs, quarter discs, and triangles on a three-by-three grid.

<figure>
<img src="../images/bauhaus-trio.svg" width="480" alt="Three bauhaus avatars for Ada, Grace and Lin">
</figure>

## Example

```php
use Atelier\Avatar\Avatar;

$avatars = Avatar::bauhaus()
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
<img src="../images/bauhaus.svg" width="480" alt="Eighteen bauhaus avatars in three rows of six">
<figcaption>Each row uses a different tone, from pastel to vibrant to bright.</figcaption>
</figure>

### Tones

Each row keeps the same identity. Changing `tone` changes the colors of the drawing and its background together.

<figure>
<img src="../images/bauhaus-tones.svg" width="408" alt="Three bauhaus avatars, each shown in pastel, vibrant, negative and bright">
</figure>

### Fills

The `bright` pair compares `solid` and `gradient`. The `pastel` pair shows how `none` removes the background.

<figure class="avatar-fills">
<img src="../images/bauhaus-fills.svg" width="510" alt="The same bauhaus on a solid color, a gradient, a pale tint and the page itself">
</figure>

## How the seed decides it

Each of the nine cells draws three bytes, in this order: the shape, the colour, the corner.
The shape is taken among seven values: empty twice, then square, disc, quarter disc twice and
triangle. The corner, one of four, is where a quarter disc or a triangle grows from.

Every coordinate is an integer. The grid is cut at 33, 67 and 100 so the cells tile the square,
and a rotation is baked into the corner rather than written as a `transform`, so no renderer has
anything to interpret.

## When to choose it

A busier mark than the identicon, with larger blocks of color. It carries 24 pixels
because its shapes are large and flat. The accent is white on the `vibrant` tone, at about 2:1:
enough for a detail, so a vibrant bauhaus reads by its mark colour alone.
