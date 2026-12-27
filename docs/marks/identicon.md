---
metaTitle: 'SVG Identicon avatar in PHP'
title: Identicon
description: A PHP identicon generator, a five by five grid mirrored about its vertical axis, as SVG. The default mark, one colour, built for small sizes.
order: 40
---

# Identicon

Identicon generates an SVG identicon in PHP: a five-by-five grid mirrored along its vertical axis. The square cells stay legible in small lists and tables.

<figure>
<img src="../images/identicon-trio.svg" width="480" alt="Three identicon avatars for Paul, Iris and Lin">
</figure>

## Example

```php
use Atelier\Avatar\Avatar;

$avatars = Avatar::identicon()
    ->squircle()
    ->size(144);

foreach (['paul@example.org', 'iris@example.org', 'lin@example.org'] as $identity) {
    echo $avatars
        ->create($identity)
        ->svg();
}
```

## Variants

### Identities

<figure>
<img src="../images/identicon.svg" width="480" alt="Eighteen identicon avatars in three rows of six">
<figcaption>Each row uses a different tone, from pastel to vibrant to bright.</figcaption>
</figure>

### Tones

Each row keeps the same identity. Changing `tone` changes the colors of the drawing and its background together.

<figure>
<img src="../images/identicon-tones.svg" width="408" alt="Three identicon avatars, each shown in pastel, vibrant, negative and bright">
</figure>

### Fills

The `bright` pair compares `solid` and `gradient`. The `pastel` pair shows how `none` removes the background.

<figure class="avatar-fills">
<img src="../images/identicon-fills.svg" width="510" alt="The same identicon on a solid color, a gradient, a pale tint and the page itself">
</figure>

## How the seed decides it

Fifteen bytes of the `mark` stream decide twenty-five cells: three columns of five, the other
two columns being their mirror. Byte `column * 5 + row` fills its cell when it is odd. The centre
column is its own mirror, so it is drawn once.

The cells are square, sharp and touching, so two neighbours read as one shape. The grid is inset
to 15 units: a circle cuts the corners of a square, and a grid that reached them would be sliced.

## When to choose it

Take it for lists, comments and tables, where the avatar is small and many sit under each
other. It draws in the mark colour alone. An identity whose fifteen bytes are all even draws no
cell and shows the ground by itself.
