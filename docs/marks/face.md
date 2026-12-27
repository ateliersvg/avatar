---
metaTitle: 'SVG Face avatar in PHP'
title: Face
description: A PHP face avatar generator, five features drawn from five independent bytes into an SVG character rather than a portrait.
order: 30
---

# Face

Face generates an SVG face avatar in PHP. It combines eyes, a mouth, a brow, and a small asymmetric detail into a recognizable character.

<figure>
<img src="../images/face-trio.svg" width="480" alt="Three face avatars for Ada, Grace and Lin">
</figure>

## Example

```php
use Atelier\Avatar\Avatar;

$avatars = Avatar::face()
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
<img src="../images/face.svg" width="480" alt="Eighteen face avatars in three rows of six">
<figcaption>Each row uses a different tone, from pastel to vibrant to bright.</figcaption>
</figure>

### Tones

Each row keeps the same identity. Changing `tone` changes the colors of the drawing and its background together.

<figure>
<img src="../images/face-tones.svg" width="408" alt="Three face avatars, each shown in pastel, vibrant, negative and bright">
</figure>

### Fills

The `bright` pair compares `solid` and `gradient`. The `pastel` pair shows how `none` removes the background.

<figure class="avatar-fills">
<img src="../images/face-fills.svg" width="510" alt="The same face on a solid color, a gradient, a pale tint and the page itself">
</figure>

## How the seed decides it

Each feature reads its own byte, so changing one never moves another: five eyes, three
spacings, six mouths, four brows and three details give 1080 silhouettes before the hue and the
outline. The `bright` tone uses slightly thinner white strokes to keep the eyes and smile distinct.

## When to choose it

It needs about 40 pixels. Below that its strokes merge. Use it on a profile card, not in a
dense list.
