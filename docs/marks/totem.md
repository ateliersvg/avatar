---
metaTitle: 'SVG Totem avatar in PHP'
title: Totem
description: A PHP totem avatar generator, four stacked symmetric bands in SVG, a mask rather than a face.
order: 80
---

# Totem

Totem generates an SVG avatar in PHP. It stacks four symmetric bands to form a mask or shield.

<figure>
<img src="../images/totem-trio.svg" width="480" alt="Three totem avatars for Ada, Grace and Lin">
</figure>

## Example

```php
use Atelier\Avatar\Avatar;

$avatars = Avatar::totem()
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
<img src="../images/totem.svg" width="480" alt="Eighteen totem avatars in three rows of six">
<figcaption>Each row uses a different tone, from pastel to vibrant to bright.</figcaption>
</figure>

### Tones

Each row keeps the same identity. Changing `tone` changes the colors of the drawing and its background together.

<figure>
<img src="../images/totem-tones.svg" width="408" alt="Three totem avatars, each shown in pastel, vibrant, negative and bright">
</figure>

### Fills

The `bright` pair compares `solid` and `gradient`. The `pastel` pair shows how `none` removes the background.

<figure class="avatar-fills">
<img src="../images/totem-fills.svg" width="510" alt="The same totem on a solid color, a gradient, a pale tint and the page itself">
</figure>

## How the seed decides it

Each band draws two bytes, in this order: the shape, among five, then the colour, among the
mark colour and its accent. Bands are 18 units high from y 14, which keeps the whole figure inside
a circular outline. All coordinates are integers.

## When to choose it

A calm mark with few distinct parts, suited to a profile page or a team list. Five shapes
over four bands, in two colours, give 10 000 figures before the hue.
