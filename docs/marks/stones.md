---
metaTitle: 'SVG Stones avatar in PHP'
title: Stones
description: Generate an SVG stack of three or four smooth river stones in PHP.
order: 77
---

# Stones

Stack three or four river stones above a pool of water. Each identity changes their balance, colours and mineral veins.

<figure>
<img src="../images/stones-trio.svg" width="480" alt="Three cairns of blue, pink and sand-coloured river stones">
</figure>

## Example

```php
use Atelier\Avatar\Avatar;

$avatars = Avatar::stones()
    ->squircle()
    ->negative()
    ->size(144);

foreach (['Atlas', 'June', 'Lynn'] as $identity) {
    echo $avatars
        ->create($identity)
        ->svg();
}
```

## Variants

### Identities

Each stone rests on the one below it. The identity sets the width, tilt and position of each stone, and picks one for a contrasting mineral vein.

<figure>
<img src="../images/stones.svg" width="480" alt="Eighteen Stones avatars in three rows of six">
<figcaption>Each row uses a different tone, from pastel to vibrant to bright.</figcaption>
</figure>

### Tones

Each row keeps the same drawing while its colours change.

<figure>
<img src="../images/stones-tones.svg" width="408" alt="Three Stones avatars, each shown in pastel, vibrant, negative and bright">
</figure>

### Fills

The `bright` pair compares `solid` and `gradient`. The `pastel` pair shows how `none` removes the background.

<figure class="avatar-fills">
<img src="../images/stones-fills.svg" width="510" alt="The same drawing on a solid color, a gradient, a pale tint and the page itself">
</figure>
