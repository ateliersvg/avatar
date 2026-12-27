---
metaTitle: 'SVG Plant avatar in PHP'
title: Plant
description: Generate SVG avatars of potted houseplants in PHP. Each identity selects a plant and a pot.
order: 71
---

# Plant

Each identity picks one of nine plants and a pot. Here are a flowering cactus, a pilea and a string of pearls.

<figure>
<img src="../images/plant-trio.svg" width="480" alt="A flowering cactus, a pilea and a string of pearls">
</figure>

## Example

```php
use Atelier\Avatar\Avatar;

$avatars = Avatar::plant()
    ->squircle()
    ->size(144);

foreach (['June', 'Jules', 'Ada'] as $identity) {
    echo $avatars
        ->create($identity)
        ->svg();
}
```

## Variants

### Identities

The first six are a saguaro, a pilea, a string of pearls, an echeveria, a monstera and a prickly pear. The next row starts with a snake plant, a barrel cactus and a calathea.

<figure>
<img src="../images/plant.svg" width="480" alt="Eighteen Plant avatars in three rows of six">
<figcaption>Each plant appears twice, with a different pot or colour.</figcaption>
</figure>

### Tones

Each row keeps the same drawing while its colours change.

<figure>
<img src="../images/plant-tones.svg" width="408" alt="Three Plant avatars, each shown in pastel, vibrant, negative and bright">
</figure>

### Fills

The `bright` pair compares `solid` and `gradient`. The `pastel` pair shows how `none` removes the background.

<figure class="avatar-fills">
<img src="../images/plant-fills.svg" width="510" alt="The same drawing on a solid color, a gradient, a pale tint and the page itself">
</figure>
